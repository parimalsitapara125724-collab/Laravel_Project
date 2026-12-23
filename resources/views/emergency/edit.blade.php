@extends('layouts.app')

@section('title', 'Edit Emergency Alert')

@section('content')
    <x-page-header :title="'Edit Alert ' . $alert->alert_code" icon="bi-exclamation-triangle-fill">
        <a href="{{ route('emergency-alerts.show', $alert) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </x-page-header>

    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('emergency-alerts.update', $alert) }}" novalidate>
            @csrf @method('PUT')
            @include('emergency._form', ['alert' => $alert, 'source' => null])
        </form>
    </div></div>
@endsection
