<footer class="site-footer">
    <div class="container">

        <div class="footer-grid">

            <div class="footer-brand">
                <a href="{{ url('/') }}" class="footer-logo" aria-label="LHYcloud home">
                    <x-brand-logo variant="on-dark" />
                </a>
                <p>Flexible cloud infrastructure for developers, businesses and teams.</p>
                <a href="{{ config('lhycloud.account_url') }}" class="text-link text-link--on-dark">
                    Open the customer portal
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
            </div>

            <nav class="footer-column" aria-label="Products">
                <h3>Products</h3>
                @foreach(config('lhycloud.products') as $product)
                    <a href="{{ $product['url'] }}">{{ $product['name'] }}</a>
                @endforeach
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
                <a href="{{ config('lhycloud.pricing_url') }}">Pricing</a>
                <a href="{{ url('/') }}#infrastructure">Workload Explorer</a>
                <a href="{{ config('lhycloud.account_url') }}">Customer Portal</a>
            </nav>

        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} LHYcloud. All rights reserved.</span>
            <x-layout.preferences tone="dark" />
        </div>

    </div>
</footer>
