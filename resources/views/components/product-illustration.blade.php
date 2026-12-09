@props(['type' => 'vps'])

{{--
    Isometric product scenes, drawn with App\Support\Iso (chassis, soft
    shadows and label chips; paint comes from <x-iso-defs>). Each one plays
    the product's single moment once it scrolls into view:
      vps     your slice lifts out of a shared physical host, then gains a unit
      cloud   instances switch off and on inside one project
      network traffic flows to three servers; one fails a health check and drops out
    With reduced motion, or in ?capture mode, each shows its finished frame.
--}}
@php
    use App\Support\Iso;
@endphp

@if($type === 'vps')
    @php
        $u = 15;
        $iso = new Iso(250, 112, $u);
        $z0 = 0.5;
        $hostH = 1.3;
        $top = $z0 + 2 * $hostH;
        $lift = 3.4;
        $sw = 3.6; $sy = 0.3; $sd = 7.4; $sh = 1.4;
        $mine = 8.1;
        [$tx, $ty] = $iso->xy($mine + $sw, $sy + $sd / 2, $top + $lift + $sh / 2);
        [$hx, $hy] = $iso->xy(0, 8, $z0 + $hostH);
        [$gx, $gy] = $iso->xy($mine + $sw, $sy + $sd / 2, $top + $lift + $sh + 0.5);
    @endphp
    <svg viewBox="-42 28 633 293" xmlns="http://www.w3.org/2000/svg" role="img" data-inview
         aria-label="A physical server shared by three virtual machines. Yours lifts out of it, with its own resources, and gains another unit as it grows."
         {{ $attributes->class(['iso', 'iso-pro', 'iso-anim', 'iso-vps']) }}>

        {!! $iso->solid(-3, -3, 0, 18, 14, $z0, 'plate') !!}
        @for($g = 1; $g < 9; $g++)
            <path class="grid-line" d="{{ $iso->line([-3 + $g * 2, -3, $z0], [-3 + $g * 2, 11, $z0]) }}"/>
        @endfor
        @for($g = 1; $g < 7; $g++)
            <path class="grid-line" d="{{ $iso->line([-3, -3 + $g * 2, $z0], [15, -3 + $g * 2, $z0]) }}"/>
        @endfor
        {!! $iso->softShadow(0, 0, 12, 8, $z0, 0.6) !!}

        {{-- the physical host: a 2U pair of chassis --}}
        {!! $iso->chassis(0, 0, $z0, 12, 8, $hostH, 'white', 'on') !!}
        {!! $iso->chassis(0, 0, $z0 + $hostH, 12, 8, $hostH, 'white', 'on') !!}

        {{-- the other tenants --}}
        @foreach([0.3, 4.2] as $x)
            {!! $iso->softShadow($x, $sy, $sw, $sd, $top, 0.15, 'soft-shadow soft-shadow--tight') !!}
            {!! $iso->chassis($x, $sy, $top, $sw, $sd, $sh, 'navy', 'idle') !!}
        @endforeach

        {{-- the bay your slice leaves, the shadow it casts and its lift guides --}}
        <polygon class="bay" points="{{ $iso->poly([[$mine, $sy, $top], [$mine + $sw, $sy, $top], [$mine + $sw, $sy + $sd, $top], [$mine, $sy + $sd, $top]]) }}"/>
        {!! $iso->softShadow($mine, $sy, $sw, $sd, $top, 0.2, 'soft-shadow soft-shadow--float vps-cast') !!}
        <g class="vps-guides">
            @foreach([[$mine, $sy + $sd], [$mine + $sw, $sy + $sd], [$mine + $sw, $sy]] as [$gx0, $gy0])
                <path class="guide" d="{{ $iso->line([$gx0, $gy0, $top], [$gx0, $gy0, $top + $lift]) }}"/>
            @endforeach
        </g>

        <g class="vps-slice" style="--lift: {{ $lift * $u }}px">
            {!! $iso->chassis($mine, $sy, $top + $lift, $sw, $sd, $sh, 'orange', 'on') !!}
            <g class="vps-grow">
                {!! $iso->chassis($mine, $sy, $top + $lift + $sh, $sw, $sd, 1.0, 'white', 'on') !!}
            </g>
        </g>

        <g class="vps-tag">
            {!! $iso->leader($tx, $ty, 'h46') !!}
            {!! $iso->chip($tx + 46, $ty, 'vps-01 · yours alone', 'own vCPU, memory, NVMe') !!}
        </g>
        <g class="vps-grow-tag">
            {!! $iso->leader($gx, $gy, 'v-44h30') !!}
            {!! $iso->chip($gx + 30, $gy - 44, 'resized: +1 unit', null) !!}
        </g>
        {!! $iso->leader($hx, $hy, 'h-40') !!}
        {!! $iso->chip($hx - 40, $hy, 'physical host', 'shared hardware', 'end', 'muted') !!}
    </svg>

@elseif($type === 'cloud')
    @php
        $u = 14;
        $iso = new Iso(232, 92, $u);
        $z0 = 0.5;
        $s = 2.8;
        /* a 3 x 3 project; [x, y, height, tone, cycle delay in s] */
        $cubes = [
            [0, 0, 2.4, 'white', -1.0], [4, 0, 4.0, 'navy', -6.5], [8, 0, 1.8, 'white', -3.2],
            [0, 4, 3.2, 'navy', -8.4], [4, 4, 2.0, 'orange', -0.3], [8, 4, 4.8, 'white', -4.6],
            [0, 8, 1.6, 'white', -5.8], [4, 8, 2.8, 'white', -2.1], [8, 8, 2.2, 'navy', -7.3],
        ];
        usort($cubes, fn ($a, $b) => ($a[0] + $a[1]) <=> ($b[0] + $b[1]));
        [$px, $py] = $iso->xy(11.4, 11.4, $z0);
        [$cx, $cy] = $iso->xy(8 + $s, 4 + $s / 2, $z0 + 3.2);
    @endphp
    <svg viewBox="43 37 532 284" xmlns="http://www.w3.org/2000/svg" role="img" data-inview
         aria-label="A project of nine cloud instances of different sizes. Instances switch on and off as demand changes, and only running hours are billed."
         {{ $attributes->class(['iso', 'iso-pro', 'iso-anim', 'iso-cloud']) }}>
        {!! $iso->solid(-1.6, -1.6, 0, 14.4, 14.4, $z0, 'plate') !!}
        <polygon class="project" points="{{ $iso->poly([[-0.6, -0.6, $z0], [11.4, -0.6, $z0], [11.4, 11.4, $z0], [-0.6, 11.4, $z0]]) }}"/>
        @foreach($cubes as [$x, $y, $h, $tone, $delay])
            <polygon class="slot" points="{{ $iso->poly([[$x, $y, $z0], [$x + $s, $y, $z0], [$x + $s, $y + $s, $z0], [$x, $y + $s, $z0]]) }}"/>
        @endforeach
        @foreach($cubes as [$x, $y, $h, $tone, $delay])
            <g class="inst" style="animation-delay: {{ $delay }}s">
                {!! $iso->softShadow($x, $y, $s, $s, $z0, 0.25, 'soft-shadow soft-shadow--tight') !!}
                {!! $iso->chassis($x, $y, $z0, $s, $s, $h, $tone, $tone === 'orange' ? 'on' : 'idle') !!}
            </g>
        @endforeach
        {!! $iso->leader($px, $py, 'v22') !!}
        {!! $iso->chip($px, $py + 42, 'project: web', 'one bill per project', 'middle', 'muted') !!}
        {!! $iso->leader($cx, $cy, 'h96') !!}
        {!! $iso->chip($cx + 96, $cy, 'on demand', 'billed while running') !!}
    </svg>

@else
    @php
        $u = 15;
        $iso = new Iso(250, 76, $u);
        $z0 = 0.5;
        $lb = [0.5, 5.5, 4.5, 5, 1.2];                 // x, y, w, d, h
        $servers = [[13, 0], [13, 6.5], [13, 13]];
        $from = [$lb[0] + $lb[2], $lb[1] + $lb[3] / 2, $z0];
        $paths = [];
        foreach ($servers as $i => [$sx, $sy]) {
            $paths[$i] = $iso->line($from, [$sx, $sy + 2, $z0]);
        }
        $inPath = $iso->line([-4, 8, $z0], [$lb[0], $lb[1] + $lb[3] / 2, $z0]);
        [$lbx, $lby] = $iso->xy($lb[0] + $lb[2] / 2, $lb[1], $z0 + $lb[4]);
        [$fx, $fy] = $iso->xy(17, 8.5, $z0 + 1.6);
        [$ix, $iy] = $iso->xy(-4, 8, $z0);
    @endphp
    <svg viewBox="-50 6 651 354" xmlns="http://www.w3.org/2000/svg" role="img" data-inview
         aria-label="A load balancer sending traffic to three servers. When one server fails its health check, traffic goes only to the other two until it recovers."
         {{ $attributes->class(['iso', 'iso-pro', 'iso-anim', 'iso-lb']) }}>
        {!! $iso->solid(-5, -1.5, 0, 24, 18.5, $z0, 'plate') !!}

        <path class="wire wire--flow" d="{{ $inPath }}"/>
        @foreach($paths as $i => $d)
            <path @class(['wire', 'wire--flow', 'lb-route', 'lb-route--sick' => $i === 1]) d="{{ $d }}"/>
        @endforeach

        {{-- packets: small squares riding the wires --}}
        @foreach([0, 1, 2] as $k)
            <rect class="pkt pkt--in" width="6" height="6" x="-3" y="-3" rx="1" style="offset-path: path('{{ $inPath }}'); animation-delay: {{ $k * -0.4 }}s"/>
        @endforeach
        @foreach($paths as $i => $d)
            <g @class(['lb-gate' => $i === 1])>
                @foreach([0, 1] as $k)
                    <rect class="pkt" width="6" height="6" x="-3" y="-3" rx="1"
                          style="offset-path: path('{{ $d }}'); animation-delay: {{ $i * -0.45 + $k * -0.9 }}s"/>
                @endforeach
            </g>
        @endforeach

        {{-- the load balancer --}}
        {!! $iso->softShadow($lb[0], $lb[1], $lb[2], $lb[3], $z0, 0.4) !!}
        {!! $iso->chassis($lb[0], $lb[1], $z0, $lb[2], $lb[3], $lb[4], 'orange', 'on') !!}

        {{-- three servers, 2U each --}}
        @foreach($servers as $i => [$sx, $sy])
            {!! $iso->softShadow($sx, $sy, 4, 4, $z0, 0.4) !!}
            <g @class(['lb-node', 'lb-node--sick' => $i === 1])>
                {!! $iso->chassis($sx, $sy, $z0, 4, 4, 1.2, 'white', $i === 1 ? 'idle' : 'on') !!}
                {!! $iso->chassis($sx, $sy, $z0 + 1.2, 4, 4, 1.2, 'white', $i === 1 ? 'idle' : 'on') !!}
            </g>
        @endforeach

        {!! $iso->leader($lbx, $lby, 'v-34') !!}
        {!! $iso->chip($lbx, $lby - 54, 'load balancer', 'TLS · health checks', 'middle') !!}
        {!! $iso->chip($ix - 10, $iy, 'traffic in', null, 'end', 'muted') !!}
        <g class="lb-alert">
            {!! $iso->leader($fx, $fy, 'l24,24h22') !!}
            {!! $iso->chip($fx + 46, $fy + 24, 'web-02 · check failed', 'out of rotation', 'start', 'alert') !!}
        </g>
    </svg>
@endif
