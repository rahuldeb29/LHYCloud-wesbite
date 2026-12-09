<section class="hero" aria-labelledby="hero-title">

    <div class="hero-backdrop" aria-hidden="true">
        <div class="hero-grid"></div>
        <x-brand-motif class="motif--tl" />
        <x-brand-motif class="motif--br" />
        <x-brand-cloud class="hero-cloud hero-cloud--left" />
        <x-brand-cloud class="hero-cloud hero-cloud--right" />
    </div>

    <div class="container hero-content">

        <p class="eyebrow eyebrow--center">
            <span class="eyebrow-mark" aria-hidden="true"></span>
            Cloud infrastructure for builders
        </p>

        <h1 id="hero-title">
            Build without limits.
            <span>Scale with confidence.</span>
        </h1>

        <p class="hero-description">
            High-performance, reliable and developer-friendly cloud infrastructure.
            Deploy your applications and scale your workloads with confidence.
        </p>

        <div class="hero-actions">
            <a href="{{ config('lhycloud.account_url') }}" class="button button-primary button-lg">
                Get started
                <x-lucide-arrow-right aria-hidden="true" />
            </a>
            <a href="#products" class="button button-secondary button-lg">
                Explore products
            </a>
        </div>

        <ul class="hero-benefits">
            <li><x-lucide-zap aria-hidden="true" /> Fast deployment</li>
            <li><x-lucide-shield-check aria-hidden="true" /> Reliable infrastructure</li>
            <li><x-lucide-code-xml aria-hidden="true" /> Developer-friendly</li>
        </ul>

    </div>

</section>
