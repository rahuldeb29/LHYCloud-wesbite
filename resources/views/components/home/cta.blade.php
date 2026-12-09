<section class="cta-section" aria-labelledby="cta-title">
    <x-brand-cloud class="cta-cloud cta-cloud--a" :hot="2" />
    <x-brand-cloud class="cta-cloud cta-cloud--b" :hot="0" :wave="false" />

    <div class="container cta-inner">
        <h2 id="cta-title">Start a $5 server.</h2>
        <div class="cta-side">
            <p>Billed from its first hour, and the bill stops at 672 hours, so it never costs more than $5 a month. Or tell our team what you run and they will set it up.</p>
            <div class="cta-actions">
                <a href="{{ config('lhycloud.account_url') }}" class="button button-primary button-lg">
                    Get started
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
                <a href="{{ config('lhycloud.support_url') }}" class="button button-outline-dark button-lg">
                    Talk to our team
                </a>
            </div>
        </div>
    </div>
</section>
