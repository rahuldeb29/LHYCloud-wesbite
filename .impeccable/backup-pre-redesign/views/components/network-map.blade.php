@php
    // Abstract dotted hemisphere with connected regions (illustrative only).
    $dots = [];
    for ($y = 18; $y <= 282; $y += 11) {
        for ($x = 28; $x <= 532; $x += 11) {
            $e = (($x - 280) / 252) ** 2 + (($y - 150) / 132) ** 2;
            if ($e > 1) continue;
            $v = sin($x / 38) + cos($y / 27) + sin(($x + $y) / 61);
            if ($v < -0.35) continue;
            $dots[] = [$x, $y, $v > 1.1 ? 'is-strong' : ''];
        }
    }
    $nodes = [[154, 106], [268, 84], [372, 150], [446, 206]];
@endphp

<svg viewBox="0 0 560 300"
     xmlns="http://www.w3.org/2000/svg"
     fill="none"
     role="img"
     aria-label="Illustrative map of LHYcloud's connected data centre regions"
     {{ $attributes->class(['network-map']) }}>

    <ellipse cx="280" cy="150" rx="258" ry="138" class="map-rim"/>
    <ellipse cx="280" cy="150" rx="150" ry="138" class="map-meridian"/>
    <ellipse cx="280" cy="150" rx="60" ry="138" class="map-meridian"/>
    <path d="M22 150H538M48 90H512M48 210H512" class="map-meridian"/>

    <g class="map-dots">
        @foreach($dots as [$x, $y, $class])
            <circle cx="{{ $x }}" cy="{{ $y }}" r="1.6" @if($class) class="{{ $class }}" @endif/>
        @endforeach
    </g>

    <g class="map-routes">
        <path d="M154 106Q206 52 268 84"/>
        <path d="M268 84Q336 86 372 150"/>
        <path d="M372 150Q420 160 446 206"/>
        <path d="M154 106Q280 250 446 206" class="is-long"/>
    </g>

    @foreach($nodes as $i => [$x, $y])
        <g class="map-node" style="--i: {{ $i }}">
            <circle cx="{{ $x }}" cy="{{ $y }}" r="14" class="map-node-pulse"/>
            <circle cx="{{ $x }}" cy="{{ $y }}" r="7" class="map-node-ring"/>
            <circle cx="{{ $x }}" cy="{{ $y }}" r="3.5" class="map-node-core"/>
        </g>
    @endforeach

</svg>
