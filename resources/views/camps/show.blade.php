@extends('layouts.app')

@section('title', $camp->camp_name)

@section('content')
    <x-page-header title="Camp Details" icon="bi-calendar2-heart-fill">
        <a href="{{ route('camps.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
        <a href="{{ route('camps.edit', $camp) }}" class="btn btn-outline-primary"><i class="bi bi-pencil-square me-1"></i> Edit</a>
        @can('delete-records')
        <x-delete-button :action="route('camps.destroy', $camp)" :name="$camp->camp_name" label />
        @endcan
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="h5 mb-0">{{ $camp->camp_name }}</h2>
                            <div class="text-muted small">{{ $camp->camp_code }}</div>
                        </div>
                        <span class="badge text-bg-{{ $camp->status_badge }}">{{ $camp->status }}</span>
                    </div>
                    <dl class="row detail-list mb-0">
                        <dt class="col-5">Location</dt><dd class="col-7">{{ $camp->location }}</dd>
                        <dt class="col-5">Date</dt><dd class="col-7">{{ $camp->camp_date->format('l, d M Y') }}</dd>
                        <dt class="col-5">Time</dt><dd class="col-7">{{ $camp->time_range }}</dd>
                        <dt class="col-5">Organizer</dt><dd class="col-7">{{ $camp->organizer_name }}</dd>
                        <dt class="col-5">Contact</dt><dd class="col-7">{{ $camp->contact_number }}</dd>
                        <dt class="col-5">Description</dt><dd class="col-7 fw-normal">{{ $camp->description ?: '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Donations at this camp</span>
                    <span class="badge text-bg-secondary">{{ $donations->count() }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>#</th><th>Donor</th><th>Group</th><th>Units</th><th>Screening</th></tr></thead>
                        <tbody>
                        @forelse ($donations as $donation)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a href="{{ route('donors.show', $donation->donor) }}" class="text-decoration-none">{{ $donation->donor->full_name }}</a></td>
                                <td><span class="badge badge-blood">{{ $donation->blood_group }}</span></td>
                                <td>{{ $donation->units_collected }}</td>
                                <td><span class="badge text-bg-{{ $donation->screening_badge }}">{{ $donation->screening_label }}</span></td>
                            </tr>
                        @empty
                            <x-empty-state :colspan="5" icon="bi-clipboard2" message="No donations recorded for this camp yet." />
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
