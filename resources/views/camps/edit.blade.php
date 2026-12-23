@extends('layouts.app')

@section('title', 'Edit Camp')

@section('content')
    <x-page-header title="Edit Donation Camp" icon="bi-pencil-square">
        <a href="{{ route('camps.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back to camps</a>
    </x-page-header>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('camps.update', $camp) }}" novalidate>
                @csrf
                @method('PUT')
                @include('camps._form', ['camp' => $camp])
            </form>
        </div>
    </div>
@endsection
