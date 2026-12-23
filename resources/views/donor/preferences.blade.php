@extends('layouts.donor')

@section('title', 'Notifications & Privacy')

@section('content')
    <x-page-header title="Notifications &amp; Privacy" icon="bi-bell-fill">
        <a href="{{ route('donor.profile') }}" class="btn btn-outline-secondary"><i class="bi bi-person me-1"></i> My profile</a>
    </x-page-header>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('donor.preferences.update') }}">
                        @csrf @method('PUT')

                        <div class="form-section-title">E-mail notifications</div>
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" role="switch" id="notify_emergency" name="notify_emergency" value="1" @checked(old('notify_emergency', $donor->notify_emergency))>
                            <label class="form-check-label fw-semibold" for="notify_emergency">Emergency blood requests</label>
                        </div>
                        <div class="form-text mb-3">When a patient near you needs your blood group, we e-mail you. If you switch this off we will not send these e-mails or list you for new requests.</div>

                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" role="switch" id="notify_camps" name="notify_camps" value="1" @checked(old('notify_camps', $donor->notify_camps))>
                            <label class="form-check-label fw-semibold" for="notify_camps">New blood camp announcements</label>
                        </div>
                        <div class="form-text mb-4">An e-mail when a new camp is announced.</div>

                        <div class="form-section-title">Privacy</div>
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" role="switch" id="share_contact" name="share_contact" value="1" @checked(old('share_contact', $donor->share_contact))>
                            <label class="form-check-label fw-semibold" for="share_contact">Show my phone number to authorised staff</label>
                        </div>
                        <div class="form-text mb-3">Off (recommended): staff see a masked number and contact you through the portal. On: staff searching for donors can see the full number.</div>

                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" role="switch" id="show_on_leaderboard" name="show_on_leaderboard" value="1" @checked(old('show_on_leaderboard', $donor->show_on_leaderboard))>
                            <label class="form-check-label fw-semibold" for="show_on_leaderboard">Show me on the donor leaderboard</label>
                        </div>
                        <div class="form-text mb-3">Other donors only see a shortened name, for example "A**** P*****".</div>

                        <hr class="my-4">
                        <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg me-1"></i> Save preferences</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
