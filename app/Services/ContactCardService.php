<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ContactCardService
{
    public function __construct(
        private readonly VCardGenerator $vCardGenerator,
    ) {}

    public function findActiveByToken(string $token): Employee
    {
        return Employee::query()
            ->where('token', $token)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function shouldServeVcard(Employee $employee): bool
    {
        return $employee->display_mode === Employee::DISPLAY_MODE_VCF;
    }

    public function vcardResponse(Employee $employee): Response
    {
        $content = $this->vCardGenerator->generate($employee);
        $asciiName = Str::slug($employee->full_name) ?: 'contact-'.$employee->id;
        $filename = $asciiName.'.vcf';

        return response($content, 200, [
            'Content-Type' => 'text/vcard; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }
}
