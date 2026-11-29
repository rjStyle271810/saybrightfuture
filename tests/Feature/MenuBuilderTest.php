<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MenuBuilderTest extends TestCase
{
    use DatabaseTransactions;

    public function test_order_nesting_and_label_are_saved_without_changing_destinations(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $activeMenuIds = Menu::where('location', 'header')->where('is_active', true)->pluck('id');
        $menu = null;

        try {
            $this->actingAs($user);
            Menu::whereKey($activeMenuIds)->update(['is_active' => false]);
            $menu = Menu::create(['name' => 'Test Menu', 'slug' => 'test-menu-builder', 'location' => 'header', 'is_active' => true]);
            $home = $menu->items()->create(['title' => 'Home', 'url' => '/', 'type' => 'custom', 'sort_order' => 1]);
            $about = $menu->items()->create(['title' => 'About us', 'url' => '/about', 'type' => 'custom', 'sort_order' => 2]);
            $contact = $menu->items()->create(['title' => 'Contact', 'url' => '/contact', 'type' => 'custom', 'sort_order' => 3]);

            $this->get(route('admin.menus.index', ['menu' => $menu->id]))
                ->assertOk()->assertSee('Navigation label')->assertSee('Menu parent')->assertSee('Screen options');

            $this->put(route('admin.menus.update', $menu), [
                'name' => $menu->name,
                'location' => 'header',
                'menu_structure' => json_encode([
                    ['id' => $contact->id, 'parent_id' => null, 'title' => 'Contact'],
                    ['id' => $home->id, 'parent_id' => null, 'title' => 'Home'],
                    ['id' => $about->id, 'parent_id' => $home->id, 'title' => 'About', 'url' => '/changed'],
                ]),
            ])->assertSessionHasNoErrors();

            $this->assertSame(1, $contact->fresh()->sort_order);
            $this->assertSame(2, $home->fresh()->sort_order);
            $this->assertDatabaseHas('menu_items', [
                'id' => $about->id, 'parent_id' => $home->id, 'title' => 'About', 'url' => '/about',
            ]);
            $response = $this->get(route('home'))->assertOk();
            $this->assertMatchesRegularExpression('~href="/about" target="_self"\s*>About</a>~', $response->getContent());

            $this->put(route('admin.menus.update', $menu), [
                'name' => 'Should not be saved',
                'location' => 'header',
                'menu_structure' => json_encode([
                    ['id' => $home->id, 'parent_id' => $about->id],
                    ['id' => $about->id, 'parent_id' => $home->id],
                    ['id' => $contact->id, 'parent_id' => null],
                ]),
            ])->assertSessionHasErrors('menu_structure');
            $this->assertSame('Test Menu', $menu->fresh()->name);
        } finally {
            if ($menu) {
                $menu->items()->delete();
                $menu->forceDelete();
            }
            Menu::whereKey($activeMenuIds)->update(['is_active' => true]);
            $user->delete();
        }
    }

    public function test_blog_articles_categories_and_faqs_can_be_added_as_public_links(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $menu = Menu::create(['name' => 'Public links', 'slug' => 'test-public-links']);
        $article = \App\Models\SectionPost::published('blog')->firstOrFail();

        $this->get(route('admin.menus.index', ['menu' => $menu->id]))->assertOk()
            ->assertSee('Blog')->assertSee('Blog categories')->assertSee('Service categories');
        $this->post(route('admin.menus.add-item', $menu), [
            'type' => 'article', 'article_ids' => [$article->id],
        ])->assertSessionHasNoErrors();
        $this->post(route('admin.menus.add-item', $menu), [
            'type' => 'public-link', 'link_keys' => ['blog', 'faqs', 'category-home-cleaning'],
        ])->assertSessionHasNoErrors();

        $this->assertSame([
            route('blog.show', $article->slug), route('blog.index'), route('faqs'),
            route('blog.index', ['category' => 'home-cleaning']),
        ], $menu->items()->get()->map(fn ($item) => $item->resolved_url)->all());
    }
}
