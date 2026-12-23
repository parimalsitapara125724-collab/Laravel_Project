@extends('layouts.app')

@section('title', $donation->donation_code)

@section('content')
    <x-page-header title="Donation Details" icon="bi-clipboard2-pulse-fill">
        <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
        <a href="{{ route('donations.edit', $donation) }}" class="btn btn-outline-primary"><i class="bi bi-pencil-square me-1"></i> Edit</a>
        @can('delete-records')
        <x-delete-button :action="route('donations.destroy', $donation)" :name="$donation->donation_code" label />
        @endcan
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="h5 mb-0">{{ $donation->donation_code }}</h2>
                            <div class="text-muted small">Recorded on {{ $donation->created_at->format('d M Y, h:i A') }}</div>
                        </div>
                        <span class="badge text-bg-{{ $donation->screening_badge }}">{{ $donation->screening_label }}</span>
                    </div>
                    <dl class="row detail-list mb-0">
                        <dt class="col-sm-4">Donor</dt>
                        <dd class="col-sm-8"><a href="{{ route('donors.show', $donation->donor) }}" class="text-decoration-none">{{ $donation->donor->full_name }}</a>
                            <span class="text-muted">({{ $donation->donor->donor_code }})</span></dd>
                        <dt class="col-sm-4">Camp</dt>
                        <dd class="col-sm-8"><a href="{{ route('camps.show', $donation->camp) }}" class="text-decoration-none">{{ $donation->camp->camp_name }}</a></dd>
                        <dt class="col-sm-4">Donation date</dt><dd class="col-sm-8">{{ $donation->donation_date->format('d M Y') }}</dd>
                        <dt class="col-sm-4">Blood group</dt><dd class="col-sm-8"><span class="badge badge-blood">{{ $donation->blood_group }}</span></dd>
                        <dt class="col-sm-4">Units collected</dt><dd class="col-sm-8">{{ $donation->units_collected }}</dd>
                        <dt class="col-sm-4">Screening status</dt><dd class="col-sm-8">{{ $donation->screening_label }}</dd>
                        <dt class="col-sm-4">Remarks</dt><dd class="col-sm-8 fw-normal">{{ $donation->remarks ?: '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="alert alert-warning small">
                <i class="bi bi-info-circle-fill me-1"></i>
                The screening status shown here was entered by portal staff from the medical officer's report.
                The system itself never decides whether a donor is medically eligible.
            </div>
        </div>
    </div>
@endsection
