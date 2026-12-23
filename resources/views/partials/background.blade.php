{{-- Background slideshow. Every image placed in public/images/background becomes a slide. --}}
@php
    $slideDir = public_path('images/background');
    $slides = collect(\Illuminate\Support\Facades\File::isDirectory($slideDir) ? \Illuminate\Support\Facades\File::files($slideDir) : [])
        ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp', 'avif', 'svg']))
        ->sortBy(fn ($file) => $file->getFilename())
        ->values();
@endphp

@if ($slides->isNotEmpty())
    <div class="bg-slideshow" aria-hidden="true">
        @foreach ($slides as $index => $file)
            <div class="bg-slide {{ $index === 0 ? 'active' : '' }}"
                 data-src="{{ asset('images/background/' . rawurlencode($file->getFilename())) }}"></div>
        @endforeach
        <div class="bg-overlay"></div>
    </div>
@endif
