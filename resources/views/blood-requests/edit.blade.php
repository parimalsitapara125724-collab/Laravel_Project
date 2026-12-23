@extends('layouts.app')

@section('title', 'Edit Blood Request')

@section('content')
    <x-page-header :title="'Edit ' . $bloodRequest->request_code" icon="bi-pencil-square">
        <a href="{{ route('blood-requests.show', $bloodRequest) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </x-page-header>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('blood-requests.update', $bloodRequest) }}" novalidate>
                @csrf
                @method('PUT')
                @include('blood-requests._form')
            </form>
        </div>
    </div>
@endsection
