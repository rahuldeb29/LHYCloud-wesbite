@php
    $rows = collect(config('lhycloud.pricing'));
@endphp

{{-- Homepage pricing: the starting price list --}}
<section id="pricing" class="section receipt-section" aria-labelledby="pricing-title" x-data>
    <div class="container receipt-layout">

        <div class="receipt-intro">
            <h2 id="pricing-title">Know what you’ll pay before you deploy.</h2>
            <p>Hourly billing with a monthly cap, and the same price in every data centre. Prices in US dollars.</p>

            <div class="tax-label">
                <div class="tax-switch" role="group" aria-label="Tax region">
                    @foreach(config('lhycloud.tax_regions') as $region)
                        <button type="button"
                                :aria-pressed="$store.tax.id === '{{ $region['id'] }}'"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                @click="$store.tax.set('{{ $region['id'] }}')">
                            {{ $region['label'] }} {{ $region['rate'] }}%
                        </button>
                    @endforeach
                </div>
                <span>Tax region, remembered on this device</span>
            </div>

            <div class="receipt-actions">
                <a href="{{ route('pricing') }}" class="button button-navy">
                    Full pricing and calculator
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
            </div>
        </div>

        <figure class="receipt">
            <div class="receipt-paper">
                <header class="receipt-top">
                    <strong>Starting prices</strong>
                    <span>Per month, billed hourly</span>
                </header>
                <p class="receipt-cols" aria-hidden="true">
                    <span>Before tax</span>
                    <span :hidden="! $store.tax.region.rate" x-text="'With ' + $store.tax.region.rate + '% ' + $store.tax.region.tax">With 18% GST</span>
                </p>

                <ul class="receipt-rows">
                    @foreach($rows as $row)
                        <li>
                            @if($row['url'])
                                <a href="{{ $row['url'] }}">{{ $row['name'] }}</a>
                            @else
                                <span>{{ $row['name'] }}</span>
                            @endif
                            <i aria-hidden="true"></i>
                            @if($row['price'] > 0)
                                <b>${{ $row['price'] }}</b>
                                <small class="receipt-gross" :hidden="! $store.tax.region.rate" x-text="$store.tax.gross({{ $row['price'] }})">${{ number_format($row['price'] * 1.18, 2) }}</small>
                            @else
                                <b class="free">Free to start</b>
                                <small class="receipt-gross" :hidden="! $store.tax.region.rate" aria-hidden="true"></small>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <dl class="receipt-total">
                    <div><dt>Outbound transfer</dt><dd>1,000 GB included</dd></div>
                    <div><dt>After that</dt><dd>$0.01 / GB</dd></div>
                    <div class="cap"><dt>Most a server costs</dt><dd>its monthly price</dd></div>
                </dl>

                <p class="receipt-foot" x-text="$store.tax.listNote">Prices before tax. India adds 18% GST.</p>
            </div>
        </figure>

    </div>
</section>
