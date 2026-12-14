<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogAndMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_blog_and_menu_routes_require_authentication(): void
    {
        $this->get('/dashboard/blog-posts')->assertRedirect('/login');
        $this->get('/dashboard/blog-categories')->assertRedirect('/login');
        $this->get('/dashboard/menu')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_manage_blog_categories_and_posts(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/dashboard/blog-categories', [
                'title' => 'اخبار تکنولوژی',
                'slug' => 'tech-news',
                'noindex' => '1',
                'state' => 1,
            ])
            ->assertRedirect('/dashboard/blog-categories');

        $category = BlogCategory::where('slug', 'tech-news')->firstOrFail();
        $this->assertTrue($category->noindex);

        $this->actingAs($user)
            ->post('/dashboard/blog-posts', [
                'title' => 'اولین مطلب آزمایشی',
                'slug' => 'first-test-post',
                'meta_title' => 'عنوان سئو',
                'view_name' => 'توضیحات متا برای تست',
                'blog_category_id' => $category->id,
                'blog_categories' => [$category->id],
                'status' => PostStatus::Published->value,
                'publish_mode' => 'now',
                'content' => '<p>محتوای تستی</p>',
            ])
            ->assertRedirect('/dashboard/blog-posts');

        $post = BlogPost::where('slug', 'first-test-post')->firstOrFail();
        $this->assertEquals(PostStatus::Published->value, $post->status);
        $this->assertTrue($post->blog_categories()->where('blog_categories.id', $category->id)->exists());

        $this->actingAs($user)->get('/dashboard/blog-posts')->assertOk()->assertSee('اولین مطلب آزمایشی');
        $this->actingAs($user)->get('/dashboard/blog-categories')->assertOk()->assertSee('اخبار تکنولوژی');
    }

    public function test_authenticated_user_can_manage_and_sync_site_menu(): void
    {
        $user = User::factory()->create();

        $rootRes = $this->actingAs($user)->postJson('/dashboard/menu', [
            'name' => 'مجله',
            'to' => '/mag',
            'level' => '2',
            'strong' => 'bold',
        ]);
        $rootRes->assertCreated();
        $rootId = $rootRes->json('data.id');

        $childRes = $this->actingAs($user)->postJson('/dashboard/menu', [
            'name' => 'اخبار',
            'to' => '/mag/news',
            'parent_id' => $rootId,
        ]);
        $childRes->assertCreated();
        $childId = $childRes->json('data.id');

        $syncRes = $this->actingAs($user)->postJson('/dashboard/menu/sync', [
            'menu_items' => [
                [
                    'id' => $rootId,
                    'name' => 'مجله جالیزان',
                    'to' => '/mag',
                    'level' => '2',
                    'strong' => 'bold',
                    'children' => [
                        [
                            'id' => $childId,
                            'name' => 'اخبار روز',
                            'to' => '/mag/news',
                            'children' => [],
                        ],
                    ],
                ],
            ],
        ]);

        $syncRes->assertOk();
        $this->assertDatabaseHas('menus', ['id' => $rootId, 'title' => 'مجله جالیزان', 'order' => 1]);
        $this->assertDatabaseHas('menus', ['id' => $childId, 'title' => 'اخبار روز', 'parent_id' => $rootId]);
    }

    public function test_public_v2_api_endpoints_return_expected_payloads(): void
    {
        $category = BlogCategory::create([
            'title' => 'آموزش',
            'slug' => 'tutorials',
            'state' => 1,
            'noindex' => false,
        ]);

        $post = BlogPost::create([
            'title' => 'راهنمای شروع',
            'slug' => 'getting-started',
            'view_name' => 'خلاصه متا',
            'content' => '<p>متن کامل</p>',
            'blog_category_id' => $category->id,
            'status' => PostStatus::Published->value,
            'published_at' => now()->subMinute(),
        ]);
        $post->blog_categories()->sync([$category->id]);

        $menu = new Menu(['title' => 'خانه', 'url' => '/', 'level' => '1', 'order' => 1]);
        $menu->saveAsRoot();

        $this->getJson('/api/v2/blog-posts')
            ->assertOk()
            ->assertJsonPath('items.data.0.slug', 'getting-started')
            ->assertJsonPath('categories.0.slug', 'tutorials');

        $this->getJson('/api/v2/blog-posts/getting-started')
            ->assertOk()
            ->assertJsonPath('blog.title', 'راهنمای شروع')
            ->assertJsonPath('blog.content', '<p>متن کامل</p>');

        $this->getJson('/api/v2/blog-categories/tutorials')
            ->assertOk()
            ->assertJsonPath('category.slug', 'tutorials')
            ->assertJsonPath('items.data.0.slug', 'getting-started');

        $this->postJson('/api/v2/mag/check-slug', ['slug' => 'tutorials'])
            ->assertOk()
            ->assertJsonPath('type', 'category');

        $this->postJson('/api/v2/mag/check-slug', ['slug' => 'getting-started'])
            ->assertOk()
            ->assertJsonPath('type', 'post');

        $this->getJson('/api/v2/menus')
            ->assertOk()
            ->assertJsonPath('menus.0.name', 'خانه');
    }
}
