@extends('layouts.public')

@section('title', 'Find a Blood Camp')

@section('content')
    <div class="page-head mb-4">
        <h1 class="page-title h3 mb-1"><i class="bi bi-geo-alt-fill me-2"></i>Find a blood donation camp near you</h1>
        <p class="text-muted mb-0">Search by city, area or PIN code, or let the map find the camps closest to you. Log in as a donor to register for a camp.</p>
    </div>

    @include('partials.camp-results', ['action' => route('public.camps'), 'donor' => null])
@endsection
