@extends('layouts.app')

@section('title', 'New Blood Request')

@section('content')
    <x-page-header title="New Blood Request" icon="bi-heart-pulse-fill">
        <a href="{{ route('blood-requests.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </x-page-header>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('blood-requests.store') }}" novalidate>
                @csrf
                @include('blood-requests._form', ['bloodRequest' => null])
            </form>
        </div>
    </div>
@endsection
