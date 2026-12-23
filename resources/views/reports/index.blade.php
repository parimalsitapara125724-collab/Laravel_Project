@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <x-page-header title="Reports and Export" icon="bi-file-earmark-bar-graph-fill" />

    @unless ($pdfAvailable)
        <div class="alert alert-info">
            <i class="bi bi-info-circle-fill me-1"></i>
            <strong>CSV</strong> (opens in Excel) and <strong>Print</strong> (print or "Save as PDF" from the browser) work right now.
            For a direct <strong>PDF download</strong> button, run once: <code>composer require barryvdh/laravel-dompdf</code>
        </div>
    @endunless

    <div class="row g-4">
        {{-- Donor report --}}
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header"><i class="bi bi-people-fill text-danger me-2"></i>Donor Report</div>
                <div class="card-body">
                    <form method="GET" class="row g-2">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold mb-1" for="d_blood">Blood group</label>
                            <select id="d_blood" name="blood_group" class="form-select">
                                <option value="">All groups</option>
                                @foreach (\App\Models\Donor::BLOOD_GROUPS as $group)
                                    <option value="{{ $group }}">{{ $group }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold mb-1" for="d_status">Status</label>
                            <select id="d_status" name="approval" class="form-select">
                                <option value="">All</option>
                                @foreach (\App\Models\Donor::APPROVALS as $status)
                                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold mb-1" for="d_search">Search (name or phone)</label>
                            <input id="d_search" type="text" name="search" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                            <button type="submit" formaction="{{ route('reports.donors', 'csv') }}" class="btn btn-brand"><i class="bi bi-filetype-csv me-1"></i> CSV</button>
                            <button type="submit" formaction="{{ route('reports.donors', 'pdf') }}" class="btn btn-outline-brand"><i class="bi bi-filetype-pdf me-1"></i> PDF</button>
                            <button type="submit" formaction="{{ route('reports.donors', 'print') }}" formtarget="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i> Print view</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Donation report --}}
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header"><i class="bi bi-clipboard2-pulse-fill text-danger me-2"></i>Donation Records Report</div>
                <div class="card-body">
                    <form method="GET" class="row g-2">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold mb-1" for="r_from">From date</label>
                            <input id="r_from" type="date" name="from" class="form-control">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold mb-1" for="r_to">To date</label>
                            <input id="r_to" type="date" name="to" class="form-control">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold mb-1" for="r_status">Screening</label>
                            <select id="r_status" name="screening_status" class="form-select">
                                <option value="">All</option>
                                @foreach (\App\Models\Donation::SCREENING_STATUSES as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold mb-1" for="r_search">Donor name</label>
                            <input id="r_search" type="text" name="search" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                            <button type="submit" formaction="{{ route('reports.donations', 'csv') }}" class="btn btn-brand"><i class="bi bi-filetype-csv me-1"></i> CSV</button>
                            <button type="submit" formaction="{{ route('reports.donations', 'pdf') }}" class="btn btn-outline-brand"><i class="bi bi-filetype-pdf me-1"></i> PDF</button>
                            <button type="submit" formaction="{{ route('reports.donations', 'print') }}" formtarget="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i> Print view</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <p class="small text-muted mt-3"><i class="bi bi-shield-lock me-1"></i>Reports contain personal donor data. Download and share only with authorised staff.</p>
@endsection
