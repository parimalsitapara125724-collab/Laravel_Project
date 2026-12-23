{{-- Interactive camp map. Usage: @include('partials.camp-map', ['pins' => $pins, 'user' => $user ?? null, 'small' => false])
     Leaflet + OpenStreetMap by default (no key). Google Maps when BLOODCAMP_MAP_PROVIDER=google and GOOGLE_MAPS_API_KEY are set. --}}
@php
    $__useGoogle = config('bloodcamp.map_provider') === 'google' && filled(config('bloodcamp.google_maps_key'));
    $__center = config('bloodcamp.map_default_center');
@endphp
@unless ($__useGoogle)
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" defer></script>
@endunless
<div id="campMap" class="camp-map {{ ($small ?? false) ? 'camp-map-sm' : '' }} shadow-sm"
     role="region" aria-label="Map of blood donation camps"
     data-provider="{{ $__useGoogle ? 'google' : 'leaflet' }}"
     @if ($__useGoogle) data-key="{{ config('bloodcamp.google_maps_key') }}" @endif
     data-center="{{ $__center[0] }},{{ $__center[1] }}"
     data-zoom="{{ config('bloodcamp.map_default_zoom') }}"
     data-user="{{ json_encode($user ?? null) }}"></div>
<script type="application/json" id="campPins">{!! json_encode($pins, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
<script src="{{ asset('js/camp-map.js') }}" defer></script>
