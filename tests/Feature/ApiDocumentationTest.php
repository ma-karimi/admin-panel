<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ApiDocumentationPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ApiDocumentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_documentation_permission_seeder_creates_expected_permissions_idempotently(): void
    {
        $this->seed(ApiDocumentationPermissionSeeder::class);
        $this->seed(ApiDocumentationPermissionSeeder::class);

        $this->assertSame(2, Permission::whereIn('name', [
            'api-docs.view',
            'api-docs.download-postman',
        ])->count());

        $this->assertDatabaseHas('permissions', [
            'name' => 'api-docs.view',
            'fa_name' => 'نمایش مستندات',
        ]);

        $this->assertDatabaseHas('permissions', [
            'name' => 'api-docs.download-postman',
            'fa_name' => 'دانلود فایل پستمن کالکشن',
        ]);
    }

    public function test_guests_cannot_access_api_documentation_or_postman_export(): void
    {
        $this->get(route('l5-swagger.default.api'))->assertRedirect('/login');
        $this->get(route('dashboard.api-docs.postman'))->assertRedirect('/login');
    }

    public function test_permissions_control_api_docs_postman_download_and_sidebar_visibility(): void
    {
        $this->seed(ApiDocumentationPermissionSeeder::class);

        $unauthorized = User::factory()->create();
        $this->actingAs($unauthorized)->get(route('l5-swagger.default.api'))->assertForbidden();
        $this->actingAs($unauthorized)->get(route('dashboard.api-docs.postman'))->assertForbidden();
        $this->actingAs($unauthorized)
            ->get('/home')
            ->assertOk()
            ->assertDontSee('توسعه‌دهندگان')
            ->assertDontSee('href="' . route('l5-swagger.default.api') . '"', false)
            ->assertDontSee('href="' . route('dashboard.api-docs.postman') . '"', false);

        $docsViewer = User::factory()->create();
        $docsViewer->givePermissionTo('api-docs.view');

        $this->actingAs($docsViewer)
            ->get('/home')
            ->assertOk()
            ->assertSee('توسعه‌دهندگان')
            ->assertSee('href="' . route('l5-swagger.default.api') . '"', false)
            ->assertDontSee('href="' . route('dashboard.api-docs.postman') . '"', false);

        $this->actingAs($docsViewer)->get(route('l5-swagger.default.api'))->assertOk();
        $this->actingAs($docsViewer)->get(route('dashboard.api-docs.postman'))->assertForbidden();

        $postmanDownloader = User::factory()->create();
        $postmanDownloader->givePermissionTo('api-docs.download-postman');

        $this->actingAs($postmanDownloader)
            ->get('/home')
            ->assertOk()
            ->assertSee('توسعه‌دهندگان')
            ->assertDontSee('href="' . route('l5-swagger.default.api') . '"', false)
            ->assertSee('href="' . route('dashboard.api-docs.postman') . '"', false);

        $this->actingAs($postmanDownloader)->get(route('l5-swagger.default.api'))->assertForbidden();

        $downloadResponse = $this->actingAs($postmanDownloader)->get(route('dashboard.api-docs.postman'));
        $downloadResponse->assertOk();
        $downloadResponse->assertHeader('content-disposition', 'attachment; filename=jalizan-hub-api.postman_collection.json');

        $collection = json_decode($downloadResponse->streamedContent(), true);
        $this->assertIsArray($collection);
        $this->assertSame(
            'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
            $collection['info']['schema'] ?? null
        );
        $this->assertNotEmpty($collection['item'] ?? []);
    }
}
