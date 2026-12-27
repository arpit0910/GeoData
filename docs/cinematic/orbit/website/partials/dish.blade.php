<div class="observatory" aria-hidden="true">
<svg viewBox="0 0 540 640" fill="none" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <pattern id="perforation" width="6" height="6" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="1" fill="#0c1236" opacity=".46"/></pattern>
        <linearGradient id="ceramic" x1="0" x2="1" y1=".2" y2=".7"><stop stop-color="#faf7ed"/><stop offset=".57" stop-color="#c4cef9"/><stop offset="1" stop-color="#6978d7"/></linearGradient>
        <clipPath id="lens"><circle cx="280" cy="265" r="150"/></clipPath>
        <g id="receiver" stroke="#090e27" stroke-width="4" stroke-linejoin="round">
            <path d="M200 654L264 433H419L479 654" fill="url(#ceramic)"/>
            <path d="M365 443L399 657H479L419 433Z" fill="#363f9c"/>
            <path d="M213 612H460M234 551H379M246 503H374" stroke-width="3"/>
            @for($i=0;$i<9;$i++)
                <path d="M{{ 260+$i*10 }} 566v29" stroke-width="5"/>
            @endfor
            <path d="M245 440V321L313 273L415 343L439 454H245Z" fill="#ffae21"/>
            <path d="M371 335L414 330L451 451H392Z" fill="#d56324"/>
            <path d="M221 451H460V478H221Z" fill="#e8e8f2"/>
            <circle cx="319" cy="376" r="53" fill="#6572d5"/>
            <circle cx="319" cy="376" r="37" fill="#dfe6fa"/>
            <circle cx="319" cy="376" r="14" fill="#101944"/>
            <g transform="translate(241 219) rotate(-36)">
                <path d="M-243 0 Q-182 167 0 175 Q184 167 243 0" fill="url(#ceramic)"/>
                <path d="M-241 0 Q-143 245 118 92L229 12Q170 169 0 174Q-178 164-241 0" fill="#5865c4"/>
                <path d="M-229 12 Q-48 169 224 13 M-173 15Q-116 145 -48 168 M-92 14Q-48 158 -16 174 M8 15L9 175 M103 8Q94 146 26 174 M196 0Q125 154 51 167" stroke="#121739"/>
                <path d="M-232 0Q-150 227 102 148Q186 113 237 0" fill="url(#perforation)" stroke="none"/>
                <ellipse rx="247" ry="65" fill="#f3f1ed"/>
                <ellipse rx="236" ry="55" fill="#ffa224"/>
                <path d="M-235 0Q0-65 235 0 Q0-106-235 0" fill="#ef7028"/>
                <path d="M-230 9 Q0 87 230 9Q0 102-230 9" fill="#ffd65c" stroke="none"/>
                @foreach([-195,-135,-72,0,72,135,195] as $x)
                <path d="M0 4L{{ $x }} {{ 51-abs($x)*.12 }}M0 4L{{ $x }} {{ -51+abs($x)*.12 }}" stroke-width="1.3"/>
                @endforeach
                <ellipse rx="32" ry="11" fill="#171a40"/>
                <path d="M-205 21L0-167L203 21M-63 49L0-166L72 48" stroke-width="8"/>
                <path d="M-205 21L0-167L203 21M-63 49L0-166L72 48" stroke="#d9dbef" stroke-width="3"/>
                <path d="M-21-152L-36-130H36L21-152V-185H-21Z" fill="#ffae21"/>
                <path d="M-28-192H28V-175H-28Z" fill="#9aa5ed"/>
                <path d="M0-192V-224M-9-214H9" stroke-width="6"/>
            </g>
            <path d="M436 450L481 374M447 453L490 382M425 404L497 441V491H427" stroke-width="6"/>
        </g>
        <filter id="porcelain" color-interpolation-filters="sRGB"><feColorMatrix values="0 0 0 0 .93 0 0 0 0 .93 0 0 0 0 .91 0 0 0 1 0"/></filter>
    </defs>
    <g class="aim">
        <use href="#receiver" filter="url(#porcelain)"/>
        <g clip-path="url(#lens)">
            <circle class="sun" cx="280" cy="265" r="150" fill="#4651cb"/>
            <use href="#receiver"/>
            <circle class="glass" cx="280" cy="265" r="149" stroke="#f6f4ef" stroke-width="2"/>
        </g>
    </g>
</svg>
</div>
