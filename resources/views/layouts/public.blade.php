<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Blood Donation Camp Portal</title>
    @include('partials.theme-init')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
@include('partials.background')
<nav class="navbar navbar-expand-md" style="background:#fff;border-bottom:3px solid var(--brand);">
    <div class="container">
        <a class="navbar-brand fw-bold page-title text-decoration-none" href="{{ route('public.camps') }}"><i class="bi bi-droplet-fill me-1"></i>Blood Donation Portal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-1">
                <li class="nav-item"><a class="nav-link" href="{{ route('public.camps') }}"><i class="bi bi-map me-1"></i>Find a camp</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('certificates.verify.form') }}"><i class="bi bi-qr-code-scan me-1"></i>Verify certificate</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.donor.register') }}"><i class="bi bi-person-plus me-1"></i>Become a donor</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.blood.request') }}"><i class="bi bi-heart-pulse me-1"></i>Request blood</a></li>
                <li class="nav-item">
                    @auth
                        <a class="btn btn-brand btn-sm ms-md-2" href="{{ route(auth()->user()->homeRoute()) }}"><i class="bi bi-speedometer2 me-1"></i>My dashboard</a>
                    @else
                        <a class="btn btn-brand btn-sm ms-md-2" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Log in</a>
                    @endauth
                </li>
                <li class="nav-item ms-md-1">@include('partials.theme-toggle')</li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @include('partials.alerts')
    @yield('content')
</main>

@include('partials.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
