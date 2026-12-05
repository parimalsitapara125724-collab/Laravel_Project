<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificateRenderer;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** Certificate Management for portal staff (donors use App\Http\Controllers\Donor\CertificateController). */
class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['valid', 'revoked'])],
        ]);

        $certificates = Certificate::query()
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest('issued_at')->latest('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Certificate::count(),
            'valid' => Certificate::where('status', 'valid')->count(),
            'revoked' => Certificate::where('status', 'revoked')->count(),
            'downloads' => (int) Certificate::sum('download_count'),
        ];

        $missing = \App\Models\Donation::where('screening_status', 'cleared')->whereDoesntHave('certificate')->count();

        return view('certificates.index', compact('certificates', 'stats', 'missing'));
    }

    public function show(Certificate $certificate, CertificateRenderer $renderer)
    {
        return view('certificates.print', $renderer->viewData($certificate, false) + ['backUrl' => route('certificates.index')]);
    }

    public function download(Certificate $certificate, CertificateRenderer $renderer)
    {
        if (! $certificate->is_valid) {
            return back()->with('error', 'A revoked certificate cannot be downloaded.');
        }

        if (! $renderer->pdfAvailable()) {
            return redirect()->route('certificates.show', $certificate)
                ->with('error', 'The PDF package is not installed (run: composer require barryvdh/laravel-dompdf). You can print this page or use "Save as PDF" in the browser.');
        }

        $certificate->increment('download_count');

        return response($renderer->pdf($certificate), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="certificate-' . $certificate->certificate_number . '.pdf"',
        ]);
    }

    public function revoke(Request $request, Certificate $certificate, CertificateService $service)
    {
        Gate::authorize('revoke-certificates');

        $data = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:255']]);

        if (! $certificate->is_valid) {
            return back()->with('error', 'This certificate is already revoked.');
        }

        $service->revoke($certificate, $data['reason']);

        return back()->with('success', 'Certificate ' . $certificate->certificate_number . ' revoked. The verification page now shows it as revoked.');
    }

    // Restore a revoked certificate, but only if its donation is still cleared.
    public function restore(Certificate $certificate)
    {
        Gate::authorize('revoke-certificates');

        if ($certificate->is_valid) {
            return back()->with('error', 'This certificate is already valid.');
        }
        if (! $certificate->donation || $certificate->donation->screening_status !== 'cleared') {
            return back()->with('error', 'The donation is not cleared by medical screening, so the certificate cannot be restored.');
        }

        $certificate->forceFill(['status' => 'valid', 'revoked_at' => null, 'revoked_reason' => null])->save();

        return back()->with('success', 'Certificate restored.');
    }

    // Create certificates for cleared donations that do not have one (e.g. donations saved before this feature existed).
    public function generateMissing(CertificateService $service)
    {
        $created = $service->issueMissing();

        return back()->with($created > 0 ? 'success' : 'error', $created > 0
            ? "{$created} certificate(s) generated."
            : 'Nothing to generate: every cleared donation already has a certificate.');
    }
}
