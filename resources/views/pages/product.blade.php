@extends('layouts.lhycloud')

@php
    $base = collect(config('lhycloud.products'))->firstWhere('type', $page['type']);
@endphp

@section('title', $page['title'].' — LHYcloud')
@section('description', $page['meta'])

@section('content')

    <x-page.hero :crumbs="[['name' => 'Products', 'url' => url('/').'#products'], ['name' => $page['name']]]"
                 :label="$page['name']"
                 :title="$page['headline']"
                 :lead="$page['lead']"
                 :mark="$page['mark'] ?? null"
                 :fig="'Fig. 0'.(array_search($slug, array_keys(config('lhycloud_pages.products'))) + 1).' / '.$page['name']">
        <x-slot:actions>
            <a href="{{ config('lhycloud.account_url') }}" class="button button-navy button-lg">
                Get started
                <x-lucide-arrow-right aria-hidden="true" />
            </a>
            <a href="{{ route('pricing') }}" class="button button-white button-lg">See pricing</a>
        </x-slot:actions>

        <x-slot:meta>
            <li>{{ $page['price'] ? 'From $'.$page['price'].'/mo' : 'Pay as you go' }}</li>
            <li>Billed hourly, capped monthly</li>
            <li>99.95% uptime SLA</li>
        </x-slot:meta>

        <x-slot:aside>
            <x-instrument :type="$slug" />
        </x-slot:aside>
    </x-page.hero>

    {{-- Spec sheet: price, what is included, and the billing terms --}}
    <section class="section specsheet" aria-labelledby="spec-title">
        <div class="container"><div class="specsheet-grid">
            <div class="specsheet-price">
                <p class="section-label">{{ $page['price'] ? 'Starts at' : 'Pricing' }}</p>
                @if($page['price'])
                    <p class="specsheet-amount">${{ $page['price'] }}<small>/mo</small></p>
                    <p class="specsheet-tax"><x-tax-note :amount="$page['price']" per="/mo" /></p>
                @else
                    <p class="specsheet-amount specsheet-amount--text">Pay as you go</p>
                @endif
                <p class="specsheet-note">{{ $page['price_note'] }}. Prices before tax.</p>
                <a href="{{ config('lhycloud.account_url') }}" class="button button-primary">
                    Deploy now
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
            </div>
            <div class="specsheet-list">
                <h2 id="spec-title">What’s included</h2>
                <ul>
                    @foreach($base['features'] as $feature)
                        <li><x-lucide-check aria-hidden="true" />{{ $feature }}</li>
                    @endforeach
                </ul>
            </div>
            <dl class="specsheet-terms">
                <div><dt>Billing</dt><dd>Hourly</dd><dd class="sub">capped at 672 h a month</dd></div>
                <div><dt>Transfer</dt><dd>1,000 GB</dd><dd class="sub">included, then $0.01/GB</dd></div>
                <div><dt>Uptime</dt><dd>99.95%</dd><dd class="sub">service level agreement</dd></div>
            </dl>
        </div></div>
    </section>

    {{-- Photograph and a short statement of where or how the product runs --}}
    @php
        $stats = config('lhycloud.statistics');
        $band = match ($slug) {
            'public-cloud' => [
                'scene' => 'api',
                'label' => 'For developers',
                'title' => 'Drive it from code.',
                'text' => 'Public Cloud speaks OpenStack and Kubernetes APIs, so the tools your team already uses can add and remove instances on demand.',
                'facts' => [['Billing', 'Hourly'], ['APIs', 'OpenStack, Kubernetes'], ['Data centres', $stats[0]['value']]],
            ],
            'load-balancers' => [
                'scene' => 'regions',
                'label' => 'Where it runs',
                'title' => 'Four data centres. One price list.',
                'text' => 'Put a load balancer in front of servers in any of our locations, connected over private networks that cost nothing to use.',
                'facts' => [['Data centres', $stats[0]['value']], ['Countries served', $stats[1]['value']], ['Private transfer', '$0']],
            ],
            default => [
                'scene' => 'regions',
                'label' => 'Where it runs',
                'title' => 'Four data centres. One price list.',
                'text' => 'Pick the location closest to your users. Your server runs on NVMe SSD storage there, on the same terms as in every other location.',
                'facts' => [['Data centres', $stats[0]['value']], ['Countries served', $stats[1]['value']], ['Uptime SLA', '99.95%']],
            ],
        };
    @endphp
    <x-page.photo-split :scene="$band['scene']" :label="$band['label']" :title="$band['title']" id="band-title">
        <p>{{ $band['text'] }}</p>
        <dl class="psplit-facts">
            @foreach($band['facts'] as [$term, $value])
                <div><dt>{{ $term }}</dt><dd>{{ $value }}</dd></div>
            @endforeach
        </dl>
    </x-page.photo-split>

    @if(in_array($slug, ['vps', 'public-cloud']))
        <x-page.compare :current="$slug" />
    @endif

    {{-- Features: the drawing in a tile beside a grid of soft feature cards, then where it fits --}}
    <section class="section features-section" aria-labelledby="features-title">
        <div class="container">
            <div class="section-head">
                <h2 id="features-title">{{ $page['features_title'] }}</h2>
                <div class="head-aside">
                    <p>{{ $page['features_lede'] }}</p>
                </div>
            </div>

            <div class="features-bento">
                <figure class="features-art" aria-hidden="true">
                    <x-product-illustration :type="$page['type']" />
                </figure>
                <ul class="features-grid">
                    @foreach($page['features'] as $feature)
                        <li class="feature-tile">
                            <h3>{{ $feature['title'] }}</h3>
                            <p>{{ $feature['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="uses-line"><strong id="uses-title">Good for:</strong> {{ implode(' · ', $page['uses']) }}</p>
        </div>
    </section>

    {{-- Questions --}}
    <section class="section faq-section" aria-labelledby="faq-title">
        <div class="container faq">
            <div class="faq-intro">
                <h2 id="faq-title">Good to know.</h2>
                <div class="faq-help">
                    <div>
                        <h3>Not sure what you need?</h3>
                        <p>Our team can help you size it.</p>
                    </div>
                    <div class="faq-help-actions">
                        <a href="{{ config('lhycloud.support_url') }}" class="button button-navy button-sm">Talk to our team</a>
                        <a href="{{ config('lhycloud.documentation_url') }}" class="text-link"><span>Read the docs</span><x-lucide-arrow-right aria-hidden="true" /></a>
                    </div>
                </div>
            </div>
            <div class="faq-list">
                @foreach($page['faq'] as $item)
                    <details class="faq-item" name="faq" @if($loop->first) open @endif>
                        <summary><span>{{ $item['q'] }}</span><x-lucide-plus class="faq-toggle" aria-hidden="true" /></summary>
                        <p>{{ $item['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <x-page.related :products="$page['related']['products']" :solutions="$page['related']['solutions']" />

    <x-home.cta />

@endsection
