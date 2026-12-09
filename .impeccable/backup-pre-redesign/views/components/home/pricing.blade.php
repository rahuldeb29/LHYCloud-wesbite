
<section id="pricing" class="section pricing-section">

    <div class="container pricing-grid">

        <div class="pricing-intro">

            <div class="eyebrow">

                <span></span>

                PRICING

            </div>

            <h2>

                Simple, transparent pricing.

            </h2>

            <p class="section-description">

                Flexible pricing options for different
                workloads and infrastructure requirements.

            </p>

            <a href="{{ config('lhycloud.pricing_url') }}"
               class="button button-outline-orange button-small">

                View full pricing

                <x-lucide-arrow-right />

            </a>

            <p class="tax-note" x-data>
                <x-lucide-receipt-text aria-hidden="true" />
                <span>Tax region: <strong x-text="$store.tax.label">INDIA 18%</strong></span>
            </p>


        </div>

        @foreach(config('lhycloud.products') as $product)

            <article class="pricing-card">

                <div class="pricing-card-heading">

                    <x-dynamic-component
                        :component="'lucide-'.$product['icon']" />

                    <h3>

                        {{ $product['name'] }}

                    </h3>

                </div>

                <p>

                    {{ $product['description'] }}

                </p>

                @if($product['price'])

                    <div class="product-price">

                        <small>From</small>

                        <strong>
                            {{ $product['price'] }}
                        </strong>

                    </div>

                @else

                    <a href="{{ config('lhycloud.pricing_url') }}"
                       class="text-link">

                        Explore pricing

                        <x-lucide-arrow-right />

                    </a>

                @endif

            </article>

        @endforeach

    </div>

</section>
