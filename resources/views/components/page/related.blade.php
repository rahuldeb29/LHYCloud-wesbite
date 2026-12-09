@props(['products' => [], 'solutions' => [], 'title' => 'Works well with'])

@php
    $pages = config('lhycloud_pages');
    $items = collect($products)->map(fn ($s) => ['kind' => 'Product', 'url' => route('product', $s)] + $pages['products'][$s])
        ->merge(collect($solutions)->map(fn ($s) => ['kind' => 'Solution', 'url' => route('solution', $s)] + $pages['solutions'][$s]));
@endphp

@if($items->isNotEmpty())
<section class="section related-section" aria-labelledby="related-title">
    <div class="container">
        <div class="directory-head">
            <h2 id="related-title">{{ $title }}</h2>
            <a href="{{ route('pricing') }}" class="text-link"><span>Compare all prices</span><x-lucide-arrow-right aria-hidden="true" /></a>
        </div>
        <ul class="related-list">
            @foreach($items as $item)
                <li>
                    <a href="{{ $item['url'] }}" class="related-row">
                        <span class="related-kind">{{ $item['kind'] }}</span>
                        <strong>{{ $item['name'] }}</strong>
                        <span class="related-text">{{ $item['headline'] }}</span>
                        <span class="related-go"><x-lucide-arrow-right aria-hidden="true" /></span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
