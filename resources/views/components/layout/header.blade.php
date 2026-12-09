@php
    $menus = [
        'products' => [
            'label' => 'Products',
            'eyebrow' => 'Infrastructure',
            'items' => collect(config('lhycloud.products'))->map(fn ($p) => [
                'name' => $p['name'], 'icon' => $p['icon'], 'description' => $p['short'], 'url' => $p['url'],
                'tag' => $p['price'] ? 'From $'.$p['price'].'/mo' : 'Pay as you go',
            ])->all(),
            'aside' => [
                'title' => 'VPS from $5/mo',
                'text' => 'Billed by the hour, with 1,000 GB of transfer included. Never more than the monthly price.',
                'link' => 'Deploy a server',
                'url' => config('lhycloud.account_url'),
                'more' => ['Compare all plans', config('lhycloud.pricing_url')],
            ],
        ],
        'solutions' => [
            'label' => 'Solutions',
            'eyebrow' => 'Use cases',
            'items' => config('lhycloud.solutions'),
            'aside' => [
                'title' => 'Need a hand?',
                'text' => 'Our team can help you plan and run the right setup.',
                'link' => 'Contact support',
                'url' => config('lhycloud.support_url'),
            ],
        ],
        'resources' => [
            'label' => 'Resources',
            'eyebrow' => 'Learn & connect',
            'items' => config('lhycloud.resources'),
            'aside' => [
                'title' => 'Start in minutes',
                'text' => 'Step-by-step guides for deploying your first server.',
                'link' => 'Read the docs',
                'url' => config('lhycloud.documentation_url'),
            ],
        ],
    ];

    if ($centres = config('lhycloud.data_centres')) {
        $menus['locations'] = [
            'label' => 'Data centres',
            'eyebrow' => 'Locations',
            'items' => collect($centres)->map(fn ($c) => [
                'name' => $c['name'], 'icon' => 'map-pin', 'description' => $c['country'] ?? '', 'url' => $c['url'] ?? config('lhycloud.pricing_url'),
            ])->all(),
            'aside' => [
                'title' => 'Same price everywhere',
                'text' => 'Every product costs the same in every data centre.',
                'link' => 'View pricing',
                'url' => config('lhycloud.pricing_url'),
            ],
        ];
    }

    $news = config('lhycloud.announcement');
@endphp

@if($news)
    <div class="announce">
        <div class="container announce-inner">
            <span class="announce-dot" aria-hidden="true"></span>
            <p>{{ $news['text'] }}</p>
            @if(! empty($news['url']))
                <a href="{{ $news['url'] }}">{{ $news['link'] ?? 'Learn more' }} <x-lucide-arrow-right aria-hidden="true" /></a>
            @endif
        </div>
    </div>
@endif

{{-- Utility bar: language, tax region and quick links (from the original site) --}}
<div class="utility-bar">
    <div class="container utility-inner">
        <x-layout.preferences tone="dark" />
        <nav class="utility-links" aria-label="Utility">
            @if(config('lhycloud.support_phone'))
                <a href="tel:{{ preg_replace('/[^+\d]/', '', config('lhycloud.support_phone')) }}" class="utility-phone">
                    <x-lucide-phone aria-hidden="true" />
                    {{ config('lhycloud.support_phone') }}
                    @if(config('lhycloud.support_hours'))<span>{{ config('lhycloud.support_hours') }}</span>@endif
                </a>
            @endif
            <a href="{{ config('lhycloud.blog_url') }}">Blog</a>
            <a href="{{ config('lhycloud.documentation_url') }}">Docs</a>
            <a href="{{ config('lhycloud.support_url') }}">Get Support</a>
        </nav>
    </div>
</div>

<header class="site-header"
        :class="{ 'is-scrolled': scrolled, 'has-open-menu': open }"
        x-data="{
            open: null,
            mobile: false,
            scrolled: false,
            toggle(name) { this.open = this.open === name ? null : name },
            focusFirst(name) {
                this.open = name;
                this.$nextTick(() => this.$refs['panel_' + name]?.querySelector('a')?.focus());
            },
            closeAll(refocus = false) {
                const was = this.open;
                this.open = null;
                if (refocus && was) this.$refs['trigger_' + was]?.focus();
            },
        }"
        @scroll.window.passive="scrolled = window.scrollY > 4"
        @keydown.escape.window="closeAll(true); mobile = false">

    <div class="container navigation">

        <a href="{{ url('/') }}" class="brand" aria-label="LHYcloud home">
            <x-brand-logo />
        </a>

        <nav class="desktop-navigation"
             aria-label="Main navigation"
             @click.outside="closeAll()"
             @focusout="if (! $el.contains($event.relatedTarget)) closeAll()">

            @foreach($menus as $key => $menu)
                <div class="navigation-item">

                    <button class="nav-link"
                            type="button"
                            x-ref="trigger_{{ $key }}"
                            aria-controls="menu-{{ $key }}"
                            :aria-expanded="open === '{{ $key }}'"
                            :class="{ 'is-active': open === '{{ $key }}' }"
                            @click="toggle('{{ $key }}')"
                            @mouseenter="if (open && open !== '{{ $key }}') open = '{{ $key }}'"
                            @keydown.arrow-down.prevent="focusFirst('{{ $key }}')">
                        {{ $menu['label'] }}
                        <x-lucide-chevron-down class="chevron" aria-hidden="true" />
                    </button>

                    <div class="mega-menu"
                         id="menu-{{ $key }}"
                         x-ref="panel_{{ $key }}"
                         x-show="open === '{{ $key }}'"
                         x-transition:enter="mega-enter"
                         x-transition:enter-start="mega-enter-start"
                         x-transition:enter-end="mega-enter-end"
                         x-cloak>

                        <div class="container mega-inner">

                            <div class="mega-main">
                                <p class="mega-eyebrow">{{ $menu['eyebrow'] }}</p>
                                <div class="mega-grid mega-grid--{{ count($menu['items']) }}">
                                    @foreach($menu['items'] as $item)
                                        <a href="{{ $item['url'] }}" class="mega-link">
                                            <span class="mega-icon">
                                                <x-dynamic-component :component="'lucide-'.$item['icon']" aria-hidden="true" />
                                            </span>
                                            <span>
                                                <strong>{{ $item['name'] }}@if(! empty($item['tag']))<em class="mega-tag">{{ $item['tag'] }}</em>@endif</strong>
                                                <small>{{ $item['description'] }}</small>
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <aside class="mega-aside">
                                <strong>{{ $menu['aside']['title'] }}</strong>
                                <p>{{ $menu['aside']['text'] }}</p>
                                <a href="{{ $menu['aside']['url'] }}" class="text-link">
                                    {{ $menu['aside']['link'] }}
                                    <x-lucide-arrow-right aria-hidden="true" />
                                </a>
                                @isset($menu['aside']['more'])
                                    <a href="{{ $menu['aside']['more'][1] }}" class="mega-aside-more">{{ $menu['aside']['more'][0] }}</a>
                                @endisset
                            </aside>

                        </div>
                    </div>

                </div>

                @if($key === 'solutions')
                    <a href="{{ config('lhycloud.pricing_url') }}" class="nav-link" @if(request()->routeIs('pricing')) aria-current="page" @endif>Pricing</a>
                @endif
            @endforeach

        </nav>

        <div class="navigation-actions">
            <a href="{{ config('lhycloud.account_url') }}" class="button button-ghost">Log in</a>
            <a href="{{ config('lhycloud.account_url') }}" class="button button-navy">
                Get started
                <x-lucide-arrow-right aria-hidden="true" />
            </a>
        </div>

        <button type="button"
                class="mobile-toggle"
                @click="mobile = ! mobile"
                :aria-expanded="mobile"
                aria-controls="mobile-navigation"
                aria-label="Toggle navigation">
            <x-lucide-menu x-show="! mobile" aria-hidden="true" />
            <x-lucide-x x-show="mobile" x-cloak aria-hidden="true" />
        </button>

    </div>

    <nav class="mobile-navigation"
         id="mobile-navigation"
         aria-label="Mobile navigation"
         x-show="mobile"
         x-cloak
         x-transition.opacity>

        <div class="container">
            @foreach($menus as $key => $menu)
                <div class="mobile-group">
                    <p class="mega-eyebrow">{{ $menu['label'] }}</p>
                    @foreach($menu['items'] as $item)
                        <a href="{{ $item['url'] }}">
                            <x-dynamic-component :component="'lucide-'.$item['icon']" aria-hidden="true" />
                            {{ $item['name'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach

            <a href="{{ config('lhycloud.pricing_url') }}" class="mobile-plain">Pricing</a>

            <div class="mobile-actions">
                <a href="{{ config('lhycloud.account_url') }}" class="button button-outline">Log in</a>
                <a href="{{ config('lhycloud.account_url') }}" class="button button-primary">
                    Get started
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
            </div>

            <x-layout.preferences tone="light" class="mobile-preferences" />
        </div>

    </nav>

</header>
