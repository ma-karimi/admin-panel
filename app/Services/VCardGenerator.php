<?php

namespace App\Services;

use App\Models\Employee;

class VCardGenerator
{
    /**
     * Generate a vCard 3.0 payload dynamically from an Employee model.
     */
    public function generate(Employee $employee): string
    {
        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            'FN;CHARSET=UTF-8:'.$this->escape((string) $employee->full_name),
            'N;CHARSET=UTF-8:;'.$this->escape((string) $employee->full_name).';;;',
        ];

        if ($this->hasValue($employee->company_name)) {
            $lines[] = 'ORG;CHARSET=UTF-8:'.$this->escape((string) $employee->company_name);
        }

        if ($this->hasValue($employee->job_title)) {
            $lines[] = 'TITLE;CHARSET=UTF-8:'.$this->escape((string) $employee->job_title);
        }

        if ($this->hasValue($employee->mobile)) {
            $lines[] = 'TEL;TYPE=CELL,VOICE:'.$this->sanitizePhone((string) $employee->mobile);
        }

        if ($this->hasValue($employee->phone)) {
            $lines[] = 'TEL;TYPE=WORK,VOICE:'.$this->sanitizePhone((string) $employee->phone);
        }

        if ($this->hasValue($employee->email)) {
            $lines[] = 'EMAIL;TYPE=WORK,INTERNET:'.$this->escape((string) $employee->email);
        }

        if ($this->hasValue($employee->website)) {
            $lines[] = 'URL:'.$this->escape((string) $employee->website);
        }

        if ($this->hasValue($employee->company_address)) {
            $lines[] = 'ADR;TYPE=WORK;CHARSET=UTF-8:;;'.$this->escape((string) $employee->company_address).';;;;';
        }

        foreach ($employee->normalized_social_links as $link) {
            $type = strtoupper(preg_replace('/[^A-Za-z0-9_-]/', '', $link['platform']) ?: 'SOCIAL');
            $lines[] = 'URL;TYPE='.$type.':'.$this->escape($link['url']);
        }

        if ($this->hasValue($employee->notes)) {
            $lines[] = 'NOTE;CHARSET=UTF-8:'.$this->escape((string) $employee->notes);
        }

        $lines[] = 'REV:'.now()->utc()->format('Ymd\THis\Z');
        $lines[] = 'END:VCARD';

        return implode("\r\n", $lines)."\r\n";
    }

    private function hasValue(?string $value): bool
    {
        return $value !== null && trim($value) !== '';
    }

    private function sanitizePhone(string $phone): string
    {
        return trim(preg_replace('/\s+/', '', $phone) ?? $phone);
    }

    private function escape(string $value): string
    {
        $value = str_replace(["\r\n", "\r"], "\n", trim($value));
        $value = str_replace('\\', '\\\\', $value);
        $value = str_replace([';', ','], ['\\;', '\\,'], $value);

        return str_replace("\n", '\\n', $value);
    }
}
