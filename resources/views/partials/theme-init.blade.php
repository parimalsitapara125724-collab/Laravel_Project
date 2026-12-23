{{-- Runs before the page is painted, so a dark-mode user never sees a white flash. --}}
<script>
    (function () {
        var theme = 'light';
        try {
            theme = localStorage.getItem('bdcm-theme')
                || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        } catch (e) { /* storage blocked: fall back to light */ }
        document.documentElement.setAttribute('data-bs-theme', theme === 'dark' ? 'dark' : 'light');
    })();
</script>
