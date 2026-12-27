<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
    @switch($i)
        @case(0)<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/>@break
        @case(1)<path d="M2 8 12 2l10 6H2Zm3 3v7m5-7v7m4-7v7m5-7v7M2 21h20"/>@break
        @case(2)<path d="M4 16v5m5-8v8m5-5v5m5-11v11M2 11l7-6 5 4 7-7m-5 0h5v5"/>@break
        @default<path d="m4 10 2-5q.4-1 2-1h8q1.6 0 2 1l2 5 2 3v6H2v-6l2-3Zm0 0h16M5 14l3 1m11-1-3 1M4 19v2m16-2v2"/>
    @endswitch
</svg>
