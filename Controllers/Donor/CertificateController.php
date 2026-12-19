<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\CertificateRenderer;
use Illuminate\Http\Request;

/** The donor's own certificates: list, print view and PDF download. */
class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $donor = $request->user()->donor;

        return view('donor.certificates', [
            'donor' => $donor,
            'certificates' => $donor->certificates()->orderByDesc('donation_date')->orderByDesc('id')->get(),
            'pdfAvailable' => app(CertificateRenderer::class)->pdfAvailable(),
        ]);
    }

    public function show(Request $request, Certificate $certificate, CertificateRenderer $renderer)
    {
        $this->authorizeOwner($request, $certificate);

        return view('certificates.print', $renderer->viewData($certificate, false) + ['backUrl' => route('donor.certificates')]);
    }

    public function download(Request $request, Certificate $certificate, CertificateRenderer $renderer)
    {
        $this->authorizeOwner($request, $certificate);

        if (! $renderer->pdfAvailable()) {
            return redirect()->route('donor.certificates.show', $certificate)
                ->with('error', 'PDF download is not set up on this server yet. You can print this page or choose "Save as PDF" in your browser.');
        }

        $certificate->increment('download_count');

        return response($renderer->pdf($certificate), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="certificate-' . $certificate->certificate_number . '.pdf"',
        ]);
    }

    // A donor can open only their own, still valid certificates.
    private function authorizeOwner(Request $request, Certificate $certificate): void
    {
        abort_unless($certificate->donor_id === $request->user()->donor->id, 404);
        abort_unless($certificate->is_valid, 404);
    }
}
