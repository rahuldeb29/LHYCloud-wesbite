@php
    $centres = config('lhycloud.data_centres', []);
    $legal = config('lhycloud.legal_links', []);
    $socials = config('lhycloud.social_links', []);
    $trust = [
        ['shield-check', '99.95% uptime SLA'],
        ['clock', 'Billed hourly, capped monthly'],
        ['arrow-up-down', '1,000 GB transfer per server'],
        ['globe', 'One price in every data centre'],
    ];
@endphp
<footer class="site-footer">
    <div class="container">

        <ul class="footer-trust">
            @foreach($trust as [$icon, $text])
                <li>{{ $text }}</li>
            @endforeach
        </ul>

        <div class="footer-grid">

            <div class="footer-brand">
                <a href="{{ url('/') }}" aria-label="LHYcloud home">
                    <x-brand-logo variant="on-dark" />
                </a>
                <p>Virtual private servers, public cloud and load balancers for developers, businesses and teams.</p>
                <a href="{{ config('lhycloud.account_url') }}" class="text-link">
                    <span>Open the customer portal</span>
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
            </div>

            <nav class="footer-column" aria-label="Products">
                <h3>Products</h3>
                @foreach(config('lhycloud.products') as $product)
                    <a href="{{ $product['url'] }}">{{ $product['name'] }}</a>
                @endforeach
                <a href="{{ config('lhycloud.pricing_url') }}">Pricing</a>
            </nav>

            <nav class="footer-column" aria-label="Solutions">
                <h3>Solutions</h3>
                @foreach(config('lhycloud.solutions') as $solution)
                    <a href="{{ $solution['url'] }}">{{ $solution['name'] }}</a>
                @endforeach
            </nav>

            <nav class="footer-column" aria-label="Resources">
                <h3>Resources</h3>
                @foreach(config('lhycloud.resources') as $resource)
                    <a href="{{ $resource['url'] }}">{{ $resource['name'] }}</a>
                @endforeach
            </nav>

            <nav class="footer-column" aria-label="Company">
                <h3>Company</h3>
                <a href="https://lhycloud.com/">About LHYcloud</a>
                <a href="{{ url('/') }}#infrastructure">Workload explorer</a>
                <a href="{{ config('lhycloud.account_url') }}">Customer portal</a>
                @if(config('lhycloud.support_phone'))
                    <a href="tel:{{ preg_replace('/[^+\d]/', '', config('lhycloud.support_phone')) }}">{{ config('lhycloud.support_phone') }}</a>
                @endif
            </nav>

            @if($centres)
                <nav class="footer-column" aria-label="Data centres">
                    <h3>Data centres</h3>
                    @foreach($centres as $c)
                        <a href="{{ $c['url'] ?? config('lhycloud.pricing_url') }}">{{ $c['name'] }}@isset($c['country'])<span>, {{ $c['country'] }}</span>@endisset</a>
                    @endforeach
                </nav>
            @endif

        </div>

        <div class="footer-bottom">
            <div class="footer-legal">
                <span>© {{ date('Y') }} LHY Technologies. All rights reserved.</span>
                <span>Prices in US dollars, before tax. The tax for your region is shown with each price.</span>
                @if($legal)
                    <nav aria-label="Legal">
                        @foreach($legal as $l)
                            <a href="{{ $l['url'] }}">{{ $l['name'] }}</a>
                        @endforeach
                    </nav>
                @endif
            </div>
            <div class="footer-end">
                @if($socials)
                    <nav class="footer-social" aria-label="Social">
                        @foreach($socials as $so)
                            <a href="{{ $so['url'] }}" aria-label="{{ $so['name'] }}"><x-dynamic-component :component="'lucide-'.($so['icon'] ?? 'link')" aria-hidden="true" /></a>
                        @endforeach
                    </nav>
                @endif
                <x-layout.preferences tone="dark" />
            </div>
        </div>

    </div>
</footer>
