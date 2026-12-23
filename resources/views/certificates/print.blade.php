<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate {{ $certificate->certificate_number }}</title>
    @include('partials.theme-init')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        @include('certificates._style')
        @page { size: A4 landscape; margin: 6mm; }
        @media print { body { margin: 0; } .cert { margin: 0 auto; } }
    </style>
</head>
<body>
@php($downloadUrl = auth()->user()->is_admin ? route('certificates.download', $certificate) : route('donor.certificates.download', $certificate))
<div class="container-fluid py-3 no-print">
    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
        <h1 class="h4 page-title mb-0"><i class="bi bi-patch-check-fill me-2"></i>Certificate {{ $certificate->certificate_number }}</h1>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ $backUrl }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
            <button type="button" class="btn btn-outline-brand" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
            @if ($certificate->is_valid)
                <a href="{{ $downloadUrl }}" class="btn btn-brand"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</a>
            @endif
        </div>
    </div>
    @include('partials.alerts')
</div>
<div class="container-fluid pb-4"><div class="cert-stage">
    @include('certificates.document')
</div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
