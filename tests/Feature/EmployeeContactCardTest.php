<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use App\Services\QrCodeGenerator;
use Database\Seeders\EmployeePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeContactCardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EmployeePermissionSeeder::class);
    }

    public function test_qr_code_is_generated_uniquely_for_each_employee(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(['employees.view']);

        $firstEmployee = Employee::create([
            'full_name' => 'سارا محمدی',
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => true,
        ]);

        $secondEmployee = Employee::create([
            'full_name' => 'رضا کریمی',
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => true,
        ]);

        $this->assertNotSame($firstEmployee->token, $secondEmployee->token);

        $firstSvgResponse = $this->actingAs($admin)
            ->get(route('dashboard.employees.qr-code', ['employee' => $firstEmployee, 'format' => 'svg']));
        $secondSvgResponse = $this->actingAs($admin)
            ->get(route('dashboard.employees.qr-code', ['employee' => $secondEmployee, 'format' => 'svg']));

        $firstSvgResponse->assertOk();
        $secondSvgResponse->assertOk();
        $this->assertStringContainsString('<svg', $firstSvgResponse->getContent());
        $this->assertNotSame($firstSvgResponse->getContent(), $secondSvgResponse->getContent());

        $pngResponse = $this->actingAs($admin)
            ->get(route('dashboard.employees.qr-code', ['employee' => $firstEmployee, 'format' => 'png']));
        $pngResponse->assertOk();
        $this->assertStringStartsWith("\x89PNG", $pngResponse->getContent());
    }

    public function test_token_remains_immutable_after_updating_employee(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(['employees.edit']);

        $employee = Employee::create([
            'full_name' => 'مهدی حسینی',
            'mobile' => '09120000001',
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => true,
        ]);

        $originalToken = $employee->token;

        $this->actingAs($admin)
            ->put(route('dashboard.employees.update', $employee), [
                'token' => '00000000-0000-0000-0000-000000000000',
                'full_name' => 'مهدی حسینی ویرایش شده',
                'mobile' => '09120000002',
                'display_mode' => Employee::DISPLAY_MODE_VCF,
                'is_active' => '1',
            ])
            ->assertRedirect(route('dashboard.employees.show', $employee));

        $employee->refresh();
        $this->assertSame($originalToken, $employee->token);

        $employee->token = '11111111-1111-1111-1111-111111111111';
        $employee->save();
        $employee->refresh();
        $this->assertSame($originalToken, $employee->token);
    }

    public function test_vcf_display_mode_returns_dynamic_vcard_directly(): void
    {
        $employee = Employee::create([
            'full_name' => 'امیر رضایی',
            'job_title' => 'مدیر محصول',
            'company_name' => 'جالیزان',
            'mobile' => '09121234567',
            'display_mode' => Employee::DISPLAY_MODE_VCF,
            'is_active' => true,
        ]);

        $response = $this->get(route('contact-cards.show', $employee->token));

        $response->assertOk();
        $this->assertStringContainsString('text/vcard', (string) $response->headers->get('Content-Type'));
        $content = $response->getContent();
        $this->assertStringContainsString('BEGIN:VCARD', $content);
        $this->assertStringContainsString('VERSION:3.0', $content);
        $this->assertStringContainsString('END:VCARD', $content);
    }

    public function test_page_display_mode_renders_contact_card_page_and_save_button(): void
    {
        $employee = Employee::create([
            'full_name' => 'نگار احمدی',
            'job_title' => 'طراح رابط کاربری',
            'company_name' => 'شرکت نمونه',
            'mobile' => '09123456789',
            'phone' => '02188776655',
            'email' => 'negar@example.com',
            'website' => 'https://example.com',
            'company_address' => 'تهران، خیابان ولیعصر',
            'social_links' => [
                ['platform' => 'linkedin', 'label' => 'لینکدین', 'url' => 'https://linkedin.com/in/negar'],
            ],
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => true,
        ]);

        $response = $this->get(route('contact-cards.show', $employee->token));

        $response->assertOk()
            ->assertViewIs('contact-cards.show')
            ->assertSee('نگار احمدی')
            ->assertSee('طراح رابط کاربری')
            ->assertSee('شرکت نمونه')
            ->assertSee('tel:09123456789', false)
            ->assertSee('mailto:negar@example.com', false)
            ->assertSee('ذخیره مخاطب')
            ->assertSee(route('contact-cards.vcard', $employee->token), false)
            ->assertSee('لینکدین');

        $vcardResponse = $this->get(route('contact-cards.vcard', $employee->token));
        $vcardResponse->assertOk();
        $this->assertStringContainsString('text/vcard', (string) $vcardResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('BEGIN:VCARD', $vcardResponse->getContent());
    }

    public function test_changing_display_mode_does_not_change_qr_code(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(['employees.edit']);

        $employee = Employee::create([
            'full_name' => 'پویا شریفی',
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => true,
        ]);

        $qrGenerator = app(QrCodeGenerator::class);
        $qrBefore = $qrGenerator->generateForEmployee($employee, 'svg');
        $tokenBefore = $employee->token;

        $this->actingAs($admin)
            ->patch(route('dashboard.employees.display-mode', $employee), [
                'display_mode' => Employee::DISPLAY_MODE_VCF,
            ])
            ->assertRedirect();

        $employee->refresh();
        $qrAfter = $qrGenerator->generateForEmployee($employee, 'svg');

        $this->assertSame(Employee::DISPLAY_MODE_VCF, $employee->display_mode);
        $this->assertSame($tokenBefore, $employee->token);
        $this->assertSame($qrBefore, $qrAfter);
    }

    public function test_persian_utf8_information_is_rendered_correctly_in_vcard(): void
    {
        $employee = Employee::create([
            'full_name' => 'علیرضا کاظمی',
            'job_title' => 'مهندس نرم‌افزار',
            'company_name' => 'جالیزان هوشمند',
            'company_address' => 'تهران، میدان آزادی',
            'notes' => 'پاسخگویی در ساعات اداری',
            'display_mode' => Employee::DISPLAY_MODE_VCF,
            'is_active' => true,
        ]);

        $content = $this->get(route('contact-cards.vcard', $employee->token))->getContent();

        $this->assertStringContainsString('FN;CHARSET=UTF-8:علیرضا کاظمی', $content);
        $this->assertStringContainsString('ORG;CHARSET=UTF-8:جالیزان هوشمند', $content);
        $this->assertStringContainsString('TITLE;CHARSET=UTF-8:مهندس نرم‌افزار', $content);
        $this->assertStringContainsString('ADR;TYPE=WORK;CHARSET=UTF-8:;;تهران، میدان آزادی;;;;', $content);
        $this->assertStringContainsString('NOTE;CHARSET=UTF-8:پاسخگویی در ساعات اداری', $content);
    }

    public function test_updating_employee_immediately_updates_outputs(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(['employees.edit']);

        $employee = Employee::create([
            'full_name' => 'حسین نوری',
            'mobile' => '09121111111',
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('dashboard.employees.update', $employee), [
                'full_name' => 'حسین نوری‌پور',
                'mobile' => '09129999999',
                'display_mode' => Employee::DISPLAY_MODE_PAGE,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->get(route('contact-cards.show', $employee->token))
            ->assertOk()
            ->assertSee('حسین نوری‌پور')
            ->assertSee('09129999999');

        $vcardContent = $this->get(route('contact-cards.vcard', $employee->token))->getContent();
        $this->assertStringContainsString('حسین نوری‌پور', $vcardContent);
        $this->assertStringContainsString('09129999999', $vcardContent);
    }

    public function test_invalid_token_inactive_or_deleted_employee_returns_404(): void
    {
        $this->get('/c/non-existent-token')->assertNotFound();
        $this->get('/c/non-existent-token/vcard')->assertNotFound();

        $inactive = Employee::create([
            'full_name' => 'کارمند غیرفعال',
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => false,
        ]);

        $this->get(route('contact-cards.show', $inactive->token))->assertNotFound();
        $this->get(route('contact-cards.vcard', $inactive->token))->assertNotFound();

        $deleted = Employee::create([
            'full_name' => 'کارمند حذف‌شده',
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => true,
        ]);
        $deletedToken = $deleted->token;
        $deleted->delete();

        $this->get(route('contact-cards.show', $deletedToken))->assertNotFound();
        $this->get(route('contact-cards.vcard', $deletedToken))->assertNotFound();
    }

    public function test_empty_optional_fields_are_not_rendered_in_page_or_vcard(): void
    {
        $employee = Employee::create([
            'full_name' => 'کارمند ساده',
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => true,
        ]);

        $pageResponse = $this->get(route('contact-cards.show', $employee->token));
        $pageResponse->assertOk()
            ->assertSee('کارمند ساده')
            ->assertDontSee('شماره موبایل')
            ->assertDontSee('تلفن ثابت')
            ->assertDontSee('ایمیل')
            ->assertDontSee('وب‌سایت')
            ->assertDontSee('آدرس شرکت')
            ->assertDontSee('توضیحات تکمیلی')
            ->assertDontSee('شبکه‌های اجتماعی');

        $vcardContent = $this->get(route('contact-cards.vcard', $employee->token))->getContent();
        $this->assertStringNotContainsString('ORG;', $vcardContent);
        $this->assertStringNotContainsString('TITLE;', $vcardContent);
        $this->assertStringNotContainsString('TEL;', $vcardContent);
        $this->assertStringNotContainsString('EMAIL;', $vcardContent);
        $this->assertStringNotContainsString('URL:', $vcardContent);
        $this->assertStringNotContainsString('ADR;', $vcardContent);
        $this->assertStringNotContainsString('NOTE;', $vcardContent);
    }

    public function test_permissions_enforce_employee_management_access(): void
    {
        $employee = Employee::create([
            'full_name' => 'مریم جلالی',
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => true,
        ]);

        $unauthorized = User::factory()->create();
        $this->actingAs($unauthorized)
            ->get(route('dashboard.employees.index'))
            ->assertForbidden();

        $viewer = User::factory()->create();
        $viewer->givePermissionTo(['employees.view']);

        $this->actingAs($viewer)->get(route('dashboard.employees.index'))->assertOk();
        $this->actingAs($viewer)->get(route('dashboard.employees.show', $employee))->assertOk();
        $this->actingAs($viewer)->get(route('dashboard.employees.create'))->assertForbidden();
        $this->actingAs($viewer)->get(route('dashboard.employees.edit', $employee))->assertForbidden();
        $this->actingAs($viewer)->delete(route('dashboard.employees.destroy', $employee))->assertForbidden();

        $manager = User::factory()->create();
        $manager->givePermissionTo(['employees.view', 'employees.create', 'employees.edit', 'employees.delete']);

        $this->actingAs($manager)
            ->post(route('dashboard.employees.store'), [
                'full_name' => 'کارمند جدید',
                'display_mode' => Employee::DISPLAY_MODE_PAGE,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('employees', ['full_name' => 'کارمند جدید']);
    }
}
