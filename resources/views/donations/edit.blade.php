@extends('layouts.app')

@section('title', 'Edit Donation')

@section('content')
    <x-page-header title="Edit Donation Record" icon="bi-pencil-square">
        <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back to records</a>
    </x-page-header>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('donations.update', $donation) }}" novalidate>
                @csrf
                @method('PUT')
                @include('donations._form', ['donation' => $donation])
            </form>
        </div>
    </div>
@endsection
