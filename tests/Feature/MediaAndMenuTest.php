<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaAndMenuTest extends TestCase
{
    use DatabaseTransactions;

    protected $superadmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->superadmin = User::where('email', 'superadmin@saybrightfuture.test')->first();
    }

    public function test_superadmin_can_view_media_library(): void
    {
        $response = $this->actingAs($this->superadmin)->get(route('admin.media.index'));
        $response->assertStatus(200);
        $response->assertSee('Media Library');
        $response->assertSee('Attachment Details');
    }

    public function test_superadmin_can_view_menus_builder(): void
    {
        $response = $this->actingAs($this->superadmin)->get(route('admin.menus.index'));
        $response->assertStatus(200);
        $response->assertSee('Navigation Menus');
        $response->assertSee('Add to Menu');
        $response->assertSee('Menu Structure');
    }

    public function test_superadmin_can_view_profile_and_appearance(): void
    {
        $response = $this->actingAs($this->superadmin)->get(route('admin.profile.show'));
        $response->assertStatus(200);
        $response->assertSee('My Account');
        $response->assertSee('Color scheme');
        $response->assertSee('Sayo Logo');
        $response->assertSee('Custom colors');
    }

    public function test_frontend_renders_dynamic_header_and_footer_menus(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('Footer Quick Links');
        $response->assertSee('Footer Services');
        $response->assertSee('Accommodation Support');
        $response->assertSee('Cleaning Services');
    }

    public function test_superadmin_can_access_collapsible_submodule_routes(): void
    {
        $this->actingAs($this->superadmin);

        // Page create
        $response = $this->get(route('admin.pages.create'));
        $response->assertStatus(200);
        $response->assertSee('Add New Page');

        // Service create & categories
        $response = $this->get(route('admin.services.create'));
        $response->assertStatus(200);
        $response->assertSee('Add New Service');

        $response = $this->get(route('admin.services.categories'));
        $response->assertStatus(200);
        $response->assertSee('Service Categories');

        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.faqs.categories'));

        // User create
        $response = $this->get(route('admin.users.create'));
        $response->assertStatus(200);
        $response->assertSee('Add New User');
    }

    public function test_superadmin_can_update_media_asset_details_standard(): void
    {
        $media = Media::firstOrCreate(
            ['filename' => 'test-asset.webp'],
            [
                'original_name' => 'test-asset.png',
                'title' => 'Initial Title',
                'path' => 'uploads/test-asset.webp',
                'disk' => 'public',
                'mime_type' => 'image/webp',
                'size' => 1024,
                'dimensions' => '100x100',
                'alt_text' => 'Initial Alt Text',
                'user_id' => $this->superadmin->id,
            ]
        );

        try {
            $response = $this->actingAs($this->superadmin)->put(route('admin.media.update', $media), [
                'title' => 'Updated Media Title',
                'alt_text' => 'Updated Alt Text Accessibility Description',
            ]);

            $response->assertRedirect(route('admin.media.index', ['selected' => $media->id]));
            $this->assertDatabaseHas('media', [
                'id' => $media->id,
                'title' => 'Updated Media Title',
                'alt_text' => 'Updated Alt Text Accessibility Description',
            ]);
        } finally {
            $media->forceDelete();
        }
    }

    public function test_superadmin_can_update_media_asset_via_ajax_json(): void
    {
        $media = Media::firstOrCreate(
            ['filename' => 'ajax-test-asset.webp'],
            [
                'original_name' => 'ajax-test-asset.png',
                'title' => 'AJAX Title Before',
                'path' => 'uploads/ajax-test-asset.webp',
                'disk' => 'public',
                'mime_type' => 'image/webp',
                'size' => 2048,
                'dimensions' => '200x200',
                'alt_text' => 'AJAX Alt Before',
                'user_id' => $this->superadmin->id,
            ]
        );

        try {
            $response = $this->actingAs($this->superadmin)->json('PUT', route('admin.media.update', $media), [
                'title' => 'AJAX Title After',
                'alt_text' => 'AJAX Alt After Description',
            ]);

            $response->assertStatus(200);
            $response->assertJson([
                'success' => true,
                'media' => [
                    'id' => $media->id,
                    'title' => 'AJAX Title After',
                    'alt_text' => 'AJAX Alt After Description',
                ],
                'message' => 'Attachment details updated successfully.',
            ]);

            $this->assertDatabaseHas('media', [
                'id' => $media->id,
                'title' => 'AJAX Title After',
                'alt_text' => 'AJAX Alt After Description',
            ]);
        } finally {
            $media->forceDelete();
        }
    }

    public function test_media_index_with_selected_parameter_preselects_asset(): void
    {
        $media = Media::firstOrCreate(
            ['filename' => 'preselect-test.webp'],
            [
                'original_name' => 'preselect-test.png',
                'title' => 'Preselect Target',
                'path' => 'uploads/preselect-test.webp',
                'disk' => 'public',
                'mime_type' => 'image/webp',
                'size' => 512,
                'dimensions' => '50x50',
                'alt_text' => 'Preselected Alt Text',
                'user_id' => $this->superadmin->id,
            ]
        );

        try {
            $response = $this->actingAs($this->superadmin)->get(route('admin.media.index', ['selected' => $media->id]));
            $response->assertStatus(200);
            $response->assertSee('value="Preselect Target"', false);
            $response->assertSee('Preselected Alt Text');
            $response->assertSee('#' . $media->id);
            $response->assertSee('Attachment Details');
            $response->assertSee('name="alt_text"', false);
        } finally {
            $media->forceDelete();
        }
    }
}
