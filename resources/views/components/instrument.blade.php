@props(['type'])

{{--
    One signature "instrument" per product or solution page: a small, live
    demonstration of what the product does. All values are illustrative and
    labelled as examples. In capture mode or with reduced motion, each one
    renders its finished state.
--}}
<figure {{ $attributes->class(['instrument', 'instrument--'.$type]) }}>

@switch($type)

    {{-- VPS: a terminal session on a fresh server --}}
    @case('vps')
        <div class="inst-bar"><i></i><i></i><i></i><span>root@web-01 — ssh</span></div>
        <div class="inst-term">
            <p style="--l:0"><b>$</b> ssh root@203.0.113.24</p>
            <p style="--l:1" class="dim">Welcome to Ubuntu 24.04 LTS</p>
            <p style="--l:2"><b>root@web-01:~#</b> lsblk -d -o NAME,SIZE,TRAN</p>
            <p style="--l:3" class="dim">nvme0n1&nbsp;&nbsp;80G&nbsp;&nbsp;nvme</p>
            <p style="--l:4"><b>root@web-01:~#</b> systemctl is-active nginx</p>
            <p style="--l:5" class="ok">active</p>
            <p style="--l:6"><b>root@web-01:~#</b> <span class="caret"></span></p>
        </div>
        <figcaption><span>Your server, your root access</span><span>Example session</span></figcaption>
        @break

    {{-- Public Cloud: add and remove instances in a project --}}
    @case('cloud')
    @case('public-cloud')
        <div x-data="{ n: 6, max: 24, set(v) { this.n = Math.max(1, Math.min(this.max, v)) } }">
            <div class="inst-head">
                <span class="inst-tag">Project · launch-week</span>
                <span class="inst-live">Billed by the hour</span>
            </div>
            <div class="inst-grid" aria-hidden="true">
                @for($i = 0; $i < 24; $i++)
                    <span :class="{{ $i }} < n && 'on'" class="{{ $i < 6 ? 'on' : '' }}" style="--i: {{ $i }}"></span>
                @endfor
            </div>
            <div class="inst-stepper">
                <button type="button" @click="set(n - 1)" aria-label="Remove an instance"><x-lucide-minus aria-hidden="true" /></button>
                <p><strong x-text="n">6</strong> <span x-text="n === 1 ? 'instance' : 'instances'">instances</span></p>
                <button type="button" @click="set(n + 1)" aria-label="Add an instance"><x-lucide-plus aria-hidden="true" /></button>
            </div>
            <figcaption><span>Create and delete on demand. Pay only for the hours each one runs.</span></figcaption>
        </div>
        @break

    {{-- Load Balancers: traffic spreads, a failing server is taken out --}}
    @case('network')
    @case('load-balancers')
        <div class="inst-head">
            <span class="inst-tag">lb-01 · round robin</span>
            <span class="inst-live">Health checks every request</span>
        </div>
        <svg class="inst-lb lb2" viewBox="0 0 360 232" aria-hidden="true">
            <defs>
                <linearGradient id="lb2-grad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#FF6A3A" /><stop offset="1" stop-color="#E8461A" />
                </linearGradient>
            </defs>

            {{-- Internet --}}
            <g class="lb2-net">
                <rect x="132" y="2" width="96" height="24" rx="12" />
                <circle cx="148" cy="14" r="5.5" />
                <path d="M142.5 14 H153.5 M148 8.5 C145 11.5 145 16.5 148 19.5 M148 8.5 C151 11.5 151 16.5 148 19.5" />
                <text x="189" y="18" class="t">INTERNET</text>
            </g>

            {{-- Wires --}}
            <path class="lb2-wire" d="M180 26 V58" />
            <path class="lb2-wire" d="M152 92 C152 124, 60 120, 60 150" />
            <path class="lb2-wire" d="M180 92 V150" />
            <path class="lb2-wire lb2-wire--fail" d="M208 92 C208 124, 300 120, 300 150" />

            {{-- Load balancer --}}
            <g class="lb2-lb">
                <rect class="lb2-lb-glow" x="104" y="52" width="152" height="46" rx="12" />
                <rect x="110" y="58" width="140" height="34" rx="9" fill="url(#lb2-grad)" />
                <text x="180" y="79" class="t t--on">LOAD BALANCER</text>
            </g>

            {{-- Servers --}}
            @foreach([['web-01', 60, 52], ['web-02', 180, 48], ['web-03', 300, 0]] as [$name, $x, $load])
                @php $down = $load === 0; @endphp
                <g @class(['lb2-srv', 'lb2-srv--down' => $down])>
                    <rect class="lb2-card" x="{{ $x - 48 }}" y="150" width="96" height="50" rx="9" />
                    @unless($down)<rect class="lb2-hit lb2-hit--{{ $loop->index }}" x="{{ $x - 48 }}" y="150" width="96" height="50" rx="9" />@endunless
                    <circle class="lb2-dot" cx="{{ $x - 34 }}" cy="167" r="3.5" />
                    <text x="{{ $x - 25 }}" y="171" class="t lb2-name">{{ $name }}</text>
                    @if($down)
                        <text x="{{ $x - 34 }}" y="189" class="t lb2-state">check failed</text>
                    @else
                        <rect class="lb2-bar" x="{{ $x - 34 }}" y="183" width="46" height="4" rx="2" />
                        <rect class="lb2-fill" x="{{ $x - 34 }}" y="183" width="{{ round(46 * $load / 100) }}" height="4" rx="2" />
                        <text x="{{ $x + 36 }}" y="188" class="t lb2-pct">{{ $load }}%</text>
                    @endif
                </g>
            @endforeach
            <text x="300" y="222" class="t t--fail">out of rotation</text>

            {{-- Requests: alternate between the healthy servers; health checks to web-03 fail --}}
            <path class="lb2-pkt lb2-pkt--in" pathLength="1" d="M180 26 V58" />
            <path class="lb2-pkt lb2-pkt--a" pathLength="1" d="M152 92 C152 124, 60 120, 60 150" />
            <path class="lb2-pkt lb2-pkt--b" pathLength="1" d="M180 92 V150" />
            <path class="lb2-pkt lb2-pkt--probe" pathLength="1" d="M208 92 C208 124, 300 120, 300 150" />
        </svg>
        <figcaption><span>Unhealthy servers stop getting traffic automatically</span><span>Example</span></figcaption>
        @break

    {{-- Web hosting: a live site in the browser, with the servers behind it --}}
    @case('web')
    @case('web-hosting')
        <div class="wh-scene" aria-hidden="true">
            <div class="wh-browser">
                <div class="wh-chrome">
                    <span class="wh-dots"><i></i><i></i><i></i></span>
                    <span class="wh-url">
                        <svg viewBox="0 0 16 16"><path d="M5 7V5a3 3 0 0 1 6 0v2M4 7h8v6H4z" /></svg>
                        <b>https://</b>yoursite.com
                    </span>
                    <span class="wh-reload"></span>
                </div>
                <div class="wh-page">
                    <div class="wh-hero">
                        <img src="{{ asset('assets/img/small-business.jpg') }}" alt=""
                             loading="{{ request()->has('capture') ? 'eager' : 'lazy' }}"
                             decoding="{{ request()->has('capture') ? 'sync' : 'async' }}" width="1400" height="934">
                        <div class="wh-nav">
                            <span class="wh-logo">yoursite</span>
                            <span class="wh-links"><span>Shop</span><span>Made to order</span><span>Journal</span></span>
                            <span class="wh-bag">Bag (2)</span>
                        </div>
                        <div class="wh-copy">
                            <small>Autumn collection</small>
                            <strong>Clothing made in our studio, shipped this week.</strong>
                            <span class="wh-cta">Shop the collection</span>
                        </div>
                    </div>
                    <ul class="wh-perks">
                        <li><b>Free returns</b><span>within 30 days</span></li>
                        <li><b>Ships in 2 days</b><span>from our studio</span></li>
                        <li><b>Secure checkout</b><span>cards and UPI</span></li>
                    </ul>
                </div>
            </div>

            <div class="wh-monitor">
                <div class="wh-mon-head">
                    <span><i class="wh-live"></i>yoursite.com</span>
                    <em>All healthy</em>
                </div>
                <div class="wh-metrics">
                    <div><small>Requests / min</small><b x-data="{ n: 1284 }" x-init="if (! document.documentElement.classList.contains('capture') && ! matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(() => n = 1180 + Math.round(Math.random() * 220), 1600)" x-text="n.toLocaleString('en-US')">1,284</b></div>
                    <div><small>Response p95</small><b>212<sub>ms</sub></b></div>
                </div>
                <svg class="wh-spark" viewBox="0 0 220 54" preserveAspectRatio="none">
                    <path class="wh-spark-area" d="M0 50 L20 46 L40 47 L60 41 L80 38 L100 33 L120 30 L140 22 L160 24 L180 16 L200 13 L220 8 V54 H0 Z" />
                    <path class="wh-spark-line" pathLength="1" d="M0 50 L20 46 L40 47 L60 41 L80 38 L100 33 L120 30 L140 22 L160 24 L180 16 L200 13 L220 8" />
                    <path class="wh-spark-mark" d="M120 4 V54" />
                </svg>
                <p class="wh-mark-note"><span></span>web-02 added behind lb-01</p>
                <ul class="wh-pool">
                    <li><i></i><b>web-01</b><span class="wh-bar" style="--w: 51%"></span><em>51%</em></li>
                    <li><i></i><b>web-02</b><span class="wh-bar" style="--w: 49%"></span><em>49%</em></li>
                </ul>
            </div>
        </div>
        <figcaption><span>Your site on a VPS, with a second one behind a load balancer as traffic grows.</span><span>Example</span></figcaption>
        @break

    {{-- Video streaming: a live player, with the origins scaling behind it --}}
    @case('streaming')
    @case('video-streaming')
        <div class="vs-scene" x-data="{
                v: 18400, s: 6,
                run() {
                    if (document.documentElement.classList.contains('capture') || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    this.v = 1200; this.s = 2;
                    const t0 = performance.now(), dur = 5200;
                    const step = (t) => {
                        const p = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - p, 3);
                        this.v = Math.round(1200 + e * 17200);
                        this.s = 2 + Math.floor(e * 4.999);
                        if (p < 1) requestAnimationFrame(step);
                    };
                    requestAnimationFrame(step);
                },
            }" x-init="setTimeout(() => run(), 600)">
            <div class="vs-player" aria-hidden="true">
                <div class="vs-frame">
                    <img class="vs-shot" src="{{ asset('assets/img/live-production.jpg') }}" alt=""
                         loading="{{ request()->has('capture') ? 'eager' : 'lazy' }}"
                         decoding="{{ request()->has('capture') ? 'sync' : 'async' }}" width="1400" height="934">
                    <span class="vs-live"><b>Live</b><span x-text="v.toLocaleString('en-US') + ' watching'">18,400 watching</span></span>
                    <span class="vs-title">Live from the venue · Camera 1</span>
                </div>
                <div class="vs-controls">
                    <span class="vs-play"></span>
                    <span class="vs-track"><i></i></span>
                    <span class="vs-edge">Live</span>
                    <span class="vs-q">1080p</span>
                </div>
            </div>
            <div class="vs-origins">
                <div class="vs-origins-head"><span>Origin servers</span><b><span x-text="s">6</span> running</b></div>
                <div class="inst-servers" aria-hidden="true">
                    @for($i = 0; $i < 8; $i++)
                        <span :class="{ on: {{ $i }} < s }" @class(['on' => $i < 6])></span>
                    @endfor
                </div>
                <p>Behind one load balancer. Remove the extra servers when the event ends.</p>
            </div>
        </div>
        <figcaption><span>Add servers for the event, remove them after. Extra transfer is $0.01/GB.</span><span>Example event</span></figcaption>
        @break

    {{-- Managed services: an incident handled by the team --}}
    @case('managed')
    @case('managed-services')
        <div class="inst-head">
            <span class="inst-tag">Incident #2041 · db-01</span>
            <span class="inst-live inst-live--ok">Resolved</span>
        </div>
        <ol class="inst-timeline">
            <li style="--l:0"><time>02:14</time><span>Disk usage alert on <b>db-01</b></span></li>
            <li style="--l:1"><time>02:16</time><span>Engineer on call picks it up</span></li>
            <li style="--l:2"><time>02:21</time><span>Volume extended, no downtime</span></li>
            <li style="--l:3" class="done"><time>02:23</time><span>Resolved and reported to you</span></li>
        </ol>
        <div class="inst-sla" aria-hidden="true"><span></span></div>
        <figcaption><span>Answered within our 15-minute incident guarantee, at any hour</span><span>Example</span></figcaption>
        @break

@endswitch

</figure>
