@extends('layouts.donor')

@section('title', 'Find Blood Camps')

@section('content')
    <x-page-header title="Find Blood Camps" icon="bi-geo-alt-fill">
        <a href="{{ route('donor.registrations') }}" class="btn btn-outline-brand"><i class="bi bi-calendar2-check me-1"></i> My bookings</a>
    </x-page-header>

    @include('partials.camp-results', ['action' => route('donor.camps'), 'donor' => $donor])
@endsection
