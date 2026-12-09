@php
    $reviews = config('lhycloud.reviews', []);
    $rating = config('lhycloud.reviews_rating');
    // Never invent reviews. With none configured the section is hidden; set
    // lhycloud.show_review_placeholders to true to preview the labelled slots locally.
    $placeholder = empty($reviews) && app()->isLocal() && config('lhycloud.show_review_placeholders', false);
@endphp

@if(! empty($reviews) || $placeholder)
<section id="reviews" class="section reviews-section" aria-labelledby="reviews-title">
    <div class="container">

        <div class="center-head">
            <h2 id="reviews-title">Trusted by teams who ship every day.</h2>
            <p>What customers say about running their sites and apps on LHYcloud.</p>

            @if($rating)
                <a href="{{ $rating['url'] ?? '#' }}" class="reviews-rating">
                    <span class="stars" aria-hidden="true">
                        @for($s = 0; $s < 5; $s++)<x-lucide-star />@endfor
                    </span>
                    <strong>{{ $rating['score'] }}/5</strong>
                    <span>from {{ $rating['count'] }} reviews on {{ $rating['source'] }}</span>
                </a>
            @endif
        </div>

        <div class="review-grid">
            @if($placeholder)
                @for($r = 0; $r < 3; $r++)
                    <article class="review-card review-card--placeholder">
                        <p class="placeholder-tag">Placeholder, local only</p>
                        <blockquote>Add a real, attributable customer review to <code>reviews</code> in <code>config/lhycloud.php</code>. This slot is hidden in production until you do.</blockquote>
                        <footer><span class="avatar">?</span><span><strong>Customer name</strong><small>Company · Source</small></span></footer>
                    </article>
                @endfor
            @else
                @foreach($reviews as $review)
                    <figure class="review-card">
                        <blockquote>{{ $review['quote'] }}</blockquote>
                        <figcaption>
                            <span class="avatar" aria-hidden="true">{{ mb_substr($review['name'], 0, 1) }}</span>
                            <span>
                                <strong>{{ $review['name'] }}</strong>
                                <small>{{ collect([$review['role'] ?? null, $review['source'] ?? null])->filter()->join(' · ') }}</small>
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            @endif
        </div>

    </div>
</section>
@endif
