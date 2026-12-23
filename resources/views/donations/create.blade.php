@extends('layouts.app')

@section('title', 'Add Donation')

@section('content')
    <x-page-header title="Add Donation Record" icon="bi-clipboard-plus-fill">
        <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back to records</a>
    </x-page-header>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            @if ($donors->isEmpty() || $camps->isEmpty())
                <div class="alert alert-info mb-3">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    You need at least one <a href="{{ route('donors.create') }}">registered donor</a> and one
                    <a href="{{ route('camps.create') }}">active camp</a> before you can add a donation record.
                </div>
            @endif

            <form method="POST" action="{{ route('donations.store') }}" novalidate>
                @csrf
                @include('donations._form', ['donation' => null])
            </form>
        </div>
    </div>
@endsection
