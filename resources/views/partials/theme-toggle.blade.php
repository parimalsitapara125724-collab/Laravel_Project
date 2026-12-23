{{-- Light / dark switch. The click handler is in public/js/app.js. $floating = fixed button for pages without a navbar. --}}
<button type="button" class="btn {{ ($floating ?? false) ? 'btn-light theme-float shadow-sm' : 'btn-light' }} js-theme-toggle"
        title="Switch light / dark mode" aria-label="Switch light or dark mode">
    <i class="bi bi-moon-stars-fill theme-icon-dark"></i><i class="bi bi-sun-fill theme-icon-light"></i>
</button>
