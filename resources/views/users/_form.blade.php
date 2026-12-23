{{-- Shared by create and edit. $account is null when creating. --}}
@php($isSelf = $account && $account->is(auth()->user()))
<div class="row g-3">
    <div class="col-12"><div class="form-section-title">Account details</div></div>

    <x-form.input name="name" label="Full Name" :value="$account?->name" required class="col-md-6" maxlength="100" />
    <x-form.input name="email" label="Login Email" type="email" :value="$account?->email" required class="col-md-6" maxlength="255" />

    <x-form.select name="role" label="Role" :options="\App\Models\User::ROLES" :value="$account?->role ?? 'staff'"
                   required class="col-md-6" :disabled="$isSelf" />
    @if ($isSelf)
        {{-- A disabled select is not submitted, so the unchanged role travels in a hidden field --}}
        <input type="hidden" name="role" value="{{ $account->role }}">
        <div class="col-md-6 d-flex align-items-end text-muted small">
            <span><i class="bi bi-lock me-1"></i>You cannot change your own role or switch your own account off.</span>
        </div>
    @endif

    <div class="col-12"><div class="form-section-title mt-2">Password</div></div>

    <x-form.input name="password" :label="$account ? 'New Password' : 'Password'" type="password" :required="! $account" class="col-md-6"
                  autocomplete="new-password"
                  :help="($account ? 'Leave empty to keep the current password. ' : '') . 'At least 8 characters with letters and numbers.'" />
    <x-form.input name="password_confirmation" label="Confirm Password" type="password" :required="! $account" class="col-md-6" autocomplete="new-password" />

    @unless ($isSelf)
        <div class="col-12">
            {{-- The hidden 0 is sent when the box is unticked, so "off" is really saved --}}
            <input type="hidden" name="is_active" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1"
                       @checked(old('is_active', $account?->is_active ?? true))>
                <label class="form-check-label" for="is_active">Account is active (can sign in)</label>
            </div>
        </div>
    @endunless
</div>

<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg me-1"></i> {{ $account ? 'Update Account' : 'Create Account' }}</button>
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
