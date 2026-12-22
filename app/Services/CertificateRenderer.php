<?php

namespace App\Services;

use App\Models\Certificate;
use App\Support\QrCode;

/**
 * Builds the pieces of a certificate page: the QR code, the logo and the PDF file.
 *
 * The QR code is drawn by App\Support\QrCode (no package). The PDF file needs one optional package (see README):
 *   composer require barryvdh/laravel-dompdf
 * Without it the certificate still opens as a printable page and the browser can "Save as PDF".
 */
class CertificateRenderer
{
    public function pdfAvailable(): bool
    {
        return class_exists(\Barryvdh\DomPDF\Facade\Pdf::class);
    }

    /** QR code (list of rows of booleans) that opens the verification page. Built in: no package needed. */
    public function qrMatrix(Certificate $certificate): ?array
    {
        try {
            return QrCode::matrix($certificate->verify_url);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    /** Logo as an inline data URI (works in the browser and inside the PDF). Null if no logo file exists. */
    public function logoDataUri(): ?string
    {
        $path = public_path((string) config('bloodcamp.logo'));
        if (! is_file($path)) {
            return null;
        }

        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'svg' => 'image/svg+xml',
            default => 'image/png',
        };

        return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($path));
    }

    /** @return array<string, mixed> data used by certificates/document.blade.php */
    public function viewData(Certificate $certificate, bool $forPdf): array
    {
        return [
            'certificate' => $certificate,
            'orgName' => config('bloodcamp.organization_name'),
            'tagline' => config('bloodcamp.organization_tagline'),
            'signatory' => config('bloodcamp.signatory_name'),
            'logo' => $this->logoDataUri(),
            'qrMatrix' => $this->qrMatrix($certificate),
            'forPdf' => $forPdf,
        ];
    }

    /** The PDF as a binary string. Throws RuntimeException when the PDF package is not installed. */
    public function pdf(Certificate $certificate): string
    {
        if (! $this->pdfAvailable()) {
            throw new \RuntimeException('PDF package not installed');
        }

        return \Barryvdh\DomPDF\Facade\Pdf::loadView('certificates.pdf', $this->viewData($certificate, true))
            ->setPaper('a4', 'landscape')
            ->output();
    }
}
