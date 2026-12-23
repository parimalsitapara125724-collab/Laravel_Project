@extends('layouts.public')

@section('title', 'Verify Certificate')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="page-head mb-3 text-center">
                <h1 class="page-title h3 mb-1"><i class="bi bi-patch-check-fill me-2"></i>Verify a donation certificate</h1>
                <p class="text-muted mb-0">Enter the certificate number printed on the certificate, or scan its QR code.</p>
            </div>

            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <form method="POST" action="{{ route('certificates.verify.lookup') }}" class="row g-2" novalidate>
                        @csrf
                        <div class="col-sm-9">
                            <label for="number" class="visually-hidden">Certificate number</label>
                            <input type="text" id="number" name="number" value="{{ old('number', $number) }}" maxlength="60"
                                   class="form-control @error('number') is-invalid @enderror" placeholder="e.g. BDC-2026-000012-K7QX" autocomplete="off" required>
                            @error('number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-3 d-grid"><button type="submit" class="btn btn-brand"><i class="bi bi-search me-1"></i>Verify</button></div>
                    </form>
                </div>
            </div>

            @if ($checked)
                @if (! $certificate)
                    <div class="alert alert-danger d-flex gap-3 align-items-start">
                        <i class="bi bi-x-octagon-fill fs-3"></i>
                        <div><strong>Not found.</strong> No certificate with the number <code>{{ $number }}</code> exists. Check the number and try again.</div>
                    </div>
                @else
                    <div class="card shadow-sm border-{{ $certificate->is_valid ? 'success' : 'danger' }}" style="border:2px solid !important;">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <i class="bi {{ $certificate->is_valid ? 'bi-check-circle-fill text-success' : 'bi-x-octagon-fill text-danger' }}" style="font-size:2.6rem"></i>
                                <div>
                                    <h2 class="h5 mb-0">{{ $certificate->is_valid ? 'This certificate is genuine and valid' : 'This certificate has been revoked' }}</h2>
                                    <code>{{ $certificate->certificate_number }}</code>
                                </div>
                            </div>
                            <dl class="row detail-list mb-0">
                                <dt class="col-sm-5">Awarded to</dt><dd class="col-sm-7">{{ $maskedName }}</dd>
                                <dt class="col-sm-5">Donation month</dt><dd class="col-sm-7">{{ $certificate->donation_date->format('F Y') }}</dd>
                                <dt class="col-sm-5">Camp</dt><dd class="col-sm-7">{{ $certificate->camp_name }}</dd>
                                <dt class="col-sm-5">Issued on</dt><dd class="col-sm-7">{{ $certificate->issued_at->format('d M Y') }}</dd>
                                <dt class="col-sm-5">Status</dt><dd class="col-sm-7"><span class="badge text-bg-{{ $certificate->status_badge }}">{{ ucfirst($certificate->status) }}</span></dd>
                            </dl>
                            <div class="small text-muted mt-3"><i class="bi bi-shield-lock me-1"></i>To protect the donor's privacy the full name, blood group and contact details are never shown here.</div>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
