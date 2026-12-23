<aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand text-decoration-none">
        <i class="bi bi-droplet-fill"></i>
        <span>Blood Camp<small>Management Portal</small></span>
    </a>

    <nav class="nav flex-column sidebar-nav">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="sidebar-heading">Management</div>

        <a class="nav-link {{ request()->routeIs('donors.*') ? 'active' : '' }}" href="{{ route('donors.index') }}">
            <i class="bi bi-people-fill"></i> Donors
        </a>
        <a class="nav-link {{ request()->routeIs('camps.*') ? 'active' : '' }}" href="{{ route('camps.index') }}">
            <i class="bi bi-calendar2-heart-fill"></i> Donation Camps
        </a>
        <a class="nav-link {{ request()->routeIs('donations.*') ? 'active' : '' }}" href="{{ route('donations.index') }}">
            <i class="bi bi-clipboard2-pulse-fill"></i> Donation Records
        </a>

        <a class="nav-link {{ request()->routeIs('blood-requests.*') ? 'active' : '' }}" href="{{ route('blood-requests.index') }}">
            <i class="bi bi-heart-pulse-fill"></i> Blood Requests
        </a>

        <div class="sidebar-heading">Smart Features</div>

        <a class="nav-link {{ request()->routeIs('matching.*') ? 'active' : '' }}" href="{{ route('matching.index') }}">
            <i class="bi bi-person-check-fill"></i> Donor Matching
        </a>
        <a class="nav-link {{ request()->routeIs('emergency-alerts.*') ? 'active' : '' }}" href="{{ route('emergency-alerts.index') }}">
            <i class="bi bi-exclamation-triangle-fill"></i> Emergency Requests
        </a>
        <a class="nav-link {{ request()->routeIs('camp-locations.*') ? 'active' : '' }}" href="{{ route('camp-locations.index') }}">
            <i class="bi bi-geo-alt-fill"></i> Camp Locations
        </a>
        <a class="nav-link {{ request()->routeIs('rewards.*') ? 'active' : '' }}" href="{{ route('rewards.index') }}">
            <i class="bi bi-trophy-fill"></i> Donor Rewards
        </a>
        <a class="nav-link {{ request()->routeIs('certificates.index', 'certificates.show') ? 'active' : '' }}" href="{{ route('certificates.index') }}">
            <i class="bi bi-patch-check-fill"></i> Certificates
        </a>
        <a class="nav-link {{ request()->routeIs('donor-accounts.*') ? 'active' : '' }}" href="{{ route('donor-accounts.index') }}">
            <i class="bi bi-person-badge-fill"></i> Donor Dashboards
        </a>

        <div class="sidebar-heading">Insights</div>

        <a class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}" href="{{ route('stock.index') }}">
            <i class="bi bi-droplet-half"></i> Blood Stock
        </a>
        <a class="nav-link {{ request()->routeIs('reminders.*') ? 'active' : '' }}" href="{{ route('reminders.index') }}">
            <i class="bi bi-bell-fill"></i> Donor Reminders
        </a>
        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
            <i class="bi bi-file-earmark-bar-graph-fill"></i> Reports
        </a>

        @can('view-activity-log')
            <div class="sidebar-heading">Administration</div>
            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                <i class="bi bi-person-gear"></i> Staff Accounts
            </a>
            <a class="nav-link {{ request()->routeIs('activity.*') ? 'active' : '' }}" href="{{ route('activity.index') }}">
                <i class="bi bi-clock-history"></i> Activity Log
            </a>
        @endcan
    </nav>

    <div class="sidebar-footer">
        <i class="bi bi-shield-lock"></i> Staff access only
    </div>
</aside>
