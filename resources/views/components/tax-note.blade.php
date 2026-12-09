@props(['amount', 'per' => ''])

{{--
    The tax sub-line under a price. The price above it is always before tax; this line
    says what it comes to in the visitor's tax region (Alpine tax store), e.g. "$5.90/mo with 18% GST".
    The server renders the first region's line so the page reads correctly before Alpine starts.
--}}
@php
    $region = config('lhycloud.tax_regions')[0];
    $gross = round($amount * (100 + $region['rate'])) / 100;
    $fmt = fn ($v) => '$'.(floor($v) == $v ? (int) $v : number_format($v, 2));
    $fallback = $region['rate'] ? $fmt($gross).$per.' with '.$region['rate'].'% '.$region['tax'] : 'No tax added';
@endphp
<span {{ $attributes->class(['tax-note']) }} x-data x-text="$store.tax.note({{ $amount }}, '{{ $per }}')">{{ $fallback }}</span>
