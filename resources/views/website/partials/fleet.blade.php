<div class="fleet">
<svg viewBox="0 0 560 215" role="img" aria-label="Illustration of a vehicle awaiting a registration check">
    <defs>
        <linearGradient id="paint" x2=".05" y2="1">
            <stop stop-color="#aaa9a5"/><stop offset=".18" stop-color="#363634"/><stop offset=".48" stop-color="#555552"/>
            <stop offset=".5" stop-color="#878884"/><stop offset=".63" stop-color="#44433f"/><stop offset="1" stop-color="#161616"/>
        </linearGradient>
        <linearGradient id="glass" x2=".85" y2=".4">
            <stop stop-color="#080808"/><stop offset=".6" stop-color="#303132"/><stop offset=".61" stop-color="#161717"/><stop offset="1" stop-color="#080909"/>
        </linearGradient>
        <pattern id="blueprint" width="22" height="22" patternUnits="userSpaceOnUse"><path d="M22 0H0V22" stroke="#30302e" fill="none"/></pattern>
    </defs>
    <rect width="560" height="215" fill="url(#blueprint)"/>
    <g fill="none" stroke="#928d7f" stroke-width=".8" stroke-dasharray="4 5">
        <path d="M118 14V204M432 14V204M10 146H550M10 40H550M10 181H550"/>
    </g>
    <path d="M34 145 29 124 38 114 40 87 57 79 102 47 88 43Q204 27 272 41Q298 45 369 91Q463 99 505 113L522 129 528 154 483 158Q480 100 432 100T382 158H168Q166 101 118 101T68 156L40 151Z" fill="url(#paint)" stroke="#d4d0c6" stroke-width="1.8"/>
    <path d="M69 81 119 49Q215 34 272 49Q292 55 344 90L169 86Z" fill="url(#glass)" stroke="#bbb8af"/>
    <path d="M148 45 134 85M236 44 241 88" stroke="#161616" stroke-width="11"/>
    <path d="M142 85 139 99 171 132 179 148H363L378 105 361 92M241 87 247 148M349 88 338 74Q317 69 321 84L341 91" fill="none" stroke="#131313" stroke-width="1.7"/>
    <path d="M179 143 359 139M59 88 374 97 483 110" fill="none" stroke="#c9c8c5"/>
    <path d="M151 96H171M257 99H278" stroke="#181818" stroke-width="4" stroke-linecap="round"/>
    <path d="M40 92 89 95 72 104 40 101Z" fill="#ff8059"/>
    <path d="M464 112 507 117 519 129 486 125Z" fill="#ffe8b9"/>
    <path d="M491 135H520L526 149H487Z" fill="#131313"/>
    @foreach([118,432] as $x)
        <g transform="translate({{ $x }} 146)">
            <circle r="36" fill="#101010" stroke="#8a8a89" stroke-width="1.5"/>
            <circle r="26" fill="#2b2b2b" stroke="#d6d5d1" stroke-width="2"/>
            @for($angle=0;$angle<360;$angle+=45)
                <path d="M-3-4 -6-24H0L3-6Z" fill="#babbb9" transform="rotate({{ $angle }})"/>
            @endfor
            <circle r="8" fill="#161616" stroke="#ffae21" stroke-width="2"/>
        </g>
    @endforeach
    <path d="M118 193V201M118 197H432M432 193V201M20 82V68H34M526 68H540V82M540 157V171H526M34 171H20V157" stroke="#ffae21" stroke-width="2" fill="none"/>
</svg>
@empty($illustrationOnly)<details><summary>Planned checks · Coming soon</summary><p>Registration certificate details and challan lookups. Coverage and launch date remain unconfirmed.</p></details>@endempty
</div>

