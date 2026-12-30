<?php

namespace App\Services;

use App\Models\Employee;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeGenerator
{
    public function generateForEmployee(Employee $employee, string $format = 'svg'): string
    {
        return $this->generateForUrl($employee->contact_card_url, $format);
    }

    public function generateForUrl(string $url, string $format = 'svg'): string
    {
        $normalizedFormat = strtolower($format) === 'png' ? 'png' : 'svg';

        $options = new QROptions([
            'outputInterface' => $normalizedFormat === 'png'
                ? QRGdImagePNG::class
                : QRMarkupSVG::class,
            'eccLevel' => EccLevel::M,
            'scale' => $normalizedFormat === 'png' ? 10 : 8,
            'outputBase64' => false,
        ]);

        return (string) (new QRCode($options))->render($url);
    }
}
