@extends('layouts.app')

@section('title', 'Edit Account')

@section('content')
    <x-page-header title="Edit Account" icon="bi-person-gear">
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </x-page-header>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('users.update', $user) }}" novalidate>
                @csrf
                @method('PUT')
                @include('users._form', ['account' => $user])
            </form>
        </div>
    </div>
@endsection
