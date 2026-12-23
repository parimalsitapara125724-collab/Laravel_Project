@extends('layouts.app')

@section('title', $bloodRequest->request_code)

@section('content')
    <x-page-header :title="'Blood Request ' . $bloodRequest->request_code" icon="bi-heart-pulse-fill">
        <a href="{{ route('blood-requests.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
        @if ($bloodRequest->is_open)
            <a href="{{ route('emergency-alerts.create', ['blood_request' => $bloodRequest->id]) }}" class="btn btn-outline-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Send Emergency Alert</a>
            <a href="{{ route('blood-requests.edit', $bloodRequest) }}" class="btn btn-outline-primary"><i class="bi bi-pencil-square me-1"></i> Edit</a>
        @endif
        @can('delete-records')
            <x-delete-button :action="route('blood-requests.destroy', $bloodRequest)" :name="$bloodRequest->request_code" label />
        @endcan
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="badge badge-blood fs-4 px-3 py-2">{{ $bloodRequest->blood_group }}</span>
                        <div>
                            <h2 class="h5 mb-0">{{ $bloodRequest->units_needed }} {{ $bloodRequest->units_needed === 1 ? 'unit' : 'units' }} needed by {{ $bloodRequest->required_by->format('d M Y') }}</h2>
                            <span class="badge text-bg-{{ $bloodRequest->urgency_badge }}">{{ $bloodRequest->urgency }}</span>
                            <span class="badge text-bg-{{ $bloodRequest->status_badge }}">{{ $bloodRequest->status }}</span>
                            @if ($bloodRequest->is_overdue)<span class="badge text-bg-danger">Overdue</span>@endif
                        </div>
                    </div>
                    <dl class="row detail-list mb-0">
                        <dt class="col-sm-4">Request made by</dt><dd class="col-sm-8">{{ $bloodRequest->requester_type }}</dd>
                        <dt class="col-sm-4">Contact</dt><dd class="col-sm-8">{{ $bloodRequest->requester_name }}</dd>
                        <dt class="col-sm-4">Patient</dt><dd class="col-sm-8">{{ $bloodRequest->patient_name ?: '—' }}</dd>
                        <dt class="col-sm-4">Hospital</dt><dd class="col-sm-8">{{ $bloodRequest->hospital_name ?: '—' }}</dd>
                        <dt class="col-sm-4">City</dt><dd class="col-sm-8">{{ $bloodRequest->city }}</dd>
                        <dt class="col-sm-4">Mobile</dt><dd class="col-sm-8"><a href="tel:{{ $bloodRequest->contact_phone }}">{{ $bloodRequest->contact_phone }}</a></dd>
                        <dt class="col-sm-4">Email</dt><dd class="col-sm-8 text-break">{{ $bloodRequest->contact_email ?: '—' }}</dd>
                        <dt class="col-sm-4">Notes</dt><dd class="col-sm-8">{{ $bloodRequest->notes ?: '—' }}</dd>
                        <dt class="col-sm-4">Received</dt><dd class="col-sm-8">{{ $bloodRequest->created_at->format('d M Y, h:i A') }} ({{ $bloodRequest->source === 'Public' ? 'public web form' : 'entered by staff' }})</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            @if ($bloodRequest->is_open)
                <div class="card shadow-sm mb-3">
                    <div class="card-header"><i class="bi bi-droplet-half text-danger me-2"></i>Stock check</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Cleared {{ $bloodRequest->blood_group }} units on record</span>
                            <strong>{{ $clearedUnits }}</strong>
                        </div>
                        @if ($clearedUnits >= $bloodRequest->units_needed)
                            <div class="alert alert-success small mb-0"><i class="bi bi-check-circle me-1"></i>Recorded stock covers this request.</div>
                        @else
                            <div class="alert alert-warning small mb-0"><i class="bi bi-exclamation-triangle me-1"></i>Recorded stock is lower than the {{ $bloodRequest->units_needed }} unit(s) asked for. Contact donors of this group
                                (<a href="{{ route('reminders.index') }}" class="alert-link">reminders</a>) or another blood bank.</div>
                        @endif
                        <div class="small text-muted mt-2">The portal does not track units already issued. Check real stock before you confirm.</div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header">Close this request</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('blood-requests.fulfil', $bloodRequest) }}" class="mb-3">
                            @csrf @method('PATCH')
                            <label for="fulfilment_note" class="form-label small fw-semibold">Note (optional)</label>
                            <input type="text" id="fulfilment_note" name="fulfilment_note" maxlength="255" class="form-control mb-2"
                                   placeholder="e.g. 2 units sent from city blood bank">
                            <button type="submit" class="btn btn-success w-100"><i class="bi bi-check2-circle me-1"></i> Mark as Fulfilled</button>
                        </form>
                        <form method="POST" action="{{ route('blood-requests.cancel', $bloodRequest) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle me-1"></i> Cancel request</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card shadow-sm">
                    <div class="card-header">Outcome</div>
                    <div class="card-body">
                        <p class="mb-1"><span class="badge text-bg-{{ $bloodRequest->status_badge }}">{{ $bloodRequest->status }}</span></p>
                        @if ($bloodRequest->fulfilled_at)
                            <p class="mb-1">On {{ $bloodRequest->fulfilled_at->format('d M Y, h:i A') }}@if ($bloodRequest->fulfilledBy) by <strong>{{ $bloodRequest->fulfilledBy->name }}</strong>@endif</p>
                        @endif
                        @if ($bloodRequest->fulfilment_note)<p class="mb-0 text-muted">{{ $bloodRequest->fulfilment_note }}</p>@endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
