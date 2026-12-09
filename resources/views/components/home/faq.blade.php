@props(['extra' => null])

{{--
    Topic FAQ. Pass extra = ['key', 'label', 'hint', 'icon', 'items'] to put a
    page's own questions first, ahead of the shared billing and account topics.
--}}
@php
    $topics = [
        'billing' => ['Billing and pricing', 'Hours, transfer and tax', 'receipt'],
        'account' => ['Your account', 'What comes free, and where', 'user-round'],
        'managed' => ['Managed Services', 'Letting our team run it', 'life-buoy'],
    ];
    $faq = collect(config('lhycloud.faq'))->groupBy(fn ($i) => $i['topic'] ?? 'billing');
    if ($extra) {
        $topics = [$extra['key'] => [$extra['label'], $extra['hint'], $extra['icon']]] + $topics;
        $faq->put($extra['key'], collect($extra['items']));
    }
    $first = array_key_first(array_filter($topics, fn ($k) => $faq->has($k), ARRAY_FILTER_USE_KEY));
@endphp
<section id="faq" class="section faq-section" aria-labelledby="faq-title">
    <div class="container faq">

        <div class="faq-intro">
            <h2 id="faq-title">Common questions.</h2>
            <p>Billing, tax and what comes free with your account.</p>

            <div class="faq-help">
                <div>
                    <h3>Still need help?</h3>
                    <p>Talk to a real person from our team.</p>
                </div>
                <div class="faq-help-actions">
                    <a href="{{ config('lhycloud.support_url') }}" class="button button-navy button-sm">Contact support</a>
                    <a href="{{ config('lhycloud.documentation_url') }}" class="text-link"><span>Read the docs</span><x-lucide-arrow-right aria-hidden="true" /></a>
                </div>
            </div>
        </div>

        <div class="faq-board" x-data="{ topic: '{{ $first }}' }">
            <div class="faq-topics" role="tablist" aria-label="Question topics">
                @foreach($topics as $key => [$label, $hint, $icon])
                    @continue(! $faq->has($key))
                    <button type="button" role="tab" class="faq-topic"
                            :aria-selected="topic === '{{ $key }}'" aria-selected="{{ $key === $first ? 'true' : 'false' }}"
                            @click="topic = '{{ $key }}'">
                        <span><strong>{{ $label }}</strong><small>{{ $hint }}</small></span>
                    </button>
                @endforeach
            </div>

            <div class="faq-panel">
                @foreach($topics as $key => [$label, $hint, $icon])
                    @continue(! $faq->has($key))
                    <div class="faq-list" role="tabpanel" aria-label="{{ $label }}" @if($key !== $first) hidden @endif :hidden="topic !== '{{ $key }}'">
                        <h3 class="faq-panel-title">{{ $label }}</h3>
                        @foreach($faq[$key] as $item)
                            <details class="faq-item" @if($loop->first) open @endif>
                                <summary>
                                    <span>{{ $item['q'] }}</span>
                                    <x-lucide-plus class="faq-toggle" aria-hidden="true" />
                                </summary>
                                <p>{{ $item['a'] }}</p>
                            </details>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
        </div>

    </div>
</section>
