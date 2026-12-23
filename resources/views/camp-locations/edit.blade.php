@extends('layouts.app')

@section('title', 'Edit Camp Location')

@section('content')
    <x-page-header :title="'Location of ' . $camp->camp_name" icon="bi-geo-alt-fill">
        <a href="{{ route('camp-locations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
        <a href="{{ route('camps.edit', $camp) }}" class="btn btn-outline-primary"><i class="bi bi-pencil-square me-1"></i> Edit camp details</a>
    </x-page-header>

    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('camp-locations.update', $camp) }}" novalidate>
            @csrf @method('PUT')
            @include('camps._location', ['camp' => $camp])
            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg me-1"></i> Save location</button>
                <a href="{{ route('camp-locations.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div></div>
@endsection
