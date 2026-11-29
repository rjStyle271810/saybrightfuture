<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProfileAppearanceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_appearance_is_saved_and_rendered_from_the_user_record(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $colors = [
            'body' => '#eeeeee',
            'surface' => '#ffffff',
            'button' => '#123456',
            'text' => '#222222',
        ];

        $this->actingAs($user)->post(route('admin.profile.appearance'), [
            'theme' => 'custom',
            'display_mode' => 'dark',
            'colors' => $colors,
        ])->assertRedirect(route('admin.profile.show', ['tab' => 'appearance']));

        $this->actingAs($user->fresh())->get(route('admin.profile.show', ['tab' => 'appearance']))
            ->assertOk()
            ->assertSee('data-bs-theme="dark" data-admin-theme="custom"', false)
            ->assertSee('--brand-ink: #123456', false)
            ->assertSee('id="appearance-custom" checked', false)
            ->assertSee('profile-photo-picker')
            ->assertSee('profile-photo-avatar')
            ->assertDontSee('ui-avatars.com');

        $this->postJson(route('admin.profile.appearance'), ['display_mode' => 'light'])
            ->assertOk()
            ->assertJson(['display_mode' => 'light']);

        $this->assertSame('custom', $user->fresh()->adminTheme());
        $this->assertEquals($colors, $user->fresh()->custom_admin_colors);

        $otherUser = User::factory()->create(['role' => 'editor', 'status' => 'active']);
        $this->actingAs($otherUser)->get(route('admin.profile.show'))
            ->assertOk()
            ->assertSee('data-bs-theme="light" data-admin-theme="default"', false);
    }

    public function test_invalid_custom_colors_are_rejected(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $this->actingAs($user)->postJson(route('admin.profile.appearance'), [
            'theme' => 'custom',
            'colors' => ['button' => 'red'],
        ])->assertUnprocessable()->assertJsonValidationErrors(['colors.button']);
    }

    public function test_profile_upload_adds_an_image_to_the_media_library_and_can_be_saved(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $response = $this->actingAs($user)->post(route('admin.media.store'), [
            'image_picker' => '1',
            'file' => UploadedFile::fake()->image('profile.png', 16, 16),
        ], ['Accept' => 'application/json']);

        $path = $response->json('media.path');
        try {
            $response->assertOk()->assertJsonPath('media.mime_type', 'image/webp');
            $this->assertFileExists(public_path($path));
            $this->put(route('admin.profile.update'), [
                'email' => $user->email,
                'avatar' => $path,
            ])->assertSessionHasNoErrors();
            $this->assertSame($path, $user->fresh()->avatar);
            $this->get(route('admin.profile.show'))->assertOk()
                ->assertSee('value="'.$path.'"', false)
                ->assertSee('data-image-remove', false);
            $this->put(route('admin.profile.update'), [
                'email' => $user->email,
                'avatar' => '',
            ])->assertSessionHasNoErrors();
            $this->assertNull($user->fresh()->avatar);
            $this->assertFileExists(public_path($path));
            $this->get(route('admin.media.index'))->assertOk()
                ->assertSee('profile');
            $mediaId = $response->json('media.id');
            $this->delete(route('admin.media.destroy', $mediaId))->assertRedirect();
            $this->assertSoftDeleted('media', ['id' => $mediaId]);
            $this->assertFileExists(public_path($path));
            $this->get(route('admin.media.index', ['view' => 'trash', 'selected' => $mediaId]))
                ->assertOk()->assertSee('Restore file');
            $this->patch(route('admin.media.restore', $mediaId))->assertRedirect();
            $this->assertDatabaseHas('media', ['id' => $mediaId, 'deleted_at' => null]);
        } finally {
            if ($path) {
                File::delete(public_path($path));
            }
        }
    }

    public function test_selected_media_can_be_moved_to_trash_together(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        [$first, $second, $untouched] = collect(range(1, 3))->map(fn ($number) => Media::create([
            'filename' => "bulk-{$number}.pdf",
            'original_name' => "bulk-{$number}.pdf",
            'title' => "Bulk test file {$number}",
            'path' => "uploads/bulk-{$number}.pdf",
            'disk' => 'public',
            'mime_type' => 'application/pdf',
            'size' => 128,
            'user_id' => $user->id,
        ]));

        $this->actingAs($user)->get(route('admin.media.index'))
            ->assertOk()->assertSee('Move selected to Trash');

        $this->delete(route('admin.media.bulk-destroy'), ['ids' => [$first->id, $second->id]])
            ->assertRedirect(route('admin.media.index'))
            ->assertSessionHas('success', '2 files moved to Trash.');

        $this->assertSoftDeleted($first);
        $this->assertSoftDeleted($second);
        $this->assertNotSoftDeleted($untouched);
    }

    public function test_toolbar_search_and_account_shortcuts_work(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->actingAs($user)->get(route('admin.dashboard'))->assertOk()
            ->assertSee('Account menu')->assertSee('Search CMS')
            ->assertSee(route('admin.profile.show', ['tab' => 'security']))
            ->assertSee(route('admin.profile.show', ['tab' => 'notifications']));

        $this->getJson(route('admin.search', ['q' => 'Cleaning']))->assertOk()
            ->assertJsonFragment(['type' => 'Services']);

        $this->get(route('admin.profile.show', ['tab' => 'security']))->assertOk()
            ->assertSee('class="tab-pane fade show active" id="tab-security"', false);
        $this->put(route('admin.profile.notifications'), ['notify_inquiries' => '0'])
            ->assertRedirect(route('admin.profile.show', ['tab' => 'notifications']));
        $this->assertFalse($user->fresh()->notify_inquiries);
        $this->actingAs($user->fresh())->get(route('admin.dashboard'))->assertOk()->assertSee('Lead alerts are off');
    }

    public function test_sidebar_account_displays_display_name_and_profile_renders_compact_photo_picker(): void
    {
        $user = User::factory()->create([
            'name' => 'Development Superadmin',
            'display_name' => 'Superadmin',
            'role' => 'superadmin',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('class="sidebar-account-name">Superadmin</a>', false)
            ->assertDontSee('class="sidebar-account-name">Development Superadmin</a>', false);

        $this->actingAs($user)->get(route('admin.profile.show'))
            ->assertOk()
            ->assertSee('class="sidebar-account-name">Superadmin</a>', false)
            ->assertDontSee('class="sidebar-account-name">Development Superadmin</a>', false)
            ->assertSee('profile-photo-picker')
            ->assertSee('profile-photo-avatar');
    }
}
