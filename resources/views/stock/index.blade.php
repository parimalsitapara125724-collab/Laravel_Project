@extends('layouts.app')

@section('title', 'Blood Stock')

@section('content')
    <x-page-header title="Blood Stock" icon="bi-droplet-half">
        <a href="{{ route('donations.create') }}" class="btn btn-brand"><i class="bi bi-clipboard-plus me-1"></i> Add Donation</a>
    </x-page-header>

    @if (count($atRisk) > 0)
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Low or empty stock:</strong> {{ implode(', ', $atRisk) }}.
            Consider organising a camp or contacting donors of these groups
            (<a href="{{ route('reminders.index') }}" class="alert-link">donor reminders</a>).
        </div>
    @else
        <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>All blood groups are above the low-stock level.</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-droplet-fill"></i></div>
                <div><div class="stat-value">{{ $totalCleared }}</div><div class="text-muted small">Units cleared by screening</div></div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card dark shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div><div class="stat-value">{{ $totalPending }}</div><div class="text-muted small">Units awaiting screening</div></div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card slate shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-exclamation-diamond"></i></div>
                <div><div class="stat-value">{{ count($atRisk) }}</div><div class="text-muted small">Groups low or out of stock</div></div>
            </div></div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">Stock by Blood Group</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Blood Group</th><th style="min-width:200px">Cleared units</th>
                        <th>Pending screening</th><th>Deferred</th><th>Registered donors</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge badge-blood">{{ $row['group'] }}</span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <strong style="min-width:2rem">{{ $row['cleared'] }}</strong>
                                <div class="progress flex-fill" style="height: 8px;">
                                    <div class="progress-bar {{ $row['level'] === 'ok' ? 'bg-success' : ($row['level'] === 'low' ? 'bg-warning' : 'bg-danger') }}"
                                         style="width: {{ round($row['cleared'] / $maxUnits * 100) }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $row['pending'] }}</td>
                        <td>{{ $row['deferred'] }}</td>
                        <td>{{ $row['donors'] }}</td>
                        <td>
                            @if ($row['level'] === 'out')
                                <span class="badge text-bg-danger">Out of stock</span>
                            @elseif ($row['level'] === 'low')
                                <span class="badge text-bg-warning">Low stock</span>
                            @else
                                <span class="badge text-bg-success">Available</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer small text-muted">
            <i class="bi bi-info-circle me-1"></i>
            Stock = units whose donation was <strong>cleared by medical screening</strong>. "Low" means fewer than {{ $lowLimit }} units.
            Units pending screening are not counted as stock. This page does not track expiry dates or units issued to patients.
        </div>
    </div>
@endsection
