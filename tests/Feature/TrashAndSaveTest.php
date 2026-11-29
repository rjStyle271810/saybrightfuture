<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Tests\TestCase;

class TrashAndSaveTest extends TestCase
{
    protected function getSuperadmin(): User
    {
        return User::where('role', 'superadmin')->first() ?? User::factory()->create(['role' => 'superadmin']);
    }

    public function test_saving_page_stays_on_edit_screen(): void
    {
        $this->actingAs($this->getSuperadmin());

        $page = Page::first();
        $this->assertNotNull($page);

        $response = $this->put('/admin/pages/' . $page->id, [
            'title' => 'Updated Title Keep Screen',
            'status' => 'published',
            'submit_action' => 'save',
        ]);

        $response->assertRedirect('/admin/pages/' . $page->id . '/edit');
        $response->assertSessionHas('success');
    }

    public function test_saving_with_save_and_close_redirects_to_list(): void
    {
        $this->actingAs($this->getSuperadmin());

        $page = Page::first();
        $this->assertNotNull($page);

        $response = $this->put('/admin/pages/' . $page->id, [
            'title' => 'Updated Title Back To List',
            'status' => 'published',
            'submit_action' => 'save_close',
        ]);

        $response->assertRedirect('/admin/pages');
        $response->assertSessionHas('success');
    }

    public function test_delete_page_moves_to_trash_not_permanent(): void
    {
        $this->actingAs($this->getSuperadmin());

        // Create a test page to trash
        $testPage = Page::create([
            'slug' => 'test-trash-page-' . uniqid(),
            'title' => 'Test Trash Page',
            'template' => 'default',
            'status' => 'draft',
        ]);

        // Delete (Move to Trash)
        $response = $this->delete('/admin/pages/' . $testPage->id);
        $response->assertRedirect('/admin/pages');
        $response->assertSessionHas('success');

        // Verify page still exists in database as trashed
        $this->assertSoftDeleted('pages', ['id' => $testPage->id]);

        // Verify it appears in trash tab
        $trashResponse = $this->get('/admin/pages?status=trash');
        $trashResponse->assertStatus(200);
        $trashResponse->assertSee('Test Trash Page');

        // Restore from trash
        $restoreResponse = $this->post('/admin/pages/' . $testPage->id . '/restore');
        $restoreResponse->assertRedirect('/admin/pages?status=trash');

        $this->assertNotSoftDeleted('pages', ['id' => $testPage->id]);

        // Move to trash again and permanently force-delete
        $this->delete('/admin/pages/' . $testPage->id);
        $forceDeleteResponse = $this->delete('/admin/pages/' . $testPage->id . '/force-delete');
        $forceDeleteResponse->assertRedirect('/admin/pages?status=trash');

        // Verify completely gone from database
        $this->assertDatabaseMissing('pages', ['id' => $testPage->id]);
    }
}
