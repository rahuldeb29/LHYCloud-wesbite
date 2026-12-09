
<div class="builder-grid">

    <div class="builder-intro">

        <div class="eyebrow">

            <span></span>

            WORKLOAD EXPLORER

        </div>

        <h2>

            Design your infrastructure.

        </h2>

        <p>

            Visualize an example architecture and explore
            resources for your workload.

        </p>

        <div class="workload-list">

            @foreach($workloads as $key => $workload)

                <button type="button"
                        wire:key="workload-{{ $key }}"
                        wire:click="selectWorkload('{{ $key }}')"
                        aria-pressed="{{ $selected === $key ? 'true' : 'false' }}"
                        @class([
                            'workload-option',
                            'active' => $selected === $key
                        ])>

                    <x-dynamic-component
                        :component="'lucide-'.$workload['icon']" />

                    {{ $workload['name'] }}

                </button>

            @endforeach

        </div>

    </div>

    <div class="architecture-panel"
         wire:loading.class="loading-panel"
         wire:target="selectWorkload">

        <svg viewBox="0 0 460 280"
             xmlns="http://www.w3.org/2000/svg"
             role="img"
             aria-label="Illustrative cloud infrastructure architecture">

            <rect x="150"
                  y="15"
                  width="160"
                  height="42"
                  rx="7"
                  fill="white"
                  stroke="#8996a5"/>

            <text x="230"
                  y="41"
                  font-size="13"
                  text-anchor="middle"
                  font-weight="600"
                  fill="#132133">

                {{ $configuration['instances'] > 1
                    ? 'Load Balancer'
                    : 'Direct Connection' }}

            </text>

            <rect x="16"
                  y="94"
                  width="428"
                  height="98"
                  rx="12"
                  fill="#f8fafc"
                  stroke="#9ca9b8"
                  stroke-dasharray="5 5"/>

            @for($i = 0; $i < $configuration['instances']; $i++)

                @php

                    $spacing = min(
                        110,
                        380 / $configuration['instances']
                    );

                    $x = 230 + (
                        $i -
                        ($configuration['instances'] - 1) / 2
                    ) * $spacing;

                @endphp

                <path d="M230 57V77H{{ $x }}V111"
                      fill="none"
                      stroke="#ff511c"
                      stroke-width="2.2"
                      stroke-linejoin="round"/>

                <circle cx="{{ $x }}"
                        cy="111"
                        r="3.5"
                        fill="#ff511c"/>

                <g transform="translate({{ $x }} 135)"
                   stroke="#8996a5">

                    <path d="M0 -20L32 -7L0 7L-32 -7Z"
                          fill="white"/>

                    <path d="M-32 -7L0 7V29L-32 15Z"
                          fill="#e7ebef"/>

                    <path d="M0 7L32 -7V15L0 29Z"
                          fill="#c5cdd7"/>

                    <path d="M-25 3L-7 11"
                          stroke="#ff511c"
                          stroke-width="4"/>

                </g>

                <path d="M{{ $x }} 165V205H230"
                      stroke="#ff511c"
                      stroke-width="2"
                      fill="none"/>

            @endfor

            <path d="M230 205V220"
                  stroke="#ff511c"
                  stroke-width="2"/>

            <ellipse cx="230"
                     cy="224"
                     rx="29"
                     ry="10"
                     fill="#ffffff"
                     stroke="#8996a5"/>

            <path d="M201 224V249
                     C201 264 259 264 259 249
                     V224"
                  fill="#e5e9ef"
                  stroke="#8996a5"/>

            <ellipse cx="230"
                     cy="224"
                     rx="29"
                     ry="10"
                     fill="#ffffff"
                     stroke="#8996a5"/>

            <path d="M201 239
                     C201 254 259 254 259 239"
                  stroke="#ff511c"
                  stroke-width="3"
                  fill="none"/>

            <text x="273"
                  y="240"
                  font-size="11"
                  fill="#132133">

                Application data

            </text>

        </svg>

        <small class="architecture-caption">

            Illustrative infrastructure architecture

        </small>

    </div>

    <div class="configuration-panel">

        <h3>Example Configuration</h3>

        <div class="config-row">

            <x-lucide-cpu />

            <div>

                <strong>CPU</strong>

                <span>{{ $configuration['cpu'] }} vCPU</span>

            </div>

        </div>

        <div class="config-row">

            <x-lucide-memory-stick />

            <div>

                <strong>RAM</strong>

                <span>{{ $configuration['ram'] }} GB</span>

            </div>

        </div>

        <div class="config-row">

            <x-lucide-hard-drive />

            <div>

                <strong>Storage</strong>

                <span>{{ $configuration['storage'] }} GB</span>

            </div>

        </div>

        <div class="config-row">

            <x-lucide-layers />

            <div>

                <strong>Instances</strong>

                <span>{{ $configuration['instances'] }}</span>

            </div>

        </div>

        <small class="config-note">

            Example resources per instance.
            Actual requirements and available plans may vary.

        </small>

        <a href="{{ config('lhycloud.pricing_url') }}"
           class="button button-outline-orange">

            Explore this setup

            <x-lucide-arrow-right />

        </a>

    </div>

</div>
