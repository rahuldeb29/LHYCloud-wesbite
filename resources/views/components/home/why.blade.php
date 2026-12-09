@php
    $stats = collect(config('lhycloud.statistics'))->keyBy('label');
    $dcs = $stats['Globally distributed data centres']['value'] ?? '4';
    $countries = $stats['Countries served']['value'] ?? '7';
    $uptime = $stats['Uptime SLA']['value'] ?? '99.95%';
@endphp

{{-- Four promises, each led by the figure that backs it --}}
<section id="why" class="section promises" aria-labelledby="why-title" data-inview>
    <div class="container">

        <div class="promises-head">
            <h2 id="why-title">Why teams run on LHYcloud.</h2>
            <p>Predictable bills, guarantees in writing and people who pick up when something breaks.</p>
        </div>

        <ol class="promise-list">

            <li class="promise">
                <p class="promise-fig">672<small>h</small></p>
                <div class="promise-copy">
                    <h3>A bill that stops itself.</h3>
                    <p>Servers are billed by the hour. After 672 hours in a month the meter stops, so a server never costs more than its monthly price.</p>
                </div>
                <div class="promise-art promise-art--meter" aria-hidden="true">
                    <div class="pm-track"><span class="pm-fill"></span><span class="pm-cap"></span></div>
                    <div class="pm-scale"><span>0 h</span><span>672 h, stop</span><span>744 h</span></div>
                </div>
            </li>

            <li class="promise">
                <p class="promise-fig">{{ rtrim($uptime, '%') }}<small>%</small></p>
                <div class="promise-copy">
                    <h3>Uptime, in writing.</h3>
                    <p>A {{ $uptime }} uptime SLA, across {{ $dcs }} data centres serving customers in {{ $countries }} countries, at the same price in each.</p>
                </div>
                <div class="promise-art promise-art--dcs" aria-hidden="true">
                    @for($i = 1; $i <= (int) $dcs; $i++)
                        <span style="--i: {{ $i }}"><i></i>DC-0{{ $i }}</span>
                    @endfor
                </div>
            </li>

            <li class="promise">
                <p class="promise-fig">15<small>min</small></p>
                <div class="promise-copy">
                    <h3>People who pick up.</h3>
                    <p>With Managed Services our engineers set up, patch and watch your servers, and respond to incidents within 15 minutes, any hour.</p>
                    <a href="{{ route('solution', 'managed-services') }}" class="text-link"><span>About Managed Services</span><x-lucide-arrow-right aria-hidden="true" /></a>
                </div>
                <div class="promise-art promise-art--log" aria-hidden="true">
                    <p><b>02:14</b> alert on db-01</p>
                    <p><b>02:16</b> engineer on it</p>
                    <p><b>02:23</b> resolved <i></i></p>
                    <small>Example</small>
                </div>
            </li>

            <li class="promise">
                <p class="promise-fig"><small>$</small>0</p>
                <div class="promise-copy">
                    <h3>The extras are free.</h3>
                    <p>Every account gets the parts most clouds charge for, at no cost.</p>
                </div>
                <ul class="promise-art promise-art--free" aria-label="Free with every account">
                    @foreach(config('lhycloud.platform_benefits') as $benefit)
                        <li>{{ $benefit }}</li>
                    @endforeach
                </ul>
            </li>

        </ol>
    </div>
</section>
