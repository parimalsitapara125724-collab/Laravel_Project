<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Request Blood | Blood Donation Camp Portal</title>
    @include('partials.theme-init')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
@include('partials.background')
@include('partials.theme-toggle', ['floating' => true])
<div class="login-page">
    <div class="card login-card public-card shadow my-3">
        <div class="card-body p-4 p-md-5">
            <div class="login-logo mb-3"><i class="bi bi-heart-pulse-fill"></i></div>
            <h1 class="h4 text-center fw-bold page-title mb-1">Request Blood</h1>
            <p class="text-center text-muted mb-4">Hospitals and patients' families can send a request. Our team will contact you.</p>

            @if (session('success'))
                <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon-fill me-2"></i>Please fix the following:</div>
                    <ul class="mb-0 ps-4">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('public.blood.request.store') }}" novalidate>
                @csrf

                {{-- Honeypot: hidden from people, bots fill it in and get rejected --}}
                <div style="position:absolute; left:-9999px;" aria-hidden="true">
                    <label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="row g-3">
                    @include('blood-requests._fields', ['bloodRequest' => null])

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input @error('consent') is-invalid @enderror" type="checkbox" name="consent" id="consent" value="1" @checked(old('consent'))>
                            <label class="form-check-label" for="consent">
                                I confirm these details are correct and I agree to be contacted about this request.
                            </label>
                            @error('consent')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning small mt-3 mb-3">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Sending a request does not guarantee blood. In a life-threatening emergency please contact the hospital or a blood bank directly.
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2"><i class="bi bi-send me-1"></i> Send request</button>
                <div class="text-center mt-3 small">
                    <a href="{{ route('public.donor.register') }}">Become a donor</a> &middot; <a href="{{ route('login') }}">Staff login</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
