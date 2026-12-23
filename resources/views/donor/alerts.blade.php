@extends('layouts.donor')

@section('title', 'Emergency Requests')

@section('content')
    <x-page-header title="Emergency Blood Requests" icon="bi-exclamation-triangle-fill" />

    @if ($status !== 'eligible')
        <div class="alert alert-warning small">
            <i class="bi bi-info-circle-fill me-1"></i>
            @if ($status === 'waiting') The usual rest period after your last donation ends on <strong>{{ $nextDate?->format('d M Y') }}</strong>. Until then you can only decline requests.
            @elseif ($status === 'deferred') Your latest screening was a deferral, so you cannot accept a request now. Please speak to the medical staff.
            @else Your registration is not approved yet.
            @endif
        </div>
    @endif

    <h2 class="h5 page-title mb-3"><span class="pulse-dot me-2"></span>Open requests <span class="badge text-bg-danger ms-1">{{ $active->count() }}</span></h2>
    <div class="row g-3 mb-4">
        @forelse ($active as $r)
            @php($alert = $r->alert)
            <div class="col-lg-6">
                <div class="card alert-card {{ $alert->urgency === 'Critical' ? 'critical' : '' }} shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge badge-blood fs-5 px-3">{{ $alert->blood_group }}</span>
                                <div>
                                    <div class="fw-semibold">{{ $alert->units_required }} {{ $alert->units_required === 1 ? 'unit' : 'units' }} needed</div>
                                    <div class="small text-muted">{{ $alert->alert_code }}</div>
                                </div>
                            </div>
                            <span class="badge text-bg-{{ $alert->urgency_badge }}">{{ $alert->urgency }}</span>
                        </div>
                        <div class="small mb-3">
                            <div><i class="bi bi-hospital me-1"></i><strong>{{ $alert->hospital_name }}</strong></div>
                            <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ collect([$alert->area, $alert->city, $alert->pin_code])->filter()->implode(', ') }}</div>
                            @if ($alert->needed_by)<div class="text-muted"><i class="bi bi-clock me-1"></i>Needed by {{ $alert->needed_by->format('d M Y, h:i A') }}</div>@endif
                            @if ($alert->notes)<div class="text-muted mt-1">{{ $alert->notes }}</div>@endif
                        </div>

                        @if ($r->response === 'accepted')
                            <div class="alert alert-success small py-2 mb-2">
                                <i class="bi bi-check-circle-fill me-1"></i><strong>You said you can donate.</strong>
                                Please call <strong>{{ $alert->contact_name }}</strong> on
                                <a href="tel:{{ $alert->contact_phone }}" class="fw-semibold">{{ $alert->contact_phone }}</a> and carry a photo ID.
                            </div>
                        @elseif ($r->response === 'declined')
                            <div class="alert alert-secondary small py-2 mb-2"><i class="bi bi-x-circle me-1"></i>You said you cannot donate.</div>
                        @endif

                        <form method="POST" action="{{ route('donor.alerts.respond', $r) }}" class="border rounded p-3">
                            @csrf
                            <label class="form-label small fw-semibold mb-1" for="msg-{{ $r->id }}">Message to the team (optional)</label>
                            <input type="text" id="msg-{{ $r->id }}" name="message" maxlength="255" class="form-control form-control-sm mb-2" placeholder="e.g. I can reach in 30 minutes"
                                   value="{{ old('message', $r->message) }}">
                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" name="response" value="accepted" class="btn btn-sm btn-brand"
                                        onclick="return confirm('Confirm that you can donate for this request?');"><i class="bi bi-hand-thumbs-up me-1"></i>I can donate</button>
                                <button type="submit" name="response" value="declined" class="btn btn-sm btn-outline-secondary"><i class="bi bi-hand-thumbs-down me-1"></i>I cannot</button>
                            </div>
                            <div class="form-text">Medical staff will still check you before any donation.</div>
                        </form>
                    </div>
                    <div class="card-footer small text-muted">Sent {{ $r->notified_at?->diffForHumans() }}@if ($r->responded_at) &middot; answered {{ $r->responded_at->format('d M, h:i A') }}@endif</div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="card shadow-sm"><div class="card-body text-center text-muted py-5">
                <i class="bi bi-emoji-smile fs-1 d-block mb-2"></i>There is no open emergency request for you right now.
                <div class="small">You are only contacted when your blood group and location match a real need.</div>
            </div></div></div>
        @endforelse
    </div>

    @if ($closed->isNotEmpty())
        <h2 class="h5 page-title mb-3"><i class="bi bi-archive me-2"></i>Closed requests</h2>
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Request</th><th>Group</th><th>Hospital</th><th>Status</th><th>Your answer</th></tr></thead>
                    <tbody>
                    @foreach ($closed as $r)
                        <tr>
                            <td>{{ $r->alert->alert_code }}<div class="small text-muted">{{ $r->notified_at?->format('d M Y') }}</div></td>
                            <td><span class="badge badge-blood">{{ $r->alert->blood_group }}</span></td>
                            <td>{{ $r->alert->hospital_name }}, {{ $r->alert->city }}</td>
                            <td><span class="badge text-bg-{{ $r->alert->status_badge }}">{{ $r->alert->status }}</span></td>
                            <td><span class="badge text-bg-{{ $r->response_badge }}">{{ $r->response_label }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
