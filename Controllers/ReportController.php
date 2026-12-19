<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index', ['pdfAvailable' => $this->pdfAvailable()]);
    }

    public function donors(Request $request, string $format)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'blood_group' => ['nullable', Rule::in(Donor::BLOOD_GROUPS)],
            'approval' => ['nullable', Rule::in(Donor::APPROVALS)],
        ]);

        $donors = Donor::query()
            ->search($request->input('search'))
            ->when($request->filled('blood_group'), fn ($q) => $q->where('blood_group', $request->input('blood_group')))
            ->when($request->filled('approval'), fn ($q) => $q->where('approval_status', $request->input('approval')))
            ->orderBy('full_name')
            ->get();

        $filters = collect([
            $request->filled('search') ? 'Search: ' . $request->input('search') : null,
            $request->filled('blood_group') ? 'Blood group: ' . $request->input('blood_group') : null,
            $request->filled('approval') ? 'Status: ' . $request->input('approval') : null,
        ])->filter()->implode(' | ');

        ActivityLog::record('exported', null, 'Donor report (' . $format . '), ' . $donors->count() . ' rows' . ($filters ? ' | ' . $filters : ''));

        if ($format === 'csv') {
            return $this->csv('donors-' . now()->format('Y-m-d') . '.csv',
                ['Donor ID', 'Full Name', 'Email', 'Mobile', 'Gender', 'Date of Birth', 'Blood Group', 'City', 'Address', 'Last Donation', 'Status', 'Registered'],
                $donors->map(fn (Donor $d) => [
                    $d->donor_code, $d->full_name, $d->email, $d->phone, $d->gender,
                    $d->date_of_birth->format('Y-m-d'), $d->blood_group, $d->city, $d->address,
                    $d->last_donation_date?->format('Y-m-d'), $d->approval_status, $d->created_at->format('Y-m-d'),
                ]));
        }

        return $this->render($format, 'reports.donors', compact('donors', 'filters'), 'donors-' . now()->format('Y-m-d') . '.pdf');
    }

    public function donations(Request $request, string $format)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'screening_status' => ['nullable', Rule::in(array_keys(Donation::SCREENING_STATUSES))],
        ]);

        $donations = Donation::query()
            ->with(['donor', 'camp'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $like = '%' . addcslashes(trim($request->input('search')), '%_') . '%';
                $q->whereHas('donor', fn ($d) => $d->where('full_name', 'like', $like));
            })
            ->when($request->filled('from'), fn ($q) => $q->whereDate('donation_date', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('donation_date', '<=', $request->input('to')))
            ->when($request->filled('screening_status'), fn ($q) => $q->where('screening_status', $request->input('screening_status')))
            ->orderBy('donation_date')
            ->orderBy('id')
            ->get();

        $filters = collect([
            $request->filled('search') ? 'Donor: ' . $request->input('search') : null,
            $request->filled('from') ? 'From: ' . $request->input('from') : null,
            $request->filled('to') ? 'To: ' . $request->input('to') : null,
            $request->filled('screening_status') ? 'Screening: ' . Donation::SCREENING_STATUSES[$request->input('screening_status')] : null,
        ])->filter()->implode(' | ');

        ActivityLog::record('exported', null, 'Donation report (' . $format . '), ' . $donations->count() . ' rows' . ($filters ? ' | ' . $filters : ''));

        if ($format === 'csv') {
            return $this->csv('donations-' . now()->format('Y-m-d') . '.csv',
                ['Donation ID', 'Donor ID', 'Donor', 'Camp', 'Date', 'Blood Group', 'Units', 'Screening Status', 'Remarks'],
                $donations->map(fn (Donation $d) => [
                    $d->donation_code, $d->donor->donor_code, $d->donor->full_name, $d->camp->camp_name,
                    $d->donation_date->format('Y-m-d'), $d->blood_group, $d->units_collected, $d->screening_label, $d->remarks,
                ]));
        }

        return $this->render($format, 'reports.donations', compact('donations', 'filters'), 'donations-' . now()->format('Y-m-d') . '.pdf');
    }

    /* ---------- helpers ---------- */

    private function pdfAvailable(): bool
    {
        return class_exists(\Barryvdh\DomPDF\Facade\Pdf::class);
    }

    // 'print' = a clean HTML page the browser can print or "Save as PDF" (needs no extra package).
    // 'pdf'   = a real PDF download (needs: composer require barryvdh/laravel-dompdf).
    private function render(string $format, string $view, array $data, string $pdfName)
    {
        if ($format === 'pdf') {
            if (! $this->pdfAvailable()) {
                return back()->with('error', 'PDF download needs one extra package. Run: composer require barryvdh/laravel-dompdf  - or use the Print view and choose "Save as PDF".');
            }

            return \Barryvdh\DomPDF\Facade\Pdf::loadView($view, $data + ['mode' => 'pdf'])
                ->setPaper('a4', 'landscape')
                ->download($pdfName);
        }

        return view($view, $data + ['mode' => 'print']);
    }

    private function csv(string $filename, array $headings, $rows)
    {
        return response()->streamDownload(function () use ($headings, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows names correctly
            fputcsv($out, $headings);
            foreach ($rows as $row) {
                fputcsv($out, array_map([$this, 'safeCell'], $row));
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // CSV injection guard: a cell starting with = + - @ would be run as a formula by Excel.
    private function safeCell($value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }
}
