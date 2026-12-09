@props(['pixels' => false, 'flip' => false, 'float' => false])

{{--
    Solid white cumulus for the orange hero. By default it is flat along its
    base so it can sit on the hero's bottom edge and merge into the page below;
    with float, the base is rounded for clouds drifting in open sky.
    With pixels, the right shoulder dissolves into squares like the logo.
--}}
<svg viewBox="0 0 420 200"
     xmlns="http://www.w3.org/2000/svg"
     aria-hidden="true"
     focusable="false"
     preserveAspectRatio="xMidYMax meet"
     {{ $attributes->class(['sky-cloud', 'sky-cloud--flip' => $flip]) }}>
    <g class="sky-cloud-body">
        <circle cx="96" cy="150" r="58"/>
        <circle cx="176" cy="104" r="80"/>
        <circle cx="262" cy="128" r="66"/>
        <circle cx="326" cy="164" r="44"/>
        @if($float)
            <ellipse cx="206" cy="168" rx="150" ry="30"/>
        @else
            <rect x="38" y="150" width="332" height="50"/>
        @endif
    </g>
    @if($pixels)
        <g class="sky-cloud-pixels">
            <rect x="318" y="92" width="16" height="16" rx="1.5"/>
            <rect x="344" y="74" width="12" height="12" rx="1.5" opacity=".85"/>
            <rect x="340" y="112" width="10" height="10" rx="1.5" opacity=".7"/>
            <rect x="366" y="96" width="8" height="8" rx="1" opacity=".55"/>
            <rect x="380" y="70" width="6" height="6" rx="1" opacity=".4"/>
            <rect x="392" y="104" width="5" height="5" rx="1" opacity=".3"/>
        </g>
    @endif
</svg>
