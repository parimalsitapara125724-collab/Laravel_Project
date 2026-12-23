{{-- Usage: x-page-header title="Donors" icon="bi-people-fill"> ...buttons... x-page-header> --}}
@props(['title', 'icon' => 'bi-droplet-fill'])

<div class="page-head d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="page-title h3 mb-0"><i class="bi {{ $icon }} me-2"></i>{{ $title }}</h1>
    <div class="d-flex flex-wrap gap-2">{{ $slot }}</div>
</div>
