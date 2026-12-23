@extends('layouts.app')

@section('title', 'Donor Card ' . $donor->donor_code)

@section('content')
    <x-page-header title="Donor Card" icon="bi-person-vcard-fill">
        <a href="{{ route('donors.show', $donor) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
        <button type="button" class="btn btn-brand" onclick="window.print()"><i class="bi bi-printer me-1"></i> Print card</button>
    </x-page-header>

    <div class="alert alert-info small no-print">
        <i class="bi bi-info-circle-fill me-1"></i>
        Print on card paper and cut along the border. The card shows no phone number or address.
        The QR code holds only the donor ID and blood group, and scanning it does not prove medical fitness.
    </div>

    <div class="print-area d-flex justify-content-center py-3">
        <div class="donor-card">
            <div class="donor-card-head">
                <i class="bi bi-droplet-fill"></i>
                <span>Blood Donor Card<small>Blood Donation Camp Portal</small></span>
            </div>
            <div class="donor-card-body">
                <div class="donor-card-info">
                    <div class="donor-card-name">{{ $donor->full_name }}</div>
                    <div class="donor-card-line"><span>Donor ID</span><strong>{{ $donor->donor_code }}</strong></div>
                    <div class="donor-card-line"><span>City</span><strong>{{ $donor->city }}</strong></div>
                    <div class="donor-card-line"><span>Registered</span><strong>{{ $donor->created_at->format('M Y') }}</strong></div>
                    <div class="donor-card-group">{{ $donor->blood_group }}</div>
                </div>
                <div class="donor-card-qr">
                    <canvas id="donorQr" width="120" height="120" aria-label="QR code with donor ID and blood group"></canvas>
                    <small>{{ $donor->donor_code }}</small>
                </div>
            </div>
            <div class="donor-card-foot">Not a medical clearance. Medical staff decide on the day of donation.</div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- QR code is drawn in the browser by a small library stored in public/js (no PHP package, no internet needed). --}}
    <script src="{{ asset('js/qrcode.min.js') }}"></script>
    <script>
        (function () {
            var canvas = document.getElementById('donorQr');
            if (!canvas || !window.QRCode) return;
            QRCode.toCanvas(canvas, @json('BDCP|' . $donor->donor_code . '|' . $donor->blood_group), {
                width: 120, margin: 1, color: { dark: '#000000', light: '#ffffff' }
            }, function () {});
        })();
    </script>
@endpush
