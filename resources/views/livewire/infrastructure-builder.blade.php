@php
    use App\Support\Iso;
    use Illuminate\Support\Str;

    $n = $configuration['instances'];
    $iso = new Iso(400, 20, 10);

    $cLb = 13;      // load balancer / firewall centre (world x = y)
    $cRow = 25;     // server row centre
    $cDisk = 38.5;  // storage centre
    $step = 6.5;    // spacing along the row

    $servers = [];
    for ($i = 0; $i < $n; $i++) {
        $k = $i - ($n - 1) / 2;
        $servers[] = [$cRow + $k * $step, $cRow - $k * $step];
    }

    /* Private-network band under the server row, aligned to the row. */
    $half = max(1, $n) * $step / 2 + 2.2;
    $depth = 5.2;
    $band = $iso->poly([
        [$cRow - $half - $depth, $cRow + $half - $depth, 0],
        [$cRow + $half - $depth, $cRow - $half - $depth, 0],
        [$cRow + $half + $depth, $cRow - $half + $depth, 0],
        [$cRow - $half + $depth, $cRow + $half + $depth, 0],
    ]);

    [$lbX, $lbY] = $iso->xy($cLb, $cLb, 0);
    [$diskX, $diskY] = $iso->xy($cDisk, $cDisk, 0);
    [$rowX, $rowY] = $iso->xy($cRow, $cRow, 1.7);
    $rx = 3.6 * 10 * 1.2247;
    $ry = 3.6 * 10 * 0.7071;
    $diskH = 30;
    [$bandLabelX, $bandLabelY] = $iso->xy($cRow + $half - $depth + 1, $cRow - $half - $depth + 1, 0);

    $edge = "M{$lbX},58V".($lbY - 30);

    /* Layer rail: name and screen height of each tier. */
    $layers = [
        ['01', 'Edge', 30],
        ['02', $n > 1 ? 'Traffic' : 'Firewall', $lbY],
        ['03', 'Compute', $rowY],
        ['04', 'Storage', $diskY - $diskH / 2],
    ];

    $totals = [
        ['value' => $configuration['cpu'] * $n, 'unit' => 'vCPU', 'key' => 'tcpu'],
        ['value' => $configuration['ram'] * $n, 'unit' => 'GB memory', 'key' => 'tram'],
        ['value' => $configuration['storage'] * $n, 'unit' => 'GB storage', 'key' => 'tdisk'],
    ];
@endphp

<div class="workbench">

    <div class="workbench-bar"
         x-data="{
            sel: @js($selected),
            t: 0,
            ink() {
                this.t;
                const b = this.$refs['w_' + this.sel];
                return b ? `transform: translateX(${b.offsetLeft}px); width: ${b.offsetWidth}px` : 'opacity: 0';
            },
         }"
         x-init="document.fonts && document.fonts.ready.then(() => t++)"
         @resize.window.debounce.150ms="t++">
        <div class="workload-tabs" role="group" aria-label="Workload">
            <span class="workload-ink" aria-hidden="true" :style="ink()"></span>
            @foreach($workloads as $key => $workload)
                <button type="button"
                        wire:key="workload-{{ $key }}"
                        x-ref="w_{{ $key }}"
                        @click="sel = '{{ $key }}'; $el.closest('[data-inview]')?.classList.add('in-view')"
                        wire:click="selectWorkload('{{ $key }}')"
                        aria-pressed="{{ $selected === $key ? 'true' : 'false' }}"
                        :aria-pressed="sel === '{{ $key }}' ? 'true' : 'false'"
                        @class(['workload-tab', 'active' => $selected === $key])
                        :class="{ 'active': sel === '{{ $key }}' }">
                    <x-dynamic-component :component="'lucide-'.$workload['icon']" aria-hidden="true" />
                    {{ $workload['name'] }}
                </button>
            @endforeach
        </div>

        <div class="workbench-status" aria-hidden="true">
            <span wire:key="status-{{ $n }}" class="swap-in">Example layout, {{ $n }} {{ Str::plural('instance', $n) }}</span>
        </div>
    </div>

    <div class="workbench-body">

        <div class="topology"
             wire:loading.class="is-switching"
             wire:target="selectWorkload">

            <svg viewBox="0 0 800 470" xmlns="http://www.w3.org/2000/svg" class="iso"
                 wire:key="topology-{{ $selected }}"
                 role="img"
                 aria-label="Example architecture for {{ $configuration['name'] }}: {{ $n > 1 ? 'a load balancer in front of' : 'a cloud firewall in front of' }} {{ $n }} {{ Str::plural('server', $n) }} on a private network, sharing a storage volume">

                {{-- Layer rail --}}
                @foreach($layers as $li => [$num, $name, $ly])
                    <g class="layer e-fade" style="--d: {{ .05 + $li * .08 }}s">
                        <path class="layer-guide" d="M24,{{ $ly }}H{{ $li === 3 ? 330 : 250 }}"/>
                        <text class="layer-name" x="24" y="{{ $ly - 8 }}">{{ $name }}</text>
                    </g>
                @endforeach

                {{-- Edge --}}
                <g class="e-fade" style="--d: .1s">
                    <x-brand-cloud x="{{ $lbX - 54 }}" y="-6" width="108" height="64" :wave="false" :hot="1" />
                    <text class="label label--strong" x="{{ $lbX + 66 }}" y="30">INTERNET</text>
                    <text class="label" x="{{ $lbX + 66 }}" y="45">public traffic</text>
                </g>
                <path class="wire-base draw" pathLength="1" d="{{ $edge }}" style="--d: .2s"/>
                <path class="wire wire--flow fade-late" d="{{ $edge }}"/>

                {{-- Private network boundary --}}
                <g class="e-fade" style="--d: .35s">
                    <polygon class="net-band" points="{{ $band }}"/>
                    <text class="label label--net" x="{{ $bandLabelX + 8 }}" y="{{ $bandLabelY + 2 }}">PRIVATE NETWORK</text>
                </g>

                {{-- Wiring: base line draws in, dashed flow follows --}}
                @foreach($servers as $i => [$sx, $sy])
                    @php
                        $toServer = $iso->line([$cLb, $cLb, 0], [$sx, $sy, 0]);
                        $toDisk = $iso->line([$sx, $sy, 0], [$cDisk, $cDisk, 0]);
                    @endphp
                    <path class="wire-base draw" pathLength="1" d="{{ $toServer }}" style="--d: {{ .5 + $i * .07 }}s"/>
                    <path class="wire wire--flow fade-late" d="{{ $toServer }}"/>
                    <path class="wire-base wire-base--store draw" pathLength="1" d="{{ $toDisk }}" style="--d: {{ .85 + $i * .05 }}s"/>
                    <path class="wire wire--store fade-late" d="{{ $toDisk }}"/>
                @endforeach

                {{-- Traffic tier --}}
                <g class="e-drop" style="--d: .3s">
                    <g>
                        @if($n > 1)
                            {!! $iso->solid($cLb - 6, $cLb - 2.5, 0, 12, 5, 1.8, 'orange') !!}
                            <path class="led lb-led" style="stroke:#fff" d="{{ $iso->line([$cLb - 4, $cLb + 2.5, 0.9], [$cLb + 2, $cLb + 2.5, 0.9]) }}"/>
                        @else
                            {!! $iso->solid($cLb - 3, $cLb - 3, 0, 6, 6, 1.4, 'orange') !!}
                        @endif
                    </g>
                </g>
                <g class="e-label" style="--d: .7s">
                    @if($n > 1)
                        <text class="label label--strong" x="{{ $lbX + 92 }}" y="{{ $lbY - 10 }}">LOAD BALANCER</text>
                        <text class="label" x="{{ $lbX + 92 }}" y="{{ $lbY + 6 }}">round robin · health checks</text>
                    @else
                        <text class="label label--strong" x="{{ $lbX + 66 }}" y="{{ $lbY - 4 }}">CLOUD FIREWALL</text>
                        <text class="label" x="{{ $lbX + 66 }}" y="{{ $lbY + 12 }}">direct connection</text>
                    @endif
                </g>

                {{-- Compute tier --}}
                @foreach($servers as $i => [$sx, $sy])
                    @php [$tx, $ty] = $iso->xy($sx + 3, $sy + 3, 0); @endphp
                    <g class="e-drop" style="--d: {{ .6 + $i * .08 }}s">
                        <g class="node" style="--b: {{ $i * .6 }}s">
                            {!! $iso->shadow($sx - 3, $sy - 3, 6, 6, 0.4) !!}
                            {!! $iso->server($sx - 3, $sy - 3, 0, 6, 6, 1.7, 'navy') !!}
                            {!! $iso->server($sx - 3, $sy - 3, 1.7, 6, 6, 1.7, 'navy') !!}
                        </g>
                    </g>
                    <g class="e-label" style="--d: {{ .9 + $i * .06 }}s">
                        <text class="label label--strong" x="{{ $tx }}" y="{{ $ty + 20 }}" text-anchor="middle">VPS {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</text>
                    </g>
                @endforeach

                {{-- Storage tier --}}
                <g class="e-drop" style="--d: {{ .95 + $n * .04 }}s">
                    <g class="disk">
                        <path class="disk-body" d="M{{ $diskX - $rx }},{{ $diskY }}V{{ $diskY - $diskH }}A{{ $rx }},{{ $ry }} 0 0 1 {{ $diskX + $rx }},{{ $diskY - $diskH }}V{{ $diskY }}A{{ $rx }},{{ $ry }} 0 0 1 {{ $diskX - $rx }},{{ $diskY }}Z"/>
                        <path class="disk-band" d="M{{ $diskX - $rx }},{{ $diskY - $diskH / 2 }}A{{ $rx }},{{ $ry }} 0 0 0 {{ $diskX + $rx }},{{ $diskY - $diskH / 2 }}"/>
                        <ellipse class="disk-top" cx="{{ $diskX }}" cy="{{ $diskY - $diskH }}" rx="{{ $rx }}" ry="{{ $ry }}"/>
                        <ellipse class="disk-ring" cx="{{ $diskX }}" cy="{{ $diskY - $diskH }}" rx="{{ $rx * .45 }}" ry="{{ $ry * .45 }}"/>
                    </g>
                </g>
                <g class="e-label" style="--d: 1.15s">
                    <text class="label label--strong" x="{{ $diskX + $rx + 14 }}" y="{{ $diskY - 18 }}">STORAGE</text>
                    <text class="label" x="{{ $diskX + $rx + 14 }}" y="{{ $diskY - 2 }}">{{ $configuration['storage'] }} GB per instance</text>
                </g>

                {{-- Traffic: requests arrive from the internet and the load balancer hands
                     them to each server in turn (round robin). The server that receives one
                     lights up, then writes to storage. Hidden for reduced motion. --}}
                @php
                    $beat = 0.9;                       // seconds between requests
                    $cycle = round($n * $beat, 2);     // one full round of the pool
                    $hop = 0.55;                       // internet to load balancer
                    $run = 0.6;                        // load balancer to server
                    $write = 0.8;                      // server to storage
                    $pct = fn ($sec) => round(min(99, $sec / $cycle * 100), 2);
                    $k = "rr{$n}";
                @endphp
                <style>
                    @keyframes {{ $k }}-run { 0% { stroke-dashoffset: 0; opacity: 1; } {{ $pct($run) }}% { stroke-dashoffset: -1; opacity: 1; } {{ $pct($run) + .01 }}%, 100% { stroke-dashoffset: -1; opacity: 0; } }
                    @keyframes {{ $k }}-hit { 0%, {{ $pct($run) }}% { opacity: 0; } {{ $pct($run + .08) }}% { opacity: 1; } {{ $pct($run + .7) }}%, 100% { opacity: 0; } }
                    @keyframes {{ $k }}-write { 0%, {{ $pct($run + .15) }}% { stroke-dashoffset: 0; opacity: 0; } {{ $pct($run + .2) }}% { opacity: 1; } {{ $pct($run + .15 + $write) }}% { stroke-dashoffset: -1; opacity: 1; } {{ $pct($run + .15 + $write) + .01 }}%, 100% { stroke-dashoffset: -1; opacity: 0; } }
                </style>
                @foreach($servers as $i => [$sx, $sy])
                    @php
                        [$px, $py] = $iso->xy($cLb + ($sx - $cLb) * .42, $cLb + ($sy - $cLb) * .42, 0);
                        [$gx, $gy] = $iso->xy($sx, $sy, 0);
                        /* Requests stop where the wire meets the server box; writes leave from its far edge. */
                        $runTo = [$cLb + ($sx - $cLb) * .62, $cLb + ($sy - $cLb) * .62, 0];
                        $toServer = $iso->line([$cLb, $cLb, 0], $runTo);
                        $toDisk = $iso->line([$sx + ($cDisk - $sx) * .3, $sy + ($cDisk - $sy) * .3, 0], [$cDisk, $cDisk, 0]);
                        $at = round(1.2 + $hop + $i * $beat, 2);
                        $timing = "animation-duration: {$cycle}s; animation-delay: {$at}s;";
                    @endphp
                    <g class="e-fade" style="--d: {{ 1.1 + $i * .05 }}s">
                        <circle class="port" cx="{{ $px }}" cy="{{ $py }}" r="2.6"/>
                    </g>
                    <ellipse class="hit" cx="{{ $gx }}" cy="{{ $gy - 14 }}" rx="46" ry="26" style="animation-name: {{ $k }}-hit; {{ $timing }}"/>
                    <path class="packet packet-halo" pathLength="1" d="{{ $toServer }}" style="animation-name: {{ $k }}-run; {{ $timing }}"/>
                    <path class="packet" pathLength="1" d="{{ $toServer }}" style="animation-name: {{ $k }}-run; {{ $timing }}"/>
                    <path class="packet packet--store" pathLength="1" d="{{ $toDisk }}" style="animation-name: {{ $k }}-write; {{ $timing }}"/>
                @endforeach
                <ellipse class="hit hit--lb" cx="{{ $lbX }}" cy="{{ $lbY - 8 }}" rx="70" ry="34"/>
                <path class="packet packet-halo packet--edge" pathLength="1" d="{{ $edge }}"/>
                <path class="packet packet--edge" pathLength="1" d="{{ $edge }}"/>
            </svg>
        </div>

        <div class="readout">
            <header wire:key="readout-head-{{ $selected }}" class="swap-in">
                <h3>{{ $configuration['name'] }}</h3>
                <p class="readout-sub">{{ $configuration['summary'] }}</p>
            </header>

            <dl class="spec-grid">
                <div class="spec">
                    <dt><x-lucide-cpu aria-hidden="true" /> vCPU</dt>
                    <dd><span class="num" wire:key="cpu-{{ $configuration['cpu'] }}">{{ $configuration['cpu'] }}</span><small>per instance</small></dd>
                </div>
                <div class="spec">
                    <dt><x-lucide-memory-stick aria-hidden="true" /> Memory</dt>
                    <dd><span class="num" wire:key="ram-{{ $configuration['ram'] }}">{{ $configuration['ram'] }}</span><small>GB each</small></dd>
                </div>
                <div class="spec">
                    <dt><x-lucide-hard-drive aria-hidden="true" /> Storage</dt>
                    <dd><span class="num" wire:key="disk-{{ $configuration['storage'] }}">{{ $configuration['storage'] }}</span><small>GB each</small></dd>
                </div>
                <div class="spec">
                    <dt><x-lucide-layers aria-hidden="true" /> Instances</dt>
                    <dd><span class="num" wire:key="inst-{{ $n }}">{{ $n }}</span><small>{{ Str::plural('node', $n) }}</small></dd>
                </div>
            </dl>

            <div class="spec-total">
                <span class="spec-total-label">Across {{ $n }} {{ Str::plural('instance', $n) }}</span>
                <div class="spec-total-values">
                    @foreach($totals as $total)
                        <div>
                            <strong class="num" wire:key="{{ $total['key'] }}-{{ $total['value'] }}">{{ number_format($total['value']) }}</strong>
                            <span>{{ $total['unit'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <p class="readout-built swap-in" wire:key="built-{{ $selected }}">
                <span>Built with</span>
                {{ collect($configuration['built_with'])->join(', ', ' and ') }}
            </p>

            <div class="readout-cta">
                <a href="{{ config('lhycloud.account_url') }}" class="button button-primary button-lg">
                    Start with this setup
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
                <p class="readout-note">Example sizes, not a quote. Billed hourly, capped monthly.</p>
            </div>
        </div>

    </div>

    <div class="platform-strip">
        <div class="platform-lead">Included with every workload</div>
        @foreach(config('lhycloud.platform_facts') as $fact)
            <div class="platform-fact">
                <strong>{{ $fact['value'] }}</strong>
                <span>{{ $fact['label'] }}</span>
            </div>
        @endforeach
    </div>
</div>
