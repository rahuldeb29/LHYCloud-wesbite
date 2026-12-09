@props(['tone' => 'orange'])

{{--
    LHYcloud corner motif: layered diagonal ribbons, a sheared outline,
    a dashed guide line, a dotted corner field and registration marks.
    Drawn for the top-left corner; mirror it with .motif--br.
    tone="orange" on light backgrounds, tone="light" on orange backgrounds.
--}}
<svg viewBox="0 0 640 480"
     xmlns="http://www.w3.org/2000/svg"
     fill="none"
     aria-hidden="true"
     focusable="false"
     {{ $attributes->class(['motif', 'motif--'.$tone]) }}>

    {{-- corner tint + dot field --}}
    <path d="M0 0H214L0 150Z" class="motif-tint"/>
    <g class="motif-dots">
        @for($row = 0; $row < 5; $row++)
            @for($col = 0; $col < 9 - $row * 2; $col++)
                <circle cx="{{ 14 + $col * 14 }}" cy="{{ 14 + $row * 14 }}" r="1.4"/>
            @endfor
        @endfor
    </g>

    {{-- ribbons --}}
    <path d="M0 150L214 0H357L0 250Z" class="motif-ribbon"/>
    <path d="M0 262L374 0H409L0 286Z" class="motif-ribbon-2"/>
    <path d="M0 298L426 0H446L0 312Z" class="motif-ribbon-3"/>

    {{-- sheared outline + guide line --}}
    <path d="M86 352L386 142V206L86 416Z" class="motif-outline" stroke-linejoin="round"/>
    <path d="M0 430L614 0" class="motif-guide"/>

    {{-- registration marks --}}
    <g class="motif-marks">
        <path d="M500 54V70M492 62H508"/>
        <path d="M44 438V454M36 446H52"/>
        <circle cx="386" cy="142" r="3"/>
    </g>

</svg>
