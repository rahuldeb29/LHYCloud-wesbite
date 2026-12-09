
<section id="products" class="section products-section">

    <div class="container">

        <div class="section-heading split-heading">

            <div>

                <div class="eyebrow">

                    <span></span>

                    FEATURED PRODUCTS

                </div>

                <h2>

                    Flexible cloud infrastructure<br>

                    for modern workloads.

                </h2>

            </div>

            <p>

                Power your applications with flexible, scalable
                cloud infrastructure — from compute to networking.

            </p>

        </div>

        <div class="product-grid">

            @foreach(config('lhycloud.products') as $product)

                <article class="product-card">

                    <div class="product-art">

                        <x-product-illustration
                            :type="$product['type']" />

                    </div>

                    <div class="product-content">

                        <h3>
                            {{ $product['name'] }}
                        </h3>

                        <p>
                            {{ $product['description'] }}
                        </p>

                        <a href="{{ $product['url'] }}"
                           class="text-link">

                            Learn more

                            <x-lucide-arrow-right />

                        </a>

                    </div>

                </article>

            @endforeach

        </div>

    </div>

</section>
