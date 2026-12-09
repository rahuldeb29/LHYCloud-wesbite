{{-- Trust strip under every hero: the published proof numbers, one row. --}}
@php
    $rating = config('lhycloud.reviews_rating');
@endphp

<section class="trust-strip" aria-label="LHYcloud in numbers">
    <div class="container trust-inner">
        @if($rating)
            <a href="{{ $rating['url'] ?? '#' }}" class="trust-rating">
                <span class="trust-stars" aria-hidden="true">★★★★★</span>
                <span><strong>{{ $rating['score'] }}</strong> on {{ $rating['source'] }}</span>
            </a>
        @endif
        <ul class="trust-list">
            @foreach(config('lhycloud.statistics') as $stat)
                <li>
                    <span class="trust-text">
                        <strong>{{ $stat['value'] }}</strong>
                        <span>{{ $stat['label'] }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
