<section class="cta-section" aria-labelledby="cta-title">
    <div class="container">
        <div class="final-cta">

            <div class="cta-backdrop" aria-hidden="true">
                <x-brand-motif tone="light" class="motif--br" />
            </div>

            <div class="cta-copy">
                <p class="eyebrow eyebrow--on-orange">
                    <span class="eyebrow-mark" aria-hidden="true"></span>
                    Start building
                </p>
                <h2 id="cta-title">Ready to build on LHYcloud?</h2>
                <p>
                    Deploy virtual servers, public cloud resources and load balancers
                    from a single account.
                </p>
            </div>

            <div class="cta-actions">
                <a href="{{ config('lhycloud.account_url') }}" class="button button-navy button-lg">
                    Get started
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
                <a href="{{ config('lhycloud.support_url') }}" class="button button-on-orange button-lg">
                    Talk to our team
                </a>
            </div>

        </div>
    </div>
</section>
