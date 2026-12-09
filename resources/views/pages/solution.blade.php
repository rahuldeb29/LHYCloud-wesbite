@extends('layouts.lhycloud')

@php
    $base = collect(config('lhycloud.solutions'))->firstWhere('type', $page['type']);
    $products = config('lhycloud_pages.products');
    $isManaged = $slug === 'managed-services';
@endphp

@section('title', $page['title'].' — LHYcloud')
@section('description', $page['meta'])

@section('content')

    <x-page.hero :crumbs="[['name' => 'Solutions', 'url' => url('/').'#solutions'], ['name' => $page['name']]]"
                 :label="$page['name']"
                 :title="$page['headline']"
                 :lead="$page['lead']"
                 :mark="$page['mark'] ?? null"
                 :fig="'Fig. 0'.(array_search($slug, array_keys(config('lhycloud_pages.solutions'))) + 1).' / '.$page['name']">
        <x-slot:actions>
            @if($isManaged)
                <a href="{{ config('lhycloud.support_url') }}" class="button button-navy button-lg">
                    Talk to an expert
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
                <a href="{{ route('pricing') }}" class="button button-white button-lg">See pricing</a>
            @else
                <a href="{{ config('lhycloud.account_url') }}" class="button button-navy button-lg">
                    Get started
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
                <a href="{{ config('lhycloud.support_url') }}" class="button button-white button-lg">Talk to an expert</a>
            @endif
        </x-slot:actions>

        <x-slot:meta>
            <li class="meta-label">Built with</li>
            @foreach($page['built_with'] as $p)
                <li><a href="{{ route('product', $p) }}">{{ $products[$p]['name'] }}</a></li>
            @endforeach
        </x-slot:meta>

        <x-slot:aside>
            <x-instrument :type="$slug" />
        </x-slot:aside>
    </x-page.hero>

    {{-- How it works: the drawing up top, then the steps as numbered cards on a connecting line --}}
    <section class="section journey" aria-labelledby="steps-title">
        <div class="container">
            <div class="journey-top">
                <div class="journey-head">
                    <h2 id="steps-title">{{ $isManaged ? 'From first call to fully managed.' : 'From first server to full scale.' }}</h2>
                    <div class="journey-figure">
                        <strong>{{ $page['highlight']['value'] }}</strong>
                        <span>{{ $page['highlight']['label'] }}</span>
                    </div>
                </div>
                <div class="journey-art solution-stage">
                    <x-solution-illustration :type="$page['type']" />
                </div>
            </div>
            <ol class="timeline">
                @foreach($page['steps'] as $step)
                    <li>
                        <span class="timeline-node">{{ $loop->iteration }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    @if($slug === 'web-hosting')
        <x-webhosting.setups />
    @endif

    @if($slug === 'video-streaming')
        <x-streaming.pipeline />
        <x-streaming.estimator />
    @endif

    @if($isManaged)
        {{-- Managed: the service list as soft cards beside the drawing, the guarantees in a dark band --}}
        <section class="section features-section" aria-labelledby="services-title">
            <div class="container">
                <div class="section-head">
                    <h2 id="services-title">Your servers, looked after around the clock.</h2>
                    <div class="head-aside">
                        <p>Everything our engineers take on for you, on the servers you run with LHYcloud.</p>
                    </div>
                </div>

                <div class="features-bento">
                    <figure class="features-art" aria-hidden="true">
                        <x-iso-scene type="support" />
                    </figure>
                    <ul class="features-grid">
                        @foreach($page['services'] as $feature)
                            <li class="feature-tile">
                                <h3>{{ $feature['title'] }}</h3>
                                <p>{{ $feature['text'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <dl class="guarantee-band">
                    <div><dt>Incident response</dt><dd>15 min</dd></div>
                    <div><dt>Service level</dt><dd>99.95%</dd></div>
                    <div><dt>Team availability</dt><dd>24/7/365</dd></div>
                    <a href="{{ config('lhycloud.support_url') }}" class="button button-primary">Talk to an expert <x-lucide-arrow-right aria-hidden="true" /></a>
                </dl>
            </div>
        </section>
    @elseif($base)
        @php
            $fit = $slug === 'video-streaming'
                ? ['scene' => 'network', 'title' => 'For events, channels and libraries.']
                : ['scene' => 'vps', 'title' => 'For shops, sites and web apps.'];
        @endphp
        {{-- Made for: an orange colour block with what it suits, the drawing in a white tile beside it --}}
        <section class="section madefor-section" aria-labelledby="fit-title">
            <div class="container madefor">
                <div class="madefor-copy">
                    <h2 id="fit-title">{{ $fit['title'] }}</h2>
                    <ul class="madefor-list">
                        @foreach($base['good_for'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                    <div class="madefor-actions">
                        <a href="{{ config('lhycloud.account_url') }}" class="button button-navy">
                            Get started
                            <x-lucide-arrow-right aria-hidden="true" />
                        </a>
                        <a href="{{ config('lhycloud.support_url') }}" class="button button-white">Talk to an expert</a>
                    </div>
                </div>
                <figure class="madefor-art" aria-hidden="true">
                    <x-product-illustration :type="$fit['scene']" />
                </figure>
            </div>
        </section>
    @endif

    <x-page.related :products="$page['built_with']" :solutions="$isManaged ? [] : ['managed-services']" title="Built from LHYcloud products" />

    <x-home.cap />

    <x-home.faq :extra="isset($page['faq']) ? [
        'key' => 'page', 'label' => $page['name'], 'hint' => 'Questions about '.Str::lower($page['name']),
        'icon' => $page['icon'], 'items' => $page['faq'],
    ] : null" />

    <x-home.cta />

@endsection
