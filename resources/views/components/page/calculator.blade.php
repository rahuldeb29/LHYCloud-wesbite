@php
    // Only services with a published monthly starting price can be estimated.
    $items = collect(config('lhycloud.pricing'))->filter(fn ($p) => $p['price'] > 0)->values()
        ->map(fn ($p, $i) => ['id' => $i, 'name' => $p['name'], 'icon' => $p['icon'], 'price' => $p['price'], 'qty' => $i === 0 ? 2 : ($p['name'] === 'Load balancers' ? 1 : 0)]);
@endphp

<section id="estimate" class="section calc-section" aria-labelledby="calc-title"
         x-data="{
            items: @js($items),
            hours: 500,
            cap: 672,
            step(i, d) { const it = this.items[i]; it.qty = Math.max(0, Math.min(20, it.qty + d)); },
            line(it) { return it.price * it.qty * Math.min(this.hours, this.cap) / this.cap; },
            get subtotal() { return this.items.reduce((s, it) => s + this.line(it), 0); },
            get uncapped() { return this.items.reduce((s, it) => s + it.price * it.qty * this.hours / this.cap, 0); },
            get saved() { return Math.max(0, this.uncapped - this.subtotal); },
            get tax() { return this.subtotal * $store.tax.region.rate / 100; },
            money(v) { return '$' + v.toFixed(2); },
         }">
    <div class="container calc">

        <div class="calc-intro">
            <h2 id="calc-title">See the monthly cap at work.</h2>
            <p>Pick services and drag the hours. Past 672 hours the meter stops, so a full month costs the monthly price and never more.</p>
            <p class="calc-fine">Estimates use starting prices and the tax region above. Your real bill depends on the sizes you choose.</p>
        </div>

        <div class="calc-panel">
            <ul class="calc-items">
                <template x-for="(it, i) in items" :key="it.id">
                    <li :class="it.qty > 0 && 'is-on'">
                        <span class="calc-name">
                            <strong x-text="it.name"></strong>
                            <small x-text="'$' + it.price + '/mo each'"></small>
                        </span>
                        <span class="calc-qty">
                            <button type="button" @click="step(i, -1)" :aria-label="'Remove one ' + it.name"><x-lucide-minus aria-hidden="true" /></button>
                            <output x-text="it.qty"></output>
                            <button type="button" @click="step(i, 1)" :aria-label="'Add one ' + it.name"><x-lucide-plus aria-hidden="true" /></button>
                        </span>
                        <span class="calc-line" x-text="money(line(it))"></span>
                    </li>
                </template>
            </ul>

            <div class="calc-hours">
                <label for="calc-hours-input">
                    <span>Hours running this month</span>
                    <output><strong x-text="hours">500</strong> h</output>
                </label>
                <input id="calc-hours-input" type="range" min="1" max="744" step="1" x-model.number="hours"
                       :style="'--p:' + (hours / 744 * 100) + '%; --c:' + (cap / 744 * 100) + '%'">
                <div class="calc-scale" aria-hidden="true"><span>1 h</span><span class="calc-cap">672 h cap</span><span>744 h</span></div>
            </div>

            <div class="calc-total">
                <div>
                    <span>Estimated monthly total</span>
                    <strong x-text="money(subtotal + tax)">$15.00</strong>
                    <small x-text="money(subtotal) + ' + ' + money(tax) + ' tax (' + $store.tax.region.rate + '%)'"></small>
                </div>
                <p class="calc-saved" x-show="saved > 0.005" x-transition.opacity>
                    The cap saves you <b x-text="money(saved)"></b> this month
                </p>
            </div>
        </div>

    </div>
</section>
