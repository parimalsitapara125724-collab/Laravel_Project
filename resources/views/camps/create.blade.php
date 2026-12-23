@extends('layouts.app')

@section('title', 'Create Camp')

@section('content')
    <x-page-header title="Create Donation Camp" icon="bi-calendar-plus-fill">
        <a href="{{ route('camps.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back to camps</a>
    </x-page-header>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('camps.store') }}" novalidate>
                @csrf
                @include('camps._form', ['camp' => null])
            </form>
        </div>
    </div>
@endsection
