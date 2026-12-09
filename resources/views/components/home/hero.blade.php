@php
    $managed = collect(config('lhycloud.solutions'))->firstWhere('type', 'managed');
@endphp

<section class="hero" aria-labelledby="hero-title">

    {{-- The logo's cloud, line-drawn in white and breaking into squares, parked at the outer edges. --}}
    <div class="hero-sky" aria-hidden="true">
        <x-brand-cloud class="sky-pc sky-pc--a" :hot="2" blink />
        <x-brand-cloud class="sky-pc sky-pc--b" :hot="1" :wave="false" blink />
        <x-brand-cloud class="sky-pc sky-pc--c" :hot="0" :wave="false" />
    </div>

    <div class="container hero-content">

        @if($managed)
            <a href="{{ $managed['url'] }}" class="hero-announce">
                <span class="hero-announce-tag">Managed Services</span>
                <span>Let our team run your servers for you</span>
                <x-lucide-arrow-right aria-hidden="true" />
            </a>
        @endif

        <h1 id="hero-title">
            <span>Billed by the hour.</span>
            <span class="accent">Never more than the month.</span>
        </h1>

        <p class="hero-description">
            Virtual private servers, public cloud and load balancers from one account,
            at one price in every data centre, with a team that can run it for you.
        </p>

        <div class="hero-actions">
            <a href="{{ config('lhycloud.account_url') }}" class="button button-navy button-lg">
                Get started
                <x-lucide-arrow-right aria-hidden="true" />
            </a>
            <a href="#pricing" class="button button-white button-lg">
                See pricing
            </a>
        </div>

        {{--
            Billing meter: a month on an example $5 server. Hours keep running past the
            672-hour cap while the bill stops, which is the whole pricing model in one object.
        --}}
        <figure class="hero-meter"
                x-data="{
                    h: 744, month: 744, cap: 672, price: 5, running: false,
                    get cost() { return (Math.min(this.h, this.cap) * this.price / this.cap).toFixed(2) },
                    get capped() { return this.h >= this.cap },
                    get billedPct() { return Math.min(this.h, this.cap) / this.month * 100 },
                    get freePct() { return Math.max(0, this.h - this.cap) / this.month * 100 },
                    run() {
                        if (document.documentElement.classList.contains('capture') || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                        this.running = true;
                        this.h = 0;
                        const t0 = performance.now(), dur = 7000;
                        const step = (t) => {
                            const p = Math.min(1, (t - t0) / dur);
                            this.h = Math.round(this.month * (1 - Math.pow(1 - p, 2.4)));
                            if (p < 1) requestAnimationFrame(step); else this.running = false;
                        };
                        requestAnimationFrame(step);
                    },
                }"
                x-init="setTimeout(() => run(), 600)">
            <div class="meter-head">
                <span class="meter-server"><i aria-hidden="true"></i>web-01</span>
                <span class="meter-kind">Virtual Private Server · $5/mo plan</span>
                <span class="meter-status" :class="capped && 'is-capped'" x-text="capped ? 'Capped: the rest is free' : 'Billing hourly'">Capped: the rest is free</span>
            </div>

            <dl class="meter-stats">
                <div>
                    <dt>Hours run</dt>
                    <dd><span x-text="h">744</span><small> of 744 h</small></dd>
                </div>
                <div>
                    <dt>Billed so far</dt>
                    <dd :class="capped && 'is-frozen'" class="is-frozen">$<span x-text="cost">5.00</span></dd>
                </div>
                <div>
                    <dt>Most you'll pay</dt>
                    <dd>$5.00</dd>
                </div>
            </dl>

            <div class="meter-track" aria-hidden="true">
                <span class="meter-fill" :style="'width:' + billedPct + '%'" style="width: 90.32%"></span>
                <span class="meter-free" :style="'left:' + billedPct + '%; width:' + freePct + '%'" style="left: 90.32%; width: 9.68%"></span>
                <span class="meter-cap" style="left: 90.32%"></span>
            </div>
            <div class="meter-scale" aria-hidden="true">
                <span>1st</span>
                <span class="meter-scale-cap">672 h<span class="cap-more"> · bill stops</span></span>
                <span>31st</span>
            </div>

            <figcaption>
                <span>Example server over a 31-day month. You pay for the hours it runs, never more than the monthly price.</span>
                <button type="button" class="meter-replay" x-on:click="run()" :disabled="running">
                    <x-lucide-rotate-ccw aria-hidden="true" />
                    Replay
                </button>
            </figcaption>
        </figure>


    </div>

    <x-pixel-edge class="pixel-edge--hero" />

</section>
