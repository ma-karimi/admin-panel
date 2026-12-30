<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $nullableFields = [
            'job_title',
            'company_name',
            'mobile',
            'phone',
            'email',
            'website',
            'company_address',
            'notes',
        ];

        $merged = [];
        foreach ($nullableFields as $field) {
            if ($this->has($field) && trim((string) $this->input($field)) === '') {
                $merged[$field] = null;
            }
        }

        if ($this->has('social_links') && is_array($this->input('social_links'))) {
            $filtered = [];
            foreach ($this->input('social_links') as $link) {
                if (! is_array($link)) {
                    continue;
                }

                $url = trim((string) ($link['url'] ?? ''));
                $label = trim((string) ($link['label'] ?? ''));
                $platform = trim((string) ($link['platform'] ?? ''));

                if ($url === '' && $label === '' && $platform === '') {
                    continue;
                }

                $filtered[] = [
                    'platform' => $platform !== '' ? $platform : 'link',
                    'label' => $label,
                    'url' => $url,
                ];
            }

            $merged['social_links'] = $filtered;
        }

        if ($merged !== []) {
            $this->merge($merged);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'mobile' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'url', 'max:255'],
            'company_address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'display_mode' => ['required', 'string', Rule::in([Employee::DISPLAY_MODE_PAGE, Employee::DISPLAY_MODE_VCF])],
            'is_active' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'company_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:5120'],
            'remove_avatar' => ['nullable', 'boolean'],
            'remove_company_logo' => ['nullable', 'boolean'],
            'social_links' => ['nullable', 'array', 'max:15'],
            'social_links.*.platform' => ['nullable', 'string', 'max:50'],
            'social_links.*.label' => ['nullable', 'string', 'max:100'],
            'social_links.*.url' => ['required_with:social_links.*.label', 'nullable', 'url', 'max:500'],
        ];
    }
}
