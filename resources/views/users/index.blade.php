@extends('layouts.app')

@section('title', 'Staff Accounts')

@section('content')
    <x-page-header title="Staff Accounts" icon="bi-person-gear">
        <a href="{{ route('users.create') }}" class="btn btn-brand"><i class="bi bi-person-plus me-1"></i> Add Account</a>
    </x-page-header>

    <div class="alert alert-info small">
        <i class="bi bi-info-circle-fill me-1"></i>
        <strong>Administrator:</strong> full access, including delete, staff accounts and the activity log.
        <strong>Staff:</strong> can add and edit donors, camps, donations and blood requests, approve registrations and fulfil requests, but <u>cannot delete anything</u>.
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse ($users as $account)
                    <tr>
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $account->name }} @if ($account->is(auth()->user()))<span class="badge text-bg-secondary ms-1">You</span>@endif</td>
                        <td>{{ $account->email }}</td>
                        <td><span class="badge text-bg-{{ $account->role === 'admin' ? 'danger' : 'primary' }}">{{ $account->role_label }}</span></td>
                        <td>
                            @if ($account->is_active)
                                <span class="badge text-bg-success">Active</span>
                            @else
                                <span class="badge text-bg-secondary">Switched off</span>
                            @endif
                        </td>
                        <td>{{ $account->created_at?->format('d M Y') }}</td>
                        <td class="text-end actions">
                            <a href="{{ route('users.edit', $account) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            @unless ($account->is(auth()->user()))
                                <x-delete-button :action="route('users.destroy', $account)" :name="$account->name" />
                            @endunless
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="7" icon="bi-person" message="No accounts yet." />
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer bg-white">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
