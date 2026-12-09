@php
    $solutions = config('lhycloud.solutions');
@endphp

<section id="solutions" class="section solutions-section" aria-labelledby="solutions-title">
    <div class="container">

        <div class="split-head">
            <div>
                <h2 id="solutions-title">Setups for websites, streaming and managed servers.</h2>
            </div>
            <p>Whether you run a shop, a streaming service or a team that would rather not manage servers, start from a setup made for it.</p>
        </div>

        @php $from = ['web' => 'From $5/mo', 'streaming' => 'Pay as you go', 'managed' => 'Ask our team']; @endphp
        <ul class="sol-tiles">
            @foreach($solutions as $solution)
                <li>
                    <a href="{{ $solution['url'] }}" class="sol-tile sol-tile--{{ $loop->iteration }}">
                        <span class="sol-kicker">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ $solution['name'] }}</span>
                        <strong>{{ $solution['headline'] }}</strong>
                        <span class="sol-text">{{ $solution['summary'] }}</span>
                        <span class="sol-from"><small>Starting at</small>{{ $from[$solution['type']] ?? 'See pricing' }}</span>
                        <span class="sol-art" aria-hidden="true"><x-solution-illustration :type="$solution['type']" /></span>
                        <span class="sol-link">{{ $solution['cta'] ?? 'Learn more' }} <x-lucide-arrow-right aria-hidden="true" /></span>
                    </a>
                </li>
            @endforeach
        </ul>

    </div>
</section>
