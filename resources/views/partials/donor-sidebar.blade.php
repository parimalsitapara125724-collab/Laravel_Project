@php
    $__donor = auth()->user()->donor;
    $__alerts = $__donor
        ? \App\Models\EmergencyAlertResponse::where('donor_id', $__donor->id)->whereNull('response')->whereHas('alert', fn ($q) => $q->active())->count()
        : 0;
@endphp
<aside class="sidebar sidebar-donor" id="sidebar">
    <a href="{{ route('donor.dashboard') }}" class="sidebar-brand text-decoration-none">
        <i class="bi bi-droplet-fill"></i>
        <span>Donor Portal<small>My blood donation hub</small></span>
    </a>

    <nav class="nav flex-column sidebar-nav">
        <a class="nav-link {{ request()->routeIs('donor.dashboard') ? 'active' : '' }}" href="{{ route('donor.dashboard') }}">
            <i class="bi bi-speedometer2"></i> My Dashboard
        </a>

        <div class="sidebar-heading">Donate</div>
        <a class="nav-link {{ request()->routeIs('donor.alerts*') ? 'active' : '' }}" href="{{ route('donor.alerts') }}">
            <i class="bi bi-exclamation-triangle-fill"></i> Emergency Requests
            @if ($__alerts > 0)<span class="badge text-bg-warning">{{ $__alerts }}</span>@endif
        </a>
        <a class="nav-link {{ request()->routeIs('donor.camps*') ? 'active' : '' }}" href="{{ route('donor.camps') }}">
            <i class="bi bi-geo-alt-fill"></i> Find Blood Camps
        </a>
        <a class="nav-link {{ request()->routeIs('donor.registrations*') ? 'active' : '' }}" href="{{ route('donor.registrations') }}">
            <i class="bi bi-calendar2-check-fill"></i> My Camp Bookings
        </a>

        <div class="sidebar-heading">My Record</div>
        <a class="nav-link {{ request()->routeIs('donor.history') ? 'active' : '' }}" href="{{ route('donor.history') }}">
            <i class="bi bi-clock-history"></i> Donation History
        </a>
        <a class="nav-link {{ request()->routeIs('donor.rewards') ? 'active' : '' }}" href="{{ route('donor.rewards') }}">
            <i class="bi bi-trophy-fill"></i> Rewards &amp; Badges
        </a>
        <a class="nav-link {{ request()->routeIs('donor.certificates*') ? 'active' : '' }}" href="{{ route('donor.certificates') }}">
            <i class="bi bi-patch-check-fill"></i> My Certificates
        </a>

        <div class="sidebar-heading">Account</div>
        <a class="nav-link {{ request()->routeIs('donor.profile*') ? 'active' : '' }}" href="{{ route('donor.profile') }}">
            <i class="bi bi-person-fill-gear"></i> My Profile
        </a>
        <a class="nav-link {{ request()->routeIs('donor.preferences*') ? 'active' : '' }}" href="{{ route('donor.preferences') }}">
            <i class="bi bi-bell-fill"></i> Notifications &amp; Privacy
        </a>
    </nav>

    <div class="sidebar-footer">
        <i class="bi bi-shield-lock"></i> Only you can see this page
    </div>
</aside>
