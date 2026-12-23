@extends('layouts.app')

@section('title', 'Camp Locations')

@section('content')
    <x-page-header title="Blood Camp Locations" icon="bi-geo-alt-fill">
        <form method="POST" action="{{ route('camp-locations.fill') }}" onsubmit="return confirm('Use the city centre as the position of every camp that has no coordinates?');">
            @csrf
            <button type="submit" class="btn btn-outline-brand"><i class="bi bi-magic me-1"></i> Fill missing from city</button>
        </form>
        <a href="{{ route('camps.create') }}" class="btn btn-brand"><i class="bi bi-calendar-plus me-1"></i> Add Camp</a>
    </x-page-header>

    <div class="row g-3 mb-3">
        <div class="col-sm-4"><div class="card stat-card shadow-sm"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-calendar2-heart-fill"></i></div><div><div class="stat-value">{{ $stats['total'] }}</div><div class="text-muted small">Camps</div></div></div></div></div>
        <div class="col-sm-4"><div class="card stat-card dark shadow-sm"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-pin-map-fill"></i></div><div><div class="stat-value">{{ $stats['exact'] }}</div><div class="text-muted small">With exact coordinates</div></div></div></div></div>
        <div class="col-sm-4"><div class="card stat-card slate shadow-sm"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-geo"></i></div><div><div class="stat-value">{{ $stats['missing'] }}</div><div class="text-muted small">Without exact coordinates</div></div></div></div></div>
    </div>

    @include('partials.camp-map', ['pins' => $pins, 'user' => null, 'small' => true])
    <div class="small text-muted mt-2 mb-3">Red = upcoming, grey = completed. Camps without their own coordinates are placed at the centre of their city; open "Edit" to set the exact spot.</div>

    <div class="card shadow-sm mb-3"><div class="card-body">
        <form method="GET" action="{{ route('camp-locations.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label small fw-semibold mb-1">Search</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Camp name or address"></div>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label small fw-semibold mb-1">Status</label>
                <select id="status" name="status" class="form-select" data-auto-submit>
                    <option value="">All</option>
                    @foreach (\App\Models\Camp::STATUSES as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="map" class="form-label small fw-semibold mb-1">Map data</label>
                <select id="map" name="map" class="form-select" data-auto-submit>
                    <option value="all" @selected(request('map') !== 'missing')>All camps</option>
                    <option value="missing" @selected(request('map') === 'missing')>Missing exact coordinates</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel"></i></button>
                <a href="{{ route('camp-locations.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div></div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Camp</th><th>Date</th><th>Address</th><th>City / area / PIN</th><th>Coordinates</th><th>Slots</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse ($camps as $camp)
                    <tr>
                        <td class="fw-semibold">{{ $camp->camp_name }}<div class="small text-muted fw-normal">{{ $camp->camp_code }}</div></td>
                        <td>{{ $camp->camp_date->format('d M Y') }}</td>
                        <td>{{ $camp->location }}</td>
                        <td>{{ collect([$camp->city, $camp->area, $camp->pin_code])->filter()->implode(' / ') ?: '—' }}</td>
                        <td>@if ($camp->latitude !== null && $camp->longitude !== null)<span class="badge text-bg-success">Exact</span> <span class="small text-muted">{{ round($camp->latitude, 4) }}, {{ round($camp->longitude, 4) }}</span>
                            @elseif ($camp->position())<span class="badge text-bg-warning">City centre</span>@else<span class="badge text-bg-secondary">Not on map</span>@endif</td>
                        <td>{{ $camp->taken_count }} / {{ $camp->capacity }}</td>
                        <td><span class="badge text-bg-{{ $camp->status_badge }}">{{ $camp->status }}</span></td>
                        <td class="text-end actions">
                            <a href="{{ route('camp-locations.edit', $camp) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="8" icon="bi-calendar-x" message="No camps found." />
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($camps->hasPages())<div class="card-footer">{{ $camps->links() }}</div>@endif
    </div>
@endsection
