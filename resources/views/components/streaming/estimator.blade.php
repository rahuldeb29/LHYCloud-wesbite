{{-- Video streaming: estimate transfer and its cost for one event --}}
<section class="section estimator-section" aria-labelledby="estimator-title"
         x-data="{
            viewers: 5000, rate: 6, hours: 2, servers: 4,
            qualities: [ { label: '720p', rate: 3 }, { label: '1080p', rate: 6 }, { label: '4K', rate: 16 } ],
            get gb() { return this.viewers * this.rate * this.hours * 3600 / 8 / 1000; },
            get included() { return this.servers * 1000; },
            get extra() { return Math.max(0, this.gb - this.included); },
            get cost() { return this.extra * 0.01; },
            get share() { return this.gb ? Math.min(100, this.included / this.gb * 100) : 100; },
            fmt(n) { return Math.round(n).toLocaleString('en-US'); },
            money(n) { return '$' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
         }">
    <div class="container estimator">
        <div class="estimator-intro">
            <h2 id="estimator-title">What will the bandwidth cost?</h2>
            <p>Every server includes 1,000 GB of outbound transfer a month. Past that, it is $0.01 per GB. Set up your event and see where you land.</p>
            <ul class="estimator-notes">
                <li>Data = viewers × bitrate × hours</li>
                <li>Bitrates are typical values; yours may differ</li>
                <li>Transfer only, before tax. Server hours are billed separately</li>
                <li>Assumes each server’s monthly 1,000 GB is unused</li>
            </ul>
        </div>

        <div class="estimator-console">
            <div class="est-field">
                <label for="est-viewers">Concurrent viewers</label>
                <output x-text="fmt(viewers)">5,000</output>
                <input id="est-viewers" type="range" min="100" max="50000" step="100" x-model.number="viewers">
            </div>

            <div class="est-field">
                <span class="est-label" id="est-quality">Quality</span>
                <div class="est-seg" role="group" aria-labelledby="est-quality">
                    <template x-for="q in qualities" :key="q.label">
                        <button type="button" @click="rate = q.rate" :aria-pressed="rate === q.rate">
                            <b x-text="q.label"></b><small x-text="q.rate + ' Mbps'"></small>
                        </button>
                    </template>
                </div>
            </div>

            <div class="est-row">
                <div class="est-field">
                    <label for="est-hours">Event length</label>
                    <output x-text="hours + ' h'">2 h</output>
                    <input id="est-hours" type="range" min="1" max="12" step="1" x-model.number="hours">
                </div>
                <div class="est-field">
                    <span class="est-label">Origin servers</span>
                    <div class="est-stepper">
                        <button type="button" aria-label="Fewer servers" @click="servers = Math.max(1, servers - 1)" :disabled="servers <= 1">−</button>
                        <output x-text="servers" aria-live="polite">4</output>
                        <button type="button" aria-label="More servers" @click="servers = Math.min(20, servers + 1)" :disabled="servers >= 20">+</button>
                    </div>
                </div>
            </div>

            <div class="est-result">
                <div class="est-bar" aria-hidden="true">
                    <span class="est-bar-in" :style="`width: ${share}%`" style="width: 15%"></span>
                </div>
                <dl class="est-figures">
                    <div><dt>Data delivered</dt><dd x-text="fmt(gb) + ' GB'">27,000 GB</dd></div>
                    <div><dt><i class="k-in"></i>Included</dt><dd x-text="fmt(Math.min(gb, included)) + ' GB'">4,000 GB</dd></div>
                    <div><dt><i class="k-out"></i>Extra at $0.01</dt><dd x-text="fmt(extra) + ' GB'">23,000 GB</dd></div>
                </dl>
                <div class="est-total">
                    <span>Estimated transfer cost</span>
                    <strong x-text="money(cost)">$230.00</strong>
                    <small x-text="extra > 0 ? 'About ' + money(cost / viewers) + ' per viewer' : 'Covered by included transfer'">About $0.05 per viewer</small>
                </div>
            </div>
        </div>
    </div>
</section>
