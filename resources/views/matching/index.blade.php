@extends('layouts.app')

@section('title', 'Smart Donor Matching')

@section('content')
    <x-page-header title="Smart Donor Matching" icon="bi-bullseye">
        <a href="{{ route('emergency-alerts.create') }}" class="btn btn-brand"><i class="bi bi-exclamation-triangle-fill me-1"></i> New Emergency Alert</a>
    </x-page-header>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('matching.index') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label for="blood_group" class="form-label small fw-semibold mb-1">Blood group needed <span class="text-danger">*</span></label>
                    <select id="blood_group" name="blood_group" class="form-select" required>
                        <option value="">-- Select --</option>
                        @foreach (\App\Models\Donor::BLOOD_GROUPS as $group)
                            <option value="{{ $group }}" @selected(($filters['blood_group'] ?? '') === $group)>{{ $group }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="city" class="form-label small fw-semibold mb-1">City</label>
                    <input type="text" id="city" name="city" list="cityList" value="{{ $filters['city'] ?? '' }}" maxlength="80" class="form-control" placeholder="e.g. Rajkot">
                    <datalist id="cityList">@foreach ($cities as $c)<option value="{{ $c }}">@endforeach</datalist>
                </div>
                <div class="col-md-2">
                    <label for="area" class="form-label small fw-semibold mb-1">Area</label>
                    <input type="text" id="area" name="area" value="{{ $filters['area'] ?? '' }}" maxlength="100" class="form-control" placeholder="e.g. Kalawad Road">
                </div>
                <div class="col-md-2">
                    <label for="pin_code" class="form-label small fw-semibold mb-1">PIN code</label>
                    <input type="text" id="pin_code" name="pin_code" value="{{ $filters['pin_code'] ?? '' }}" maxlength="6" inputmode="numeric" class="form-control" placeholder="360001">
                </div>
                <div class="col-md-2">
                    <label for="radius_km" class="form-label small fw-semibold mb-1">Also within (km)</label>
                    <input type="number" id="radius_km" name="radius_km" min="1" max="500" value="{{ $filters['radius_km'] ?? '' }}" class="form-control" placeholder="e.g. 25">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-search me-1"></i> Match</button>
                    <a href="{{ route('matching.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                </div>
                <div class="col-12 d-flex flex-wrap gap-4 pt-1">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="include_compatible" value="1" id="include_compatible" @checked(request()->boolean('include_compatible'))>
                        <label class="form-check-label small" for="include_compatible">Also include compatible blood groups (exact group is listed first)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="include_waiting" value="1" id="include_waiting" @checked(request()->boolean('include_waiting'))>
                        <label class="form-check-label small" for="include_waiting">Also show donors still inside the usual donation gap (listed last)</label>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if (! $searched)
        <div class="card shadow-sm"><div class="card-body text-center text-muted py-5">
            <i class="bi bi-bullseye fs-1 d-block mb-2"></i>
            Choose the blood group a patient needs and, if you know it, the city, area or PIN code.<br>
            Only <strong>approved</strong> donors who are <strong>not medically deferred</strong> are listed, nearest first when a location is known.
        </div></div>
    @else
        @php($rows = $result['rows'])
        <div class="card shadow-sm">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>Matching donors for <span class="badge badge-blood">{{ $filters['blood_group'] }}</span>
                    @if (count($result['groups']) > 1)<span class="text-muted small fw-normal">(groups searched: {{ implode(', ', $result['groups']) }})</span>@endif
                </span>
                <span class="badge text-bg-secondary">{{ $rows->count() }} found of {{ $result['total_checked'] }} approved donors checked</span>
            </div>

            @if ($result['excluded']['deferred'] || $result['excluded']['waiting'] || $result['excluded']['far'])
                <div class="card-body border-bottom py-2 small text-muted">
                    <i class="bi bi-funnel me-1"></i>Left out:
                    {{ $result['excluded']['deferred'] }} medically deferred,
                    {{ $result['excluded']['waiting'] }} inside the usual donation gap,
                    {{ $result['excluded']['far'] }} outside the chosen place.
                    Donors who are not approved are never searched.
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>#</th><th>Donor</th><th>Group</th><th>City / area</th><th>Match</th><th>Distance</th><th>Contact</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                    @forelse ($rows as $row)
                        @php($d = $row['donor'])
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $d->full_name }}<div class="small text-muted fw-normal">{{ $d->donor_code }}</div></td>
                            <td><span class="badge badge-blood">{{ $d->blood_group }}</span>@unless ($row['exact_group'])<div class="small text-muted">compatible</div>@endunless</td>
                            <td>{{ $d->city }}@if ($d->area)<div class="small text-muted">{{ $d->area }}@if ($d->pin_code), {{ $d->pin_code }}@endif</div>@elseif ($d->pin_code)<div class="small text-muted">{{ $d->pin_code }}</div>@endif</td>
                            <td>
                                <span class="badge text-bg-{{ $row['level'] >= 2 ? 'success' : ($row['level'] === 1 ? 'info' : 'secondary') }}">{{ $row['level_label'] }}</span>
                                @if ($row['waiting'])<div class="small text-warning">Available again {{ $row['next_date']?->format('d M Y') }}</div>@endif
                            </td>
                            <td>{{ $row['distance_text'] ?? '—' }}</td>
                            <td>
                                @if ($d->share_contact)
                                    <a href="tel:{{ $d->phone }}">{{ $d->phone }}</a>
                                @else
                                    <span class="text-muted small"><i class="bi bi-eye-slash me-1"></i>Hidden by donor</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-brand" data-bs-toggle="modal" data-bs-target="#contactModal"
                                        data-donor-action="{{ route('matching.contact', $d) }}" data-donor-name="{{ $d->full_name }}">
                                    <i class="bi bi-envelope-paper me-1"></i>Contact
                                </button>
                            </td>
                        </tr>
                    @empty
                        <x-empty-state :colspan="8" icon="bi-person-x" message="No matching donor is available right now.">
                            <div class="small mt-1">Try a bigger distance, remove the area or PIN code, tick "compatible blood groups", or create an emergency alert.</div>
                        </x-empty-state>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <p class="small text-muted mt-2"><i class="bi bi-info-circle me-1"></i>Eligibility is a guideline (usual gap {{ config('bloodcamp.donation_gap_days.male') }} / {{ config('bloodcamp.donation_gap_days.female') }} days). The medical staff always make the final decision.
            "≈" means the distance uses the centre of a city because exact coordinates are not saved.</p>

        {{-- One shared contact dialog; JavaScript sets the donor and the form address --}}
        <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="" id="contactForm" class="modal-content">
                    @csrf
                    <input type="hidden" name="blood_group" value="{{ $filters['blood_group'] }}">
                    <div class="modal-header">
                        <h5 class="modal-title" id="contactModalLabel"><i class="bi bi-envelope-paper me-2 text-danger"></i>Contact <span id="contactDonorName"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted">The donor receives an e-mail with your message and phone number. The donor's own phone and e-mail are not shown to you.</p>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold" for="sender_name">Your name / hospital <span class="text-danger">*</span></label>
                            <input type="text" id="sender_name" name="sender_name" class="form-control" maxlength="100" required minlength="3" value="{{ old('sender_name') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold" for="sender_phone">Your mobile number <span class="text-danger">*</span></label>
                            <input type="tel" id="sender_phone" name="sender_phone" class="form-control" maxlength="10" inputmode="numeric" data-digits required value="{{ old('sender_phone') }}">
                        </div>
                        <div>
                            <label class="form-label small fw-semibold" for="message">Message <span class="text-danger">*</span></label>
                            <textarea id="message" name="message" rows="3" class="form-control" maxlength="500" minlength="10" required>{{ old('message') }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-brand"><i class="bi bi-send me-1"></i>Send request</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.getElementById('contactModal')?.addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;
        if (!btn) return;
        document.getElementById('contactForm').setAttribute('action', btn.dataset.donorAction);
        document.getElementById('contactDonorName').textContent = btn.dataset.donorName;
    });
</script>
@endpush
