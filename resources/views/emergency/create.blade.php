@extends('layouts.app')

@section('title', 'New Emergency Alert')

@section('content')
    <x-page-header title="New Emergency Blood Alert" icon="bi-exclamation-triangle-fill">
        <a href="{{ route('emergency-alerts.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </x-page-header>

    <div class="alert alert-warning small"><i class="bi bi-info-circle me-1"></i>When you save, eligible matching donors are found automatically and notified on their dashboard and by e-mail. A donor is never notified twice for the same alert.</div>

    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('emergency-alerts.store') }}" novalidate>
            @csrf
            @include('emergency._form', ['alert' => null, 'source' => $source])
        </form>
    </div></div>
@endsection
