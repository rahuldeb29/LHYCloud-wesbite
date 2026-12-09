<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title>@yield('title', 'LHYcloud — Cloud Infrastructure')</title>

    <meta name="description"
          content="@yield('description', 'Powerful cloud infrastructure for developers and businesses.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap"
          rel="stylesheet">

    @php($cssVersion = @filemtime(public_path('assets/css/lhycloud.css')) ?: '1')
    <link rel="stylesheet" href="{{ asset('assets/css/lhycloud.css') }}?v={{ $cssVersion }}">

    <script>
        /* Language selector — Google Translate, as used on lhycloud.com */
        window.lhyLanguage = function () {
            var match = document.cookie.match(/(?:^|;\s*)googtrans=\/en\/([a-zA-Z-]+)/);
            return match ? match[1] : 'en';
        };

        window.lhySetLanguage = function (code) {
            var expired = 'expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
            if (code === 'en') {
                document.cookie = 'googtrans=; ' + expired;
                document.cookie = 'googtrans=; ' + expired + '; domain=' + location.hostname;
            } else {
                document.cookie = 'googtrans=/en/' + code + '; path=/';
            }
            location.reload();
        };

        window.googleTranslateElementInit = function () {
            new google.translate.TranslateElement({ pageLanguage: 'en', autoDisplay: false }, 'google_translate_element');
        };

        if (window.lhyLanguage() !== 'en') {
            var gt = document.createElement('script');
            gt.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
            gt.async = true;
            document.head.appendChild(gt);
        }

        /* Tax region selector — remembered per browser */
        document.addEventListener('alpine:init', function () {
            var regions = @json(config('lhycloud.tax_regions'));
            var saved = null;
            try { saved = localStorage.getItem('lhy-tax'); } catch (e) {}

            Alpine.store('tax', {
                regions: regions,
                id: regions.some(function (r) { return r.id === saved; }) ? saved : regions[0].id,
                get region() {
                    var id = this.id;
                    return this.regions.find(function (r) { return r.id === id; }) || this.regions[0];
                },
                get label() {
                    return this.region.label.toUpperCase() + ' ' + this.region.rate + '%';
                },
                set: function (id) {
                    this.id = id;
                    try { localStorage.setItem('lhy-tax', id); } catch (e) {}
                },
            });
        });
    </script>

    @livewireStyles

    @stack('styles')

</head>

<body>

    <a href="#main-content" class="skip-link">Skip to content</a>

    <x-layout.header />

    <main id="main-content">
        @yield('content')
    </main>

    <x-layout.footer />

    <div id="google_translate_element" hidden></div>

    @livewireScripts

    @stack('scripts')

</body>

</html>
