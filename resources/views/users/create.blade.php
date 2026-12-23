@extends('layouts.app')

@section('title', 'Add Account')

@section('content')
    <x-page-header title="Add Staff Account" icon="bi-person-plus-fill">
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </x-page-header>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}" novalidate>
                @csrf
                @include('users._form', ['account' => null])
            </form>
        </div>
    </div>
@endsection
