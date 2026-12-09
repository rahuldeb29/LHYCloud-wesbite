@php
    $base = collect(config('lhycloud.products'))->keyBy('type');
    $pages = config('lhycloud_pages.products');
    $tabs = [
        ['key' => 'vps', 'slug' => 'vps', 'type' => 'vps'],
        ['key' => 'cloud', 'slug' => 'public-cloud', 'type' => 'cloud'],
        ['key' => 'lb', 'slug' => 'load-balancers', 'type' => 'network'],
    ];
@endphp

<section id="products" class="section products-section" aria-labelledby="products-title"
         x-data="{ tab: 'vps' }">
    <div class="container">

        <div class="section-head">
            <h2 id="products-title">Explore our products.</h2>
            <div class="head-aside">
                <p>Start with a single server, grow into on-demand cloud capacity, and put a load balancer in front when the traffic comes. One account, billed by the hour.</p>
            </div>
        </div>

        <div class="ptabs">
            <div class="ptabs-list" role="tablist" aria-label="Products">
                @foreach($tabs as $t)
                    @php $p = $base[$t['type']]; @endphp
                    <button type="button" role="tab" id="ptab-{{ $t['key'] }}" aria-controls="ppanel-{{ $t['key'] }}"
                            :aria-selected="tab === '{{ $t['key'] }}'" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            :tabindex="tab === '{{ $t['key'] }}' ? 0 : -1"
                            @click="tab = '{{ $t['key'] }}'"
                            @keydown.arrow-right.prevent="$el.nextElementSibling?.click(); $el.nextElementSibling?.focus()"
                            @keydown.arrow-left.prevent="$el.previousElementSibling?.click(); $el.previousElementSibling?.focus()">
                        <x-dynamic-component :component="'lucide-'.$p['icon']" aria-hidden="true" />
                        {{ $p['name'] }}
                    </button>
                @endforeach
                <a class="ptabs-more" href="{{ route('solution', 'managed-services') }}">
                    <x-lucide-life-buoy aria-hidden="true" /> Managed Services
                </a>
            </div>

            @foreach($tabs as $t)
                @php $p = $base[$t['type']]; $page = $pages[$t['slug']]; @endphp
                <div class="ptab-panel" role="tabpanel" id="ppanel-{{ $t['key'] }}" aria-labelledby="ptab-{{ $t['key'] }}"
                     :hidden="tab !== '{{ $t['key'] }}'" @if(! $loop->first) hidden @endif>
                    <div class="ptab-copy">
                        <h3>{{ $page['headline'] }}</h3>
                        <p>{{ $p['description'] }}</p>
                        <ul class="ptab-features">
                            @foreach($p['features'] as $feature)
                                <li><x-lucide-check aria-hidden="true" />{{ $feature }}</li>
                            @endforeach
                        </ul>
                        <p class="ptab-uses"><span>Good for</span>{{ implode(' · ', $page['uses']) }}</p>
                    </div>

                    <aside class="pcard">
                        <div class="pcard-head">
                            <span class="pcard-name">{{ $p['name'] }}</span>
                            <span class="pcard-tag">Billed hourly</span>
                        </div>
                        @if($p['price'])
                            <p class="pcard-from">Starting at</p>
                            <p class="pcard-amount"><strong>${{ $p['price'] }}</strong><span>/mo</span></p>
                            <p class="pcard-note"><x-tax-note :amount="$p['price']" per="/mo" /></p>
                        @else
                            <p class="pcard-from">Pricing</p>
                            <p class="pcard-amount"><strong>Pay as you go</strong></p>
                            <p class="pcard-note">Billed by the hour, before tax</p>
                        @endif
                        <ul class="pcard-incl">
                            <li>Never more than the monthly price</li>
                            <li>1,000 GB transfer included</li>
                            <li>99.95% uptime SLA</li>
                            <li>Same price in every data centre</li>
                        </ul>
                        <a href="{{ config('lhycloud.account_url') }}" class="button button-primary button-lg pcard-buy">
                            Deploy now <x-lucide-arrow-right aria-hidden="true" />
                        </a>
                        <a href="{{ route('product', $t['slug']) }}" class="pcard-more">See {{ strtolower($p['name']) === 'public cloud' ? 'Public Cloud' : $p['name'] }} details</a>
                    </aside>
                </div>
            @endforeach
        </div>

        {{-- The full twelve-service directory lives on /pricing; the homepage keeps to the three products. --}}
        <p class="products-more">
            Also available: managed databases, Kubernetes, object and block storage, and more.
            <a href="{{ route('pricing') }}" class="text-link"><span>Every service and its price</span><x-lucide-arrow-right aria-hidden="true" /></a>
        </p>
    </div>
</section>
