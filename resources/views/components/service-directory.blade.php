@props(['title' => 'Every LHYcloud service at a glance', 'link' => true])

<div {{ $attributes->class(['directory']) }}>
    <div class="directory-head">
        <h3>{{ $title }}</h3>
        <p class="directory-tax" x-data x-text="$store.tax.listNote">Prices before tax. India adds 18% GST.</p>
        @if($link)
            <a href="{{ config('lhycloud.pricing_url') }}" class="text-link"><span>Compare all prices</span><x-lucide-arrow-right aria-hidden="true" /></a>
        @endif
    </div>
    <div class="directory-grid">
        @foreach(config('lhycloud.directory') as $group => $items)
            <div class="directory-group">
                <p class="section-label">{{ $group }}</p>
                <ul>
                    @foreach($items as $item)
                        <li>
                            <a href="{{ $item['url'] ?? config('lhycloud.pricing_url') }}" class="directory-tile">
                                <x-dynamic-component :component="'lucide-'.$item['icon']" class="directory-icon" aria-hidden="true" />
                                <span class="directory-text">
                                    <strong>{{ $item['name'] }}</strong>
                                    <small>{{ $item['text'] }}</small>
                                </span>
                                <span class="directory-price">{{ $item['price'] }}</span>
                                <x-lucide-arrow-up-right class="directory-arrow" aria-hidden="true" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</div>
