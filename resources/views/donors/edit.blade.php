@extends('layouts.app')

@section('title', 'Edit Donor')

@section('content')
    <x-page-header title="Edit Donor" icon="bi-pencil-square">
        <a href="{{ route('donors.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back to donors</a>
    </x-page-header>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('donors.update', $donor) }}" novalidate>
                @csrf
                @method('PUT')
                @include('donors._form', ['donor' => $donor])
            </form>
        </div>
    </div>
@endsection
