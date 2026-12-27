<svg viewBox="0 0 920 780" xmlns="http://www.w3.org/2000/svg" fill="none">
    <defs>
        <linearGradient id="dawn" x2="0" y2="1">
            <stop stop-color="#fff4bf"/><stop offset="1" stop-color="#ffa11e"/>
        </linearGradient>
        <linearGradient id="sand" x2="0" y2="1">
            <stop stop-color="#ffac6e"/><stop offset=".62" stop-color="#da5738"/><stop offset="1" stop-color="#541c27"/>
        </linearGradient>
        <g id="window">
            <path d="M-18 0v-30q-2-11 18-23 20 12 18 23V0z" fill="#9f3830" stroke="#ffba83" stroke-width="2"/>
            <path d="M-11-4v-23q0-9 11-15 11 6 11 15v23Z" fill="#401a25"/>
            <path d="M0-38v34M-10-23h20M-22 0h44l-5 6h-34z" stroke="#ff9c60" stroke-width="3"/>
            <path d="M-21-46q13 0 21-15 8 15 21 15l-3 6-18-10-18 10Z" fill="#ffda9a"/>
        </g>
        <g id="tower">
            <path d="M-31 0v-84H31V0" fill="#bf4933" stroke="#ffa56b" stroke-width="3"/>
            <use href="#window" y="-9"/>
            <path d="M-39-84h78l-6 9h-66zM-31-87Q-39-111 0-132Q39-111 31-87Z" fill="#ffb16d" stroke="#702026" stroke-width="2"/>
            <path d="M0-132q-22 21-16 45M0-132q22 21 16 45M0-131v43" stroke="#c7422b" stroke-width="3"/>
            <path d="M0-154v22" stroke="#ffc47c" stroke-width="4"/><circle cy="-139" r="6" fill="#ffd983"/>
        </g>
    </defs>
    <g class="daybreak">
        <circle cx="522" cy="381" r="244" fill="url(#dawn)"/>
        <circle cx="522" cy="381" r="267" stroke="#ffcb7e" opacity=".65"/>
        <circle cx="522" cy="381" r="294" stroke="#ffcb7e" stroke-dasharray="1 10" stroke-width="4" opacity=".65"/>
    </g>
    <g class="ridge">
        <path fill="#a44529" d="M0 550L112 442 194 459 330 370 387 391 488 334 573 402 720 335 780 377 890 310 940 314V800H0Z"/>
        <path fill="#65232a" d="M0 509L114 486 235 523 368 430 552 516 693 392 752 415 892 360 940 381V800H0Z"/>
        <path stroke="#331a23" stroke-width="5" d="M247 314q17-9 25 4 0-13 19-16m364-41q14-4 20 7 3-12 16-10m-4 37q10-5 15 3 4-9 14-9"/>
    </g>
    <g class="pink-city">
        @foreach([144,266,754,876] as $x)
            <use href="#tower" x="{{ $x }}" y="527"/>
        @endforeach
        @for($i=-5;$i<=5;$i++)
            <g transform="translate({{ 510+$i*72 }} {{ 387+abs($i)*33 }})">
                <path d="M-36 0H36V400H-36Z" fill="url(#sand)" stroke="#ffac66" stroke-width="3"/>
                <use href="#tower"/>
                @for($j=1;$j<=4;$j++)
                    <path d="M-36 {{ $j*76 }}h72" stroke="#ffc486" stroke-width="5"/>
                    <use href="#window" y="{{ $j*76-9 }}"/>
                @endfor
            </g>
        @endfor
        <path fill="#5f1f26" stroke="#ff9d68" stroke-width="6" d="M433 775V626Q433 580 510 545Q587 580 587 626V775"/>
        <path fill="#25141b" d="M453 775V632Q453 599 510 570Q567 599 567 632V775"/>
    </g>
    <path d="M-30 810V539l98 1v69h99v-32h59v65h99v51h70v68h199v-49h80v-60h84v-60h87v-70h116v288" fill="#2b1418"/>
    <path d="M-30 810V690h152v-19h90v43h75v39h410v-38h98v-36h90v-65h76v196" fill="#100d0a"/>
    <path class="flight" d="M42 728C300 732 86 234 302 198S744 55 510 226" stroke="#fff3d6" stroke-width="5" stroke-linecap="round" pathLength="1"/>
    <g transform="translate(510 227)">
        <g class="arrival">
            <path d="M0 0C-15-18-55-62-55-91a55 55 0 1 1 110 0C55-62 15-18 0 0Z" fill="#ffae21" stroke="#34151b" stroke-width="6"/>
            <circle cy="-92" r="22" fill="#34151b"/>
            <path d="M-10-92l7 7 14-16" stroke="#fff3d6" stroke-width="5"/>
        </g>
    </g>
</svg>
