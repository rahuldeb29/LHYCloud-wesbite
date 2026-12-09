@extends('layouts.lhycloud')

@section('title', 'Pricing — LHYcloud')
@section('description', 'Simple, predictable pricing: servers from $5/mo, billed hourly and capped monthly, with 1,000 GB transfer included and the same price in every data centre.')

@section('content')

    <x-page.hero :crumbs="[['name' => 'Pricing']]"
                 label="Pricing"
                 title="Simple, predictable pricing."
                 lead="Pay by the hour and never more than the monthly price. Every price is the same in all four data centres, and transfer, DNS and firewalls come included."
                 mark="672 h cap"
                 centered>
        <x-slot:actions>
            <a href="{{ config('lhycloud.account_url') }}" class="button button-navy button-lg">
                Get started
                <x-lucide-arrow-right aria-hidden="true" />
            </a>
            <a href="{{ config('lhycloud.support_url') }}" class="button button-white button-lg">Talk to sales</a>
        </x-slot:actions>

        <x-slot:meta>
            <li>Billed hourly, capped monthly</li>
            <li>1,000 GB transfer included</li>
            <li>Same price in every data centre</li>
        </x-slot:meta>
    </x-page.hero>

    <x-home.trust />

    <x-home.pricing standalone />

    <x-page.calculator />

    <section class="section" aria-label="All services">
        <div class="container">
            <x-service-directory title="Every service and its starting price" :link="false" />
        </div>
    </section>

    <x-home.faq />

    <x-home.steps />

    <x-home.cta />

@endsection
