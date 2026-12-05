<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\CertificateVerification;
use App\Models\Donor;
use Illuminate\Http\Request;

/**
 * Public certificate verification. It confirms that a certificate number is genuine and shows only
 * non-sensitive facts: masked donor name, month of donation, camp and certificate status.
 * Blood group, contact details and address are never shown.
 */
class CertificateVerificationController extends Controller
{
    public function form()
    {
        return view('public.verify-certificate', ['checked' => false, 'certificate' => null, 'number' => null]);
    }

    // The form posts here and is redirected to the shareable GET link.
    public function lookup(Request $request)
    {
        $data = $request->validate(['number' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9\-]+$/']], [
            'number.regex' => 'A certificate number contains only letters, digits and hyphens.',
        ]);

        return redirect()->route('certificates.verify', ['number' => strtoupper(trim($data['number']))]);
    }

    public function verify(Request $request, string $number)
    {
        $number = strtoupper(mb_substr(trim($number), 0, 60));
        $certificate = preg_match('/^[A-Z0-9\-]+$/', $number) ? Certificate::where('certificate_number', $number)->first() : null;

        CertificateVerification::create([
            'certificate_id' => $certificate?->id,
            'number_checked' => $number,
            'result' => $certificate ? ($certificate->is_valid ? 'valid' : 'revoked') : 'not_found',
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        return view('public.verify-certificate', [
            'checked' => true,
            'certificate' => $certificate,
            'number' => $number,
            'maskedName' => $certificate ? Donor::maskName($certificate->donor_name) : null,
        ]);
    }
}
