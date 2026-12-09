@props(['standalone' => false])

@php
    $featured = collect(config('lhycloud.pricing'))->where('featured', true);
    $benefits = config('lhycloud.platform_benefits');
@endphp

<section id="pricing" class="section pricing-section" aria-labelledby="pricing-title" x-data>
    <div class="container">

        <div class="center-head">
            @if($standalone)
                <h2 id="pricing-title" class="sr-only">Plans</h2>
            @else
                <h2 id="pricing-title">Know what you'll pay before you deploy.</h2>
                <p>Hourly billing with a monthly cap, and the same price in every data centre. Prices in US dollars.</p>
            @endif

            <div class="tax-label">
                <div class="tax-switch" role="group" aria-label="Tax region">
                    @foreach(config('lhycloud.tax_regions') as $region)
                        <button type="button"
                                :aria-pressed="$store.tax.id === '{{ $region['id'] }}'"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                @click="$store.tax.set('{{ $region['id'] }}')">
                            {{ $region['label'] }} {{ $region['rate'] }}%
                        </button>
                    @endforeach
                </div>
                <span>Tax region, remembered on this device</span>
            </div>
        </div>

        <div class="plan-grid">
            @foreach($featured as $plan)
                <article class="plan-card">
                    <div class="plan-top">
                        <h3>{{ $plan['name'] }}</h3>
                        <p>{{ $plan['use'] }}</p>
                    </div>

                    <div class="plan-price">
                        <small>Starts at</small>
                        <div><strong>${{ $plan['price'] }}</strong><span>/mo</span></div>
                        <em><x-tax-note :amount="$plan['price']" per="/mo" /></em>
                    </div>

                    <a href="{{ config('lhycloud.account_url') }}" class="button {{ $loop->first ? 'button-primary' : 'button-outline' }} button-block">
                        Get started
                        <x-lucide-arrow-right aria-hidden="true" />
                    </a>

                    <ul class="plan-features">
                        @foreach($plan['features'] as $feature)
                            <li><x-lucide-check aria-hidden="true" />{{ $feature }}</li>
                        @endforeach
                    </ul>

                    @if($plan['url'])
                        <a href="{{ $plan['url'] }}" class="text-link plan-more">
                            <span>Product details</span>
                            <x-lucide-arrow-right aria-hidden="true" />
                        </a>
                    @endif
                </article>
            @endforeach
        </div>

        <div class="plan-benefits">
            <div class="plan-benefits-list">
                <h3>Included with every account</h3>
                <ul>
                    @foreach($benefits as $benefit)
                        <li><x-lucide-check aria-hidden="true" />{{ $benefit }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="plan-bandwidth">
                <span class="plan-bandwidth-value">$0.01<small>/GB</small></span>
                <p>Outbound transfer above the 1,000 GB every server includes each month.</p>
                @unless($standalone)
                    <a href="{{ config('lhycloud.pricing_url') }}" class="text-link">
                        <span>See full pricing</span>
                        <x-lucide-arrow-right aria-hidden="true" />
                    </a>
                @endunless
            </div>
        </div>

    </div>
</section>
