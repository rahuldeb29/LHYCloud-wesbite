
@props(['type' => 'vps'])

<svg viewBox="0 0 240 180"
     xmlns="http://www.w3.org/2000/svg"
     fill="none"
     class="product-svg"
     aria-hidden="true">

    <ellipse cx="120"
             cy="153"
             rx="73"
             ry="17"
             fill="#ff511c"
             opacity=".07"/>

    <path d="M120 112L208 143L120 174L32 143Z"
          fill="#fff0e9"
          stroke="#ffdfcf"/>

    @if($type === 'vps')

        @foreach([85, 55, 25] as $y)

            <g transform="translate(0 {{ $y }})">

                <path d="M120 0L180 25L120 51L60 25Z"
                      fill="#ffffff"
                      stroke="#8794a3"
                      stroke-width="1.4"
                      stroke-linejoin="round"/>

                <path d="M60 25L120 51V72L60 46Z"
                      fill="#e5e9ef"
                      stroke="#8794a3"
                      stroke-width="1.4"
                      stroke-linejoin="round"/>

                <path d="M120 51L180 25V46L120 72Z"
                      fill="#c5cdd7"
                      stroke="#8794a3"
                      stroke-width="1.4"
                      stroke-linejoin="round"/>

                <path d="M69 34L101 48V56L69 42Z"
                      fill="#ff511c"/>

                <circle cx="110"
                        cy="55"
                        r="2.5"
                        fill="#ff511c"/>

                <path d="M130 55L170 38"
                      stroke="#8a96a5"
                      stroke-width="1.5"/>

            </g>

        @endforeach

    @elseif($type === 'cloud')

        <path d="M120 87L188 113L120 141L52 113Z"
              fill="white"
              stroke="#8794a3"
              stroke-width="1.3"/>

        <path d="M52 113L120 141V157L52 129Z"
              fill="#ff511c"/>

        <path d="M120 141L188 113V129L120 157Z"
              fill="#df4214"/>

        <path d="M120 70L188 96L120 124L52 96Z"
              fill="#ffffff"
              stroke="#8794a3"
              stroke-width="1.3"/>

        <path d="M52 96L120 124V138L52 110Z"
              fill="#e7ebef"
              stroke="#8794a3"/>

        <path d="M120 124L188 96V110L120 138Z"
              fill="#c6ced8"
              stroke="#8794a3"/>

        <path d="M79 96
                 C53 90 56 60 81 55
                 C87 30 119 23 136 47
                 C158 43 177 62 172 81
                 C165 105 115 112 79 96Z"
              fill="#cdd5de"
              stroke="#8794a3"/>

        <path d="M71 87
                 C46 81 49 51 74 47
                 C80 21 112 14 129 39
                 C151 35 170 54 165 73
                 C157 97 107 104 71 87Z"
              fill="#fff"
              stroke="#8794a3"
              stroke-width="1.5"/>

    @elseif($type === 'network')

        <g stroke="#ff511c"
           stroke-width="2"
           stroke-linejoin="round">

            <path d="M120 67V96H45V123"/>

            <path d="M120 96V123"/>

            <path d="M120 96H195V123"/>

        </g>

        @foreach([45, 120, 195] as $x)

            <g transform="translate({{ $x }} 122)"
               stroke="#8794a3">

                <path d="M0 -15L25 -5L0 6L-25 -5Z"
                      fill="#ffffff"/>

                <path d="M-25 -5L0 6V28L-25 17Z"
                      fill="#e7ebef"/>

                <path d="M0 6L25 -5V17L0 28Z"
                      fill="#c6ced8"/>

            </g>

        @endforeach

        <path d="M120 15L180 39L120 65L60 39Z"
              fill="#fff"
              stroke="#8794a3"
              stroke-width="1.4"/>

        <path d="M60 39L120 65V80L60 54Z"
              fill="#e7ebef"
              stroke="#8794a3"/>

        <path d="M120 65L180 39V54L120 80Z"
              fill="#c6ced8"
              stroke="#8794a3"/>

        <g stroke="#ff511c" stroke-width="2">

            <path d="M120 40V25M120 40L97 48M120 40L143 48"/>

            <circle cx="120" cy="25" r="4" fill="white"/>

            <circle cx="97" cy="48" r="4" fill="white"/>

            <circle cx="143" cy="48" r="4" fill="white"/>

            <circle cx="120" cy="40" r="5" fill="#ff511c"/>

        </g>

    @endif

</svg>
