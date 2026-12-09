
<section class="section global-section">

    <div class="container global-grid">

        <div>

            <div class="eyebrow">

                <span></span>

                GLOBAL INFRASTRUCTURE

            </div>

            <h2>

                A resilient, global<br>
                cloud foundation.

            </h2>

            <p class="section-description">

                Infrastructure designed for performance,
                availability and a great user experience.

            </p>

            <a href="{{ config('lhycloud.pricing_url') }}"
               class="button button-outline-orange button-small">

                Explore infrastructure

                <x-lucide-arrow-right />

            </a>

        </div>

        <div class="world-map">

            @if(file_exists(public_path('assets/illustrations/world-map.svg')))

                <img
                    src="{{ asset('assets/illustrations/world-map.svg') }}"
                    alt="Global infrastructure illustration"
                    loading="lazy">

            @else

                <x-network-map />

            @endif

        </div>

        <div class="network-statistics">

            @foreach(config('lhycloud.statistics') as $statistic)

                <div class="network-statistic">

                    <strong>

                        {{ $statistic['value'] }}

                    </strong>

                    <span>

                        {{ $statistic['label'] }}

                    </span>

                </div>

            @endforeach

        </div>

    </div>

</section>
