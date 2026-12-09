@props(['type' => 'web'])

{{-- Isometric scenes for the solutions stage (dark context). --}}
@php
    use App\Support\Iso;
    $iso = new Iso(214, 96, 10);

    /* A flat quad on the front-left face plane y = $fy. */
    $quad = fn ($x1, $x2, $z1, $z2, $fy) => $iso->poly([[$x1, $fy, $z1], [$x2, $fy, $z1], [$x2, $fy, $z2], [$x1, $fy, $z2]]);

    /* Mono callout: dot on the object, leader line, label. $dir is 1 (right) or -1 (left). */
    $callout = function (array $at, string $text, int $dir = 1, int $len = 46) use ($iso) {
        [$cx, $cy] = $iso->xy(...$at);
        $end = $cx + $dir * $len;
        return '<g class="callout">'
            .'<path class="callout-line" d="M'.$cx.','.$cy.'H'.$end.'"/>'
            .'<circle class="led-dot" cx="'.$cx.'" cy="'.$cy.'" r="2.6"/>'
            .'<text class="label" x="'.($end + $dir * 6).'" y="'.($cy + 3.5).'"'.($dir < 0 ? ' text-anchor="end"' : '').'>'.e($text).'</text>'
            .'</g>';
    };

    /* Pixels dissolving off an object, rising to the right like the logo. */
    $trail = function (float $x, float $y, float $z) use ($iso) {
        $px = [[0, 0, 0, .9, true], [1.3, -1.1, .9, .7, false], [2.4, -2.1, 1.8, .55, true], [3.3, -2.9, 2.6, .42, false]];
        $out = '<g class="pixel-trail">';
        foreach ($px as [$dx, $dy, $dz, $s, $hot]) {
            $out .= $iso->solid($x + $dx, $y + $dy, $z + $dz, $s, $s, $s, $hot ? 'orange' : 'white');
        }
        return $out.'</g>';
    };

@endphp

<svg viewBox="0 0 460 290" xmlns="http://www.w3.org/2000/svg" role="img"
     aria-label="{{ ['web' => 'A website window served from two servers', 'streaming' => 'A video screen streaming to three smaller screens', 'managed' => 'A server rack with a healthy status panel'][$type] ?? 'Illustration' }}"
     {{ $attributes->class(['iso', 'solution-scene']) }}>

    {!! $iso->solid(-3, -3, 0, 22, 16, 0.6, 'plate') !!}

    @if($type === 'web')
        {!! $iso->wire([10, 1, 0.6], [14, 8, 0.6], 'wire wire--flow') !!}
        {!! $iso->wire([4, 1, 0.6], [6, 8, 0.6], 'wire wire--flow') !!}
        <g>
            {!! $iso->solid(0, 0, 0.6, 13, 0.6, 9.4, 'white') !!}
            <polygon class="screen" points="{{ $quad(0.6, 12.4, 1.2, 8.2, 0.6) }}"/>
            @foreach([1.4, 2.2, 3.0] as $i => $dx)
                <polygon @class(['screen-hot' => $i === 0]) style="{{ $i ? 'fill:#33507A' : '' }}" points="{{ $quad($dx, $dx + 0.5, 8.6, 9.1, 0.6) }}"/>
            @endforeach
            <polygon class="screen-hot" points="{{ $quad(1.4, 6.4, 6.0, 7.0, 0.6) }}"/>
            <path class="screen-line" d="{{ $iso->line([1.4, 0.6, 5.0], [9.4, 0.6, 5.0]) }}"/>
            <path class="screen-line" d="{{ $iso->line([1.4, 0.6, 4.1], [7.6, 0.6, 4.1]) }}"/>
            <polygon style="fill:#22385A" points="{{ $quad(1.4, 5.6, 1.8, 3.3, 0.6) }}"/>
            <polygon style="fill:#22385A" points="{{ $quad(6.4, 11.6, 1.8, 3.3, 0.6) }}"/>
            {!! $trail(13.4, -0.4, 9.2) !!}
        </g>
        @foreach([[3.5, 7], [11.5, 7]] as [$sx, $sy])
            {!! $iso->shadow($sx, $sy, 5, 4, 0.4) !!}
            {!! $iso->server($sx, $sy, 0.6, 5, 4, 1.6, 'navy') !!}
            {!! $iso->server($sx, $sy, 2.2, 5, 4, 1.6, 'navy') !!}
        @endforeach
        {!! $callout([0, 0.6, 7.2], 'https', -1, 34) !!}
        {!! $callout([16.5, 9, 2.4], 'web-01 · web-02', 1, 30) !!}

    @elseif($type === 'streaming')
        @foreach([-1, 0, 1] as $k)
            @php $vx = 9 + $k * 5.2; $vy = 9.5 - $k * 5.2; @endphp
            {!! $iso->wire([7, 1, 0.6], [$vx + 1.6, $vy, 0.6], 'wire wire--flow') !!}
        @endforeach
        <g>
            {!! $iso->solid(1, 0, 0.6, 12, 0.6, 8.4, 'white') !!}
            <polygon class="screen" points="{{ $quad(1.6, 12.4, 1.2, 8.4, 0.6) }}"/>
            <polygon class="screen-hot" points="{{ $iso->poly([[5.6, 0.6, 3.0], [5.6, 0.6, 6.6], [9.2, 0.6, 4.8]]) }}"/>
            <path class="screen-line" style="stroke:#FF5821" d="{{ $iso->line([1.6, 0.6, 1.6], [7.8, 0.6, 1.6]) }}"/>
            <path class="screen-line" d="{{ $iso->line([7.8, 0.6, 1.6], [12.4, 0.6, 1.6]) }}"/>
            {!! $trail(12.6, -0.6, 8.2) !!}
        </g>
        @foreach([-1, 0, 1] as $k)
            @php $vx = 9 + $k * 5.2; $vy = 9.5 - $k * 5.2; @endphp
            {!! $iso->shadow($vx, $vy, 3.4, 0.4, 0.4) !!}
            {!! $iso->solid($vx, $vy, 0.6, 3.4, 0.4, 2.6, 'white') !!}
            <polygon class="screen" points="{{ $quad($vx + 0.3, $vx + 3.1, 0.9, 3.0, $vy + 0.4) }}"/>
            <polygon class="screen-hot" points="{{ $iso->poly([[$vx + 1.3, $vy + 0.4, 1.4], [$vx + 1.3, $vy + 0.4, 2.5], [$vx + 2.3, $vy + 0.4, 1.95]]) }}"/>
        @endforeach
        {!! $callout([1, 0.6, 7.6], 'live · origin', -1, 30) !!}
        {!! $callout([17.6, 4.7, 2.2], 'viewers', 1, 26) !!}

    @else
        {!! $iso->wire([7, 5, 0.6], [10, 4, 0.6], 'wire wire--flow') !!}
        {!! $iso->shadow(1, 1, 6, 6, 0.5) !!}
        <g>
            @for($u = 0; $u < 5; $u++)
                {!! $iso->server(1, 1, 0.6 + $u * 1.9, 6, 6, 1.9, 'navy') !!}
            @endfor
            {!! $trail(6.4, 0.2, 10.4) !!}
        </g>
        {!! $iso->solid(10, 3, 0.6, 7, 0.5, 6.2, 'white') !!}
        <polygon class="screen" points="{{ $quad(10.5, 16.5, 1.1, 6.3, 3.5) }}"/>
        <path class="check" d="M{{ $iso->pt(12.0, 3.5, 3.8) }}L{{ $iso->pt(13.2, 3.5, 2.7) }}L{{ $iso->pt(15.2, 3.5, 5.0) }}"/>
        {!! $iso->server(9.5, 8.5, 0.6, 4, 3.5, 1.5, 'white') !!}
        {!! $iso->server(14.5, 8.5, 0.6, 4, 3.5, 1.5, 'white') !!}
        {!! $callout([1, 7, 8.2], 'patched · monitored', -1, 30) !!}
        {!! $callout([17, 3.5, 5.4], 'healthy', 1, 26) !!}
    @endif
</svg>
