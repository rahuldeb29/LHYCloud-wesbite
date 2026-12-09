@props(['hot' => 1, 'wave' => true, 'blink' => false])

{{--
    LHYcloud pixel cloud: the logo's open cloud arc dissolving into
    squares, with the logo's swash underneath. Colours come from CSS
    custom properties (--pc-line, --pc-sq, --pc-hot, --pc-wave).
--}}
@php
    $squares = [
        [148, 28, 15], [170, 46, 11], [151, 58, 10], [186, 30, 8],
        [190, 62, 8], [172, 76, 9], [206, 50, 6], [204, 80, 5],
        [222, 66, 4], [190, 94, 4],
    ];
@endphp
<svg viewBox="0 0 240 140"
     xmlns="http://www.w3.org/2000/svg"
     aria-hidden="true"
     focusable="false"
     {{ $attributes->class(['pixel-cloud']) }}>

    <path class="pc-arc"
          d="M40 112C14 112 8 80 30 72C24 46 52 32 72 44C82 16 124 10 140 36"/>
    <path class="pc-arc"
          d="M58 66C62 56 72 52 82 56"/>

    @foreach($squares as $i => [$x, $y, $s])
        <rect x="{{ $x }}" y="{{ $y }}" width="{{ $s }}" height="{{ $s }}" rx="1"
              @class(['pc-sq', 'pc-sq--hot' => $i < $hot, 'pc-sq--blink' => $blink && $i % 2 === 1])/>
    @endforeach

    @if($wave)
        <path class="pc-wave" d="M22 124C64 108 118 134 182 114"/>
        <path class="pc-wave" d="M60 132C96 124 130 132 160 126" style="opacity:.4"/>
    @endif
</svg>
