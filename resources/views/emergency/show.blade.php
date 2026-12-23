@extends('layouts.app')

@section('title', $alert->alert_code)

@section('content')
    <x-page-header :title="'Emergency Alert ' . $alert->alert_code" icon="bi-exclamation-triangle-fill">
        <a href="{{ route('emergency-alerts.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
        @if ($alert->is_active)
            <a href="{{ route('emergency-alerts.edit', $alert) }}" class="btn btn-outline-primary"><i class="bi bi-pencil-square me-1"></i> Edit</a>
        @endif
        @can('delete-records')
            <x-delete-button :action="route('emergency-alerts.destroy', $alert)" :name="$alert->alert_code" label />
        @endcan
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="badge badge-blood fs-4 px-3 py-2">{{ $alert->blood_group }}</span>
                        <div>
                            <h2 class="h5 mb-1">{{ $alert->units_required }} {{ $alert->units_required === 1 ? 'unit' : 'units' }} needed at {{ $alert->hospital_name }}</h2>
                            <span class="badge text-bg-{{ $alert->urgency_badge }}">{{ $alert->urgency }}</span>
                            <span class="badge text-bg-{{ $alert->status_badge }}">{{ $alert->status }}</span>
                            @if ($alert->include_compatible)<span class="badge text-bg-light border">Compatible groups included</span>@endif
                        </div>
                    </div>
                    <dl class="row detail-list mb-0">
                        <dt class="col-sm-4">Patient</dt><dd class="col-sm-8">{{ $alert->patient_name ?: '—' }}</dd>
                        <dt class="col-sm-4">Place</dt><dd class="col-sm-8">{{ $alert->location_line }}</dd>
                        <dt class="col-sm-4">Contact</dt><dd class="col-sm-8">{{ $alert->contact_name }}, <a href="tel:{{ $alert->contact_phone }}">{{ $alert->contact_phone }}</a></dd>
                        <dt class="col-sm-4">Needed by</dt><dd class="col-sm-8">{{ $alert->needed_by?->format('d M Y, h:i A') ?? '—' }}</dd>
                        <dt class="col-sm-4">Notes</dt><dd class="col-sm-8">{{ $alert->notes ?: '—' }}</dd>
                        <dt class="col-sm-4">Created</dt><dd class="col-sm-8">{{ $alert->created_at->format('d M Y, h:i A') }} by {{ $alert->creator?->name ?? 'unknown' }}</dd>
                        @if ($alert->bloodRequest)
                            <dt class="col-sm-4">Blood request</dt><dd class="col-sm-8"><a href="{{ route('blood-requests.show', $alert->bloodRequest) }}">{{ $alert->bloodRequest->request_code }}</a></dd>
                        @endif
                        @if ($alert->closing_note)
                            <dt class="col-sm-4">Closing note</dt><dd class="col-sm-8">{{ $alert->closing_note }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-people-fill text-danger me-2"></i>Notified donors</span>
                    <span class="badge text-bg-secondary">{{ $responses->count() }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Donor</th><th>Group</th><th>City</th><th>E-mail</th><th>Answer</th></tr></thead>
                        <tbody>
                        @forelse ($responses as $r)
                            <tr>
                                <td class="fw-semibold"><a href="{{ route('donors.show', $r->donor) }}" class="text-decoration-none">{{ $r->donor->full_name }}</a>
                                    @if ($r->message)<div class="small text-muted fw-normal">“{{ $r->message }}”</div>@endif</td>
                                <td><span class="badge badge-blood">{{ $r->donor->blood_group }}</span></td>
                                <td>{{ $r->donor->city }}</td>
                                <td>@if ($r->email_sent_at)<i class="bi bi-envelope-check text-success" title="Sent {{ $r->email_sent_at->format('d M, h:i A') }}"></i>@else<span class="text-muted small" title="Donor switched e-mails off, or the mail failed">dashboard only</span>@endif</td>
                                <td><span class="badge text-bg-{{ $r->response_badge }}">{{ $r->response_label }}</span>
                                    @if ($r->responded_at)<div class="small text-muted">{{ $r->responded_at->format('d M, h:i A') }}</div>@endif</td>
                            </tr>
                        @empty
                            <x-empty-state :colspan="5" icon="bi-person-x" message="No donor has been notified yet." />
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            @if ($alert->is_active)
                <div class="card shadow-sm mb-3">
                    <div class="card-header">Notify more donors</div>
                    <div class="card-body">
                        <p class="small text-muted mb-2"><strong>{{ $pending->count() }}</strong> eligible matching {{ $pending->count() === 1 ? 'donor has' : 'donors have' }} not been notified yet.</p>
                        @if ($pending->isNotEmpty())
                            <ul class="small mb-3 ps-3">
                                @foreach ($pending->take(5) as $row)
                                    <li>{{ $row['donor']->full_name }} ({{ $row['donor']->blood_group }}, {{ $row['donor']->city }}@if ($row['distance_text']), {{ $row['distance_text'] }}@endif)</li>
                                @endforeach
                                @if ($pending->count() > 5)<li>… and {{ $pending->count() - 5 }} more</li>@endif
                            </ul>
                        @endif
                        <form method="POST" action="{{ route('emergency-alerts.notify', $alert) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-brand w-100" @disabled($pending->isEmpty())><i class="bi bi-bell me-1"></i> Notify new donors</button>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header">Close this alert</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('emergency-alerts.fulfil', $alert) }}" class="mb-3" onsubmit="return confirm('Mark this alert as fulfilled?');">
                            @csrf @method('PATCH')
                            <label for="closing_note" class="form-label small fw-semibold">Note (optional)</label>
                            <input type="text" id="closing_note" name="closing_note" maxlength="255" class="form-control mb-2" placeholder="e.g. 2 units arranged from donors">
                            <button type="submit" class="btn btn-success w-100"><i class="bi bi-check2-circle me-1"></i> Mark as Fulfilled</button>
                        </form>
                        <form method="POST" action="{{ route('emergency-alerts.cancel', $alert) }}" onsubmit="return confirm('Cancel this alert? Donors will no longer see it as active.');">
                            @csrf @method('PATCH')
                            <input type="hidden" name="closing_note" value="">
                            <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle me-1"></i> Cancel alert</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card shadow-sm"><div class="card-body text-center text-muted">
                    <i class="bi bi-{{ $alert->status === 'Fulfilled' ? 'check-circle text-success' : 'x-circle' }} fs-1 d-block mb-2"></i>
                    This alert is <strong>{{ $alert->status }}</strong>@if ($alert->fulfilled_at) on {{ $alert->fulfilled_at->format('d M Y, h:i A') }}@endif.
                </div></div>
            @endif
        </div>
    </div>
@endsection
