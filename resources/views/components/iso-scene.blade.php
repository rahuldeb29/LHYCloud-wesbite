@props(['type' => 'regions'])

{{--
    Isometric scenes that stand in for photography, drawn with App\Support\Iso
    and the same face tokens as the product and solution illustrations.
      regions: four data centres in a row, each rack at the same price, on a private network
      support: a watched rack and an incident moving from alert to resolved
      api:     a terminal driving a cluster of cloud instances, one just added
    Add .iso-dark on navy regions.
--}}
@php
    use App\Support\Iso;

    /* A flat quad on the front-left face plane y = $fy. */
    $quad = fn (Iso $iso, $x1, $x2, $z1, $z2, $fy) => $iso->poly([[$x1, $fy, $z1], [$x2, $fy, $z1], [$x2, $fy, $z2], [$x1, $fy, $z2]]);

    /* Mono callout: dot on the object, horizontal leader, label. $dir is 1 (right) or -1 (left). */
    $callout = function (Iso $iso, array $at, string $text, int $dir = 1, int $len = 40) {
        [$cx, $cy] = $iso->xy(...$at);
        $end = $cx + $dir * $len;
        return '<g class="callout">'
            .'<path class="callout-line" d="M'.$cx.','.$cy.'H'.$end.'"/>'
            .'<circle class="led-dot" cx="'.$cx.'" cy="'.$cy.'" r="2.6"/>'
            .'<text class="label" x="'.($end + $dir * 6).'" y="'.($cy + 3.5).'"'.($dir < 0 ? ' text-anchor="end"' : '').'>'.e($text).'</text>'
            .'</g>';
    };

    /* Pixels dissolving off an object, rising to the right like the logo. */
    $trail = function (Iso $iso, float $x, float $y, float $z) {
        $px = [[0, 0, 0, .9, true], [1.3, -1.1, .9, .7, false], [2.4, -2.1, 1.8, .55, true], [3.3, -2.9, 2.6, .42, false]];
        $out = '<g class="pixel-trail">';
        foreach ($px as [$dx, $dy, $dz, $s, $hot]) {
            $out .= $iso->solid($x + $dx, $y + $dy, $z + $dz, $s, $s, $s, $hot ? 'orange' : 'white');
        }
        return $out.'</g>';
    };

    $labels = [
        'regions' => 'Four data centres side by side on a private network, each server rack at the same price',
        'support' => 'A monitored server rack beside a screen where an alert moves to resolved',
        'api' => 'A terminal sending commands to a cluster of cloud instances, one of them just added',
    ];
@endphp

@if($type === 'regions')
    @php
        $iso = new Iso(126, 92, 8);
        $step = 13;
        $plates = range(0, 3);
    @endphp
    <svg viewBox="0 0 520 340" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="{{ $labels['regions'] }}"
         {{ $attributes->class(['iso', 'iso-scene', 'iso-scene--regions']) }}>
        @foreach($plates as $i)
            {!! $iso->solid($i * $step, 0, 0, 9, 9, 0.5, 'plate') !!}
        @endforeach
        @foreach(array_slice($plates, 0, 3) as $i)
            {!! $iso->wire([$i * $step + 4.5, 4.5, 0.5], [($i + 1) * $step + 4.5, 4.5, 0.5], 'wire wire--flow') !!}
        @endforeach
        @foreach($plates as $i)
            @php $x = $i * $step + 2.5; @endphp
            {!! $iso->shadow($x, 2.5, 4, 4, 0.4) !!}
            @for($u = 0; $u < 3; $u++)
                {!! $iso->server($x, 2.5, 0.5 + $u * 1.7, 4, 4, 1.7, 'navy') !!}
            @endfor
            @php
                [$tx, $ty] = $iso->xy($x + 2, 4.5, 5.6);
                [$fx, $fy] = $iso->xy($i * $step + 9, 9, 0);
            @endphp
            <path class="callout-line" d="M{{ $tx }},{{ $ty }}V{{ $ty - 26 }}"/>
            <circle class="led-dot" cx="{{ $tx }}" cy="{{ $ty }}" r="2.6"/>
            <text class="label label--price" x="{{ $tx }}" y="{{ $ty - 32 }}" text-anchor="middle">$5/mo</text>
            <text class="label" x="{{ $fx }}" y="{{ $fy + 18 }}" text-anchor="middle">dc-{{ $i + 1 }}</text>
        @endforeach
        {!! $trail($iso, 3 * $step + 6.2, 2.4, 5.4) !!}
    </svg>

@elseif($type === 'support')
    @php $iso = new Iso(214, 102, 10); @endphp
    <svg viewBox="0 0 460 290" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="{{ $labels['support'] }}"
         {{ $attributes->class(['iso', 'iso-scene', 'iso-scene--support']) }}>
        {!! $iso->solid(-3, -3, 0, 22, 16, 0.6, 'plate') !!}
        {!! $iso->wire([5, 3.5, 0.6], [10, 3.8, 0.6], 'wire wire--flow') !!}

        {!! $iso->shadow(0, 1, 5, 5, 0.4) !!}
        @for($u = 0; $u < 4; $u++)
            {!! $iso->server(0, 1, 0.6 + $u * 1.8, 5, 5, 1.8, 'navy') !!}
        @endfor
        {!! $trail($iso, 4.4, 0.6, 8.2) !!}

        {{-- Monitor: an incident timeline, alert at the top, resolved at the bottom --}}
        {!! $iso->solid(12.6, 1.4, 0.6, 1.4, 1.2, 1.6, 'white') !!}
        {!! $iso->solid(8.4, 2.6, 2.0, 9.6, 0.6, 6.6, 'white') !!}
        <polygon class="screen" points="{{ $quad($iso, 8.9, 17.5, 2.5, 8.1, 3.2) }}"/>
        @php $rows = [[7.1, 'alert'], [5.6, 'work'], [4.1, 'done']]; @endphp
        @foreach($rows as [$z, $state])
            @if($state === 'alert')
                <polygon class="screen-hot" points="{{ $quad($iso, 9.7, 10.4, $z - 0.35, $z + 0.35, 3.2) }}"/>
            @elseif($state === 'work')
                <polygon style="fill:#7D90AE" points="{{ $quad($iso, 9.7, 10.4, $z - 0.35, $z + 0.35, 3.2) }}"/>
            @else
                <path class="check" d="M{{ $iso->pt(9.6, 3.2, $z) }}L{{ $iso->pt(10.0, 3.2, $z - 0.4) }}L{{ $iso->pt(10.6, 3.2, $z + 0.45) }}"/>
            @endif
            <path class="screen-line" d="{{ $iso->line([11.2, 3.2, $z], [$state === 'done' ? 16.4 : 15.0, 3.2, $z]) }}"/>
        @endforeach
        <path class="screen-line" style="opacity:.5" d="{{ $iso->line([11.2, 3.2, 3.0], [14.0, 3.2, 3.0]) }}"/>

        {{-- Desk keys in front of the monitor --}}
        {!! $iso->solid(9.4, 6.4, 0.6, 7.4, 2.6, 0.5, 'white') !!}
        @for($k = 0; $k < 5; $k++)
            <path class="vent vent--dark" d="{{ $iso->line([10.2 + $k * 1.3, 7.2, 1.1], [10.9 + $k * 1.3, 7.2, 1.1]) }}"/>
        @endfor

        {!! $callout($iso, [0, 6, 5.2], 'monitored 24/7', -1, 30) !!}
        {!! $callout($iso, [18, 3.2, 7.1], 'alert', 1, 26) !!}
        {!! $callout($iso, [18, 3.2, 4.1], 'resolved', 1, 26) !!}
    </svg>

@else
    @php
        $iso = new Iso(214, 96, 10);
        $cubes = [
            [9, 3, 2.4, 'navy'], [13, 3, 3.8, 'white'], [9, 7.5, 3.2, 'white'],
            [17, 3, 2.0, 'navy'], [13, 7.5, 2.2, 'orange'], [17, 7.5, 2.8, 'white'],
        ];
    @endphp
    <svg viewBox="0 0 460 290" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="{{ $labels['api'] }}"
         {{ $attributes->class(['iso', 'iso-scene', 'iso-scene--api']) }}>
        {!! $iso->solid(-3, -3, 0, 24, 16, 0.6, 'plate') !!}
        @foreach($cubes as [$cx, $cy])
            {!! $iso->wire([4.5, 1.2, 0.6], [$cx + 1.3, $cy + 1.3, 0.6], 'wire wire--flow') !!}
        @endforeach

        {{-- Terminal --}}
        {!! $iso->solid(0, 0, 0.6, 9, 0.6, 7.6, 'white') !!}
        <polygon class="screen" points="{{ $quad($iso, 0.5, 8.5, 1.1, 7.7, 0.6) }}"/>
        <polygon class="screen-hot" points="{{ $quad($iso, 1.2, 1.9, 6.5, 6.9, 0.6) }}"/>
        <path class="screen-line" d="{{ $iso->line([2.4, 0.6, 6.7], [7.0, 0.6, 6.7]) }}"/>
        <path class="screen-line" d="{{ $iso->line([1.2, 0.6, 5.5], [6.2, 0.6, 5.5]) }}"/>
        <path class="screen-line" d="{{ $iso->line([1.2, 0.6, 4.4], [7.6, 0.6, 4.4]) }}"/>
        <path class="screen-line" d="{{ $iso->line([1.2, 0.6, 3.3], [4.8, 0.6, 3.3]) }}"/>
        <polygon class="screen-hot" points="{{ $quad($iso, 1.2, 1.7, 1.8, 2.5, 0.6) }}"/>

        {{-- Instances, back to front --}}
        @php usort($cubes, fn ($a, $b) => ($a[0] + $a[1]) <=> ($b[0] + $b[1])); @endphp
        @foreach($cubes as [$cx, $cy, $h, $tone])
            {!! $iso->solid($cx, $cy, 0.6, 2.6, 2.6, $h, $tone) !!}
            @if($tone === 'navy')
                <path class="led" d="{{ $iso->line([$cx + 0.4, $cy + 2.6, 0.6 + $h - 0.6], [$cx + 1.0, $cy + 2.6, 0.6 + $h - 0.6]) }}"/>
            @endif
        @endforeach
        {!! $trail($iso, 15.2, 7.6, 3.0) !!}

        {!! $callout($iso, [0, 0.6, 6.0], 'openstack · k8s api', -1, 26) !!}
        {!! $callout($iso, [19.6, 10.1, 1.4], 'instances', 1, 28) !!}
    </svg>
@endif
