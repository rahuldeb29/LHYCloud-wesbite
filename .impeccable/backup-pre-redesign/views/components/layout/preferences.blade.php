@props(['tone' => 'dark'])

{{-- Language (Google Translate) and tax-region selectors, as on lhycloud.com --}}
<div {{ $attributes->class(['preferences', 'preferences--'.$tone]) }}>

    <label class="preference">
        <x-lucide-languages aria-hidden="true" />
        <span class="sr-only">Language</span>
        <select x-data
                x-init="$el.value = window.lhyLanguage()"
                @change="window.lhySetLanguage($event.target.value)">
            @foreach(config('lhycloud.languages') as $code => $label)
                <option value="{{ $code }}">{{ $label }}</option>
            @endforeach
        </select>
    </label>

    <div class="preference preference--tax"
         x-data="{ open: false }"
         @keydown.escape.stop="open = false; $refs.trigger.focus()"
         @focusout="if (! $el.contains($event.relatedTarget)) open = false"
         @click.outside="open = false">

        <button type="button"
                x-ref="trigger"
                @click="open = ! open"
                :aria-expanded="open"
                aria-haspopup="true">
            <x-lucide-receipt-text aria-hidden="true" />
            <span>Tax:</span>
            <strong x-text="$store.tax.label">INDIA 18%</strong>
            <x-lucide-chevron-down class="chevron" aria-hidden="true" />
        </button>

        <div class="preference-menu" x-show="open" x-transition.opacity.duration.150ms x-cloak role="menu">
            @foreach(config('lhycloud.tax_regions') as $region)
                <button type="button"
                        role="menuitemradio"
                        :aria-checked="$store.tax.id === '{{ $region['id'] }}'"
                        @click="$store.tax.set('{{ $region['id'] }}'); open = false; $refs.trigger.focus()">
                    <span>{{ strtoupper($region['label']) }}</span>
                    <small>{{ $region['rate'] }}%</small>
                </button>
            @endforeach
        </div>

    </div>

</div>
