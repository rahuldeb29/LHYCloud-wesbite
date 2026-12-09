@php
    $statistics = config('lhycloud.statistics');
@endphp

<section id="global" class="section global-section" aria-labelledby="global-title" data-inview>
    <div class="container global-grid">

        <div class="global-copy">
            <h2 id="global-title">A resilient, global cloud foundation.</h2>
            <p>Four data centres serve customers in seven countries, and a server costs the same in every one of them.</p>

            <dl class="global-stats">
                @foreach($statistics as $statistic)
                    <div class="global-stat">
                        <dt>{{ $statistic['label'] }}</dt>
                        <dd>{{ $statistic['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <figure class="global-photo is-scene">
            <x-iso-scene type="regions" class="iso-dark" />
            <figcaption class="global-photo-badge">
                <strong>Same price in every data centre</strong>
                <span>Choose the location closest to your users. The bill does not change.</span>
            </figcaption>
        </figure>

    </div>
</section>
