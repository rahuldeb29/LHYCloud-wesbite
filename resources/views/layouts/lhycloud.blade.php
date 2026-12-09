<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title>@yield('title', 'LHYcloud — Cloud Infrastructure')</title>

    <meta name="description"
          content="@yield('description', 'Powerful cloud infrastructure for developers and businesses.')">

    <link rel="preload" href="{{ asset('assets/fonts/mona-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <script>document.documentElement.classList.add(/[?&]capture/.test(location.search) ? 'capture' : 'js');</script>

    @php($cssVersion = @filemtime(public_path('assets/css/lhycloud.css')) ?: '1')
    <link rel="stylesheet" href="{{ asset('assets/css/lhycloud.css') }}?v={{ $cssVersion }}">
    <link rel="stylesheet" href="{{ asset('assets/css/soft.css') }}?v={{ @filemtime(public_path('assets/css/soft.css')) ?: '1' }}">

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
                /*
                 * The one tax rule: the big figure is always the price before tax, and
                 * a sub-line says what it comes to in the visitor's tax region.
                 */
                fmt: function (v) {
                    return '$' + (Number.isInteger(v) ? v : v.toFixed(2));
                },
                gross: function (v) {
                    return this.fmt(Math.round(v * (100 + this.region.rate)) / 100);
                },
                note: function (v, per) {
                    if (! this.region.rate) return 'No tax added';
                    return this.gross(v) + (per || '') + ' with ' + this.region.rate + '% ' + this.region.tax;
                },
                get listNote() {
                    if (! this.region.rate) return 'Prices before tax. No tax is added in your region.';
                    return 'Prices before tax. ' + this.region.label + ' adds ' + this.region.rate + '% ' + this.region.tax + '.';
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
    <x-iso-defs />

    <a href="#main-content" class="skip-link">Skip to content</a>

    <x-layout.header />

    <main id="main-content">
        @yield('content')
    </main>

    <x-layout.footer />

    <div id="google_translate_element" hidden></div>

    @livewireScripts

    <script>
        /*
         * Sections marked [data-inview] get .in-view once they scroll into view,
         * which starts their entrance animations. Without JS (or in capture mode)
         * nothing is hidden.
         */
        (function () {
            var root = document.documentElement;
            var still = root.classList.contains('capture') || matchMedia('(prefers-reduced-motion: reduce)').matches;

            function show(el) {
                el.classList.add('in-view');
                /* Hand the element back to its own transitions (hover etc.) once revealed. */
                if (el.hasAttribute('data-reveal')) setTimeout(function () { el.removeAttribute('data-reveal'); }, 1200);
            }

            /* Quiet fade-up for content blocks, staggered among siblings. */
            var revealSel = '.section-head, .center-head, .showcase > .product, .directory-group, .why-tile, '
                + '.solution-stage, .plan-card, .plan-benefits, .review-card, .global-copy, .global-map, '
                + '.developer-grid > *, .faq-intro, .faq > .faq-list, .faq-board, .cta-inner';
            if (! still) {
                document.querySelectorAll(revealSel).forEach(function (el) {
                    var i = Array.prototype.filter.call(el.parentNode.children, function (c) { return c.matches(revealSel); }).indexOf(el);
                    el.setAttribute('data-inview', '');
                    el.setAttribute('data-reveal', '');
                    el.style.setProperty('--rd', Math.min(i, 4) * 70 + 'ms');
                });
            }

            var items = document.querySelectorAll('[data-inview]');
            if (still || ! ('IntersectionObserver' in window)) {
                items.forEach(function (el) { el.classList.add('in-view'); });
                return;
            }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) { show(entry.target); io.unobserve(entry.target); }
                });
            }, { threshold: 0, rootMargin: '0px 0px -12% 0px' });
            items.forEach(function (el) { io.observe(el); });

            /* Fallback: reveal anything already scrolled past or on screen, even if the observer stalls. */
            var queued = false;
            function sweep() {
                queued = false;
                var limit = window.innerHeight * 0.95;
                items.forEach(function (el) {
                    if (! el.classList.contains('in-view') && el.getBoundingClientRect().top < limit) { show(el); io.unobserve(el); }
                });
            }
            function queue() { if (! queued) { queued = true; requestAnimationFrame(sweep); } }
            window.addEventListener('scroll', queue, { passive: true });
            window.addEventListener('resize', queue);
            window.addEventListener('load', sweep);
            setTimeout(sweep, 0);
        })();
    </script>


    @stack('scripts')

</body>

</html>
