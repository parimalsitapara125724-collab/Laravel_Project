@extends('layouts.donor')

@section('title', 'My Certificates')

@section('content')
    <x-page-header title="My Certificates" icon="bi-patch-check-fill" />

    <div class="alert alert-info small">
        <i class="bi bi-info-circle-fill me-1"></i>A certificate is created automatically after the medical staff verify a donation. Each one has a unique number and a QR code,
        so anyone can check it is genuine on the public verification page.
        @unless ($pdfAvailable) PDF download is not enabled on this server; use <strong>Print</strong> and choose "Save as PDF".@endunless
    </div>

    <div class="row g-3">
        @forelse ($certificates as $c)
            <div class="col-md-6 col-xl-4">
                <div class="card shadow-sm h-100 {{ $c->is_valid ? '' : 'opacity-75' }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="award-badge sm tier-red"><i class="bi bi-patch-check-fill"></i></span>
                                <div><div class="fw-semibold">{{ $c->certificate_number }}</div>
                                    <div class="small text-muted">Issued {{ $c->issued_at->format('d M Y') }}</div></div>
                            </div>
                            <span class="badge text-bg-{{ $c->status_badge }}">{{ ucfirst($c->status) }}</span>
                        </div>
                        <dl class="row small mb-3">
                            <dt class="col-5 text-muted">Donation date</dt><dd class="col-7 mb-1">{{ $c->donation_date->format('d M Y') }}</dd>
                            <dt class="col-5 text-muted">Blood group</dt><dd class="col-7 mb-1">{{ $c->blood_group }}</dd>
                            <dt class="col-5 text-muted">Camp</dt><dd class="col-7 mb-0">{{ $c->camp_name }}</dd>
                        </dl>
                        @if ($c->is_valid)
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('donor.certificates.show', $c) }}" class="btn btn-sm btn-outline-brand"><i class="bi bi-eye me-1"></i>View / print</a>
                                @if ($pdfAvailable)<a href="{{ route('donor.certificates.download', $c) }}" class="btn btn-sm btn-brand"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</a>@endif
                                <a href="{{ $c->verify_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-qr-code me-1"></i>Verify</a>
                            </div>
                        @else
                            <div class="small text-danger"><i class="bi bi-slash-circle me-1"></i>This certificate was withdrawn{{ $c->revoke_note ? ': ' . $c->revoke_note : '.' }}</div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="card shadow-sm"><div class="card-body text-center text-muted py-5">
                <i class="bi bi-patch-check fs-1 d-block mb-2"></i>You have no certificate yet.
                <div class="small">It appears here as soon as the medical staff verify your first donation.</div>
            </div></div></div>
        @endforelse
    </div>
@endsection
