@extends('layouts.app')

@section('title', $donor->full_name)

@section('content')
    <x-page-header title="Donor Details" icon="bi-person-vcard-fill">
        <a href="{{ route('donors.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
        @if ($donor->approval_status === 'approved')
            <a href="{{ route('donors.card', $donor) }}" class="btn btn-outline-brand"><i class="bi bi-person-vcard me-1"></i> Donor Card</a>
        @endif
        <a href="{{ route('donors.edit', $donor) }}" class="btn btn-outline-primary"><i class="bi bi-pencil-square me-1"></i> Edit</a>
        @can('delete-records')
        <x-delete-button :action="route('donors.destroy', $donor)" :name="$donor->full_name" label />
        @endcan
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="badge badge-blood fs-4 px-3 py-2">{{ $donor->blood_group }}</span>
                        <div>
                            <h2 class="h5 mb-0">{{ $donor->full_name }}</h2>
                            <div class="text-muted small">{{ $donor->donor_code }}</div>
                        </div>
                    </div>
                    <dl class="row detail-list mb-0">
                        <dt class="col-5">Email</dt><dd class="col-7 text-break">{{ $donor->email }}</dd>
                        <dt class="col-5">Mobile</dt><dd class="col-7">{{ $donor->phone }}</dd>
                        <dt class="col-5">Gender</dt><dd class="col-7">{{ $donor->gender }}</dd>
                        <dt class="col-5">Date of Birth</dt><dd class="col-7">{{ $donor->date_of_birth->format('d M Y') }} ({{ $donor->age }} yrs)</dd>
                        <dt class="col-5">City</dt><dd class="col-7">{{ $donor->city }}</dd>
                        <dt class="col-5">Area / PIN</dt><dd class="col-7">{{ $donor->area ?: '-' }} / {{ $donor->pin_code ?: '-' }}</dd>
                        <dt class="col-5">Address</dt><dd class="col-7">{{ $donor->address }}</dd>
                        <dt class="col-5">Rewards</dt><dd class="col-7">{{ $donor->qualified_donations }} counted donation(s), {{ $donor->reward_points }} point(s)</dd>
                        <dt class="col-5">Donor login</dt><dd class="col-7">{{ $donor->user ? ($donor->user->is_active ? 'Active' : 'Switched off') : 'None' }}</dd>
                        <dt class="col-5">Registered</dt><dd class="col-7">{{ $donor->created_at->format('d M Y') }}</dd>
                        <dt class="col-5">Status</dt><dd class="col-7"><span class="badge text-bg-{{ $donor->approval_badge }}">{{ ucfirst($donor->approval_status) }}</span></dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header"><i class="bi bi-droplet-fill text-danger me-2"></i>Donation Summary</div>
                <div class="card-body">
                    <dl class="row detail-list mb-2">
                        <dt class="col-sm-5">Last donation date</dt>
                        <dd class="col-sm-7">{{ $donor->last_donation_date?->format('d M Y') ?? 'No donation recorded' }}</dd>
                        <dt class="col-sm-5">Total donation records</dt>
                        <dd class="col-sm-7">{{ $donations->count() }}</dd>
                        @if ($donor->guideline_next_date)
                            <dt class="col-sm-5">Usual next-donation gap ends</dt>
                            <dd class="col-sm-7">{{ $donor->guideline_next_date->format('d M Y') }}</dd>
                        @endif
                    </dl>
                    <div class="alert alert-warning small mb-0">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        The date above is only a general guideline. Whether a donor may donate is decided
                        <strong>only by the medical staff at the screening desk</strong> &mdash; this system does not mark anyone as medically eligible.
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">Donation History</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>#</th><th>Date</th><th>Camp</th><th>Units</th><th>Screening</th></tr></thead>
                        <tbody>
                        @forelse ($donations as $donation)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a href="{{ route('donations.show', $donation) }}" class="text-decoration-none">{{ $donation->donation_date->format('d M Y') }}</a></td>
                                <td>{{ $donation->camp->camp_name }}</td>
                                <td>{{ $donation->units_collected }}</td>
                                <td><span class="badge text-bg-{{ $donation->screening_badge }}">{{ $donation->screening_label }}</span></td>
                            </tr>
                        @empty
                            <x-empty-state :colspan="5" icon="bi-clipboard2" message="This donor has no donation records yet." />
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
