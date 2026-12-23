@extends('layouts.app')

@section('title', 'Register Donor')

@section('content')
    <x-page-header title="Register New Donor" icon="bi-person-plus-fill">
        <a href="{{ route('donors.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back to donors</a>
    </x-page-header>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('donors.store') }}" novalidate>
                @csrf
                @include('donors._form', ['donor' => null])
            </form>
        </div>
    </div>
@endsection
