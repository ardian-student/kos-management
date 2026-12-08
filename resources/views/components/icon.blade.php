@props(['name', 'class' => 'h-4 w-4'])

<svg {{ $attributes->merge(['class' => $class, 'aria-hidden' => 'true', 'focusable' => 'false']) }}
     fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
    @switch($name)
        @case('check')
            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            @break
        @case('check-circle')
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            @break
        @case('warning')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008ZM10.34 3.94l-7.6 13.17A1.5 1.5 0 0 0 4.04 19.5h15.92a1.5 1.5 0 0 0 1.3-2.39l-7.6-13.17a1.5 1.5 0 0 0-2.6 0Z" />
            @break
        @case('user')
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
            @break
        @case('door')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M5.25 21V5.25A2.25 2.25 0 0 1 7.5 3h9a2.25 2.25 0 0 1 2.25 2.25V21M14.25 12h.008v.008h-.008V12Z" />
            @break
        @case('wrench')
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 6.35a4.5 4.5 0 0 1 5.99-4.1 3.75 3.75 0 0 0 4.34 4.34 4.5 4.5 0 0 1-4.1 5.99L6.6 23.4a2.12 2.12 0 0 1-3-3l11.82-11.82Z" />
            @break
        @case('receipt')
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h7.5M8.25 10.5h7.5M8.25 14.25h4.5M6 2.25h12A2.25 2.25 0 0 1 20.25 4.5v17.25l-3-2.25-3 2.25-3-2.25-3 2.25V4.5A2.25 2.25 0 0 1 6 2.25Z" />
            @break
        @case('whatsapp')
            <path fill="currentColor" stroke="none" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22c5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2Zm5.8 14.14c-.24.68-1.4 1.31-1.93 1.36-.53.05-1.03.24-3.47-.72-2.94-1.16-4.8-4.19-4.94-4.39-.15-.2-1.17-1.56-1.17-2.98 0-1.42.75-2.12 1.01-2.41.26-.29.57-.36.76-.36.2 0 .39.01.56.02.18.01.43-.07.67.51.24.58.83 2.02.9 2.16.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.62 2.03 1.11 1 .2.5 2.05.99.24.11.39.09.53-.06.15-.15.63-.73.8-.98.17-.24.34-.2.57-.12.24.09 1.51.71 1.77.84.26.13.43.2.49.31.06.11.06.66-.18 1.34Z" />
            @break
        @case('menu')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            @break
        @case('close')
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            @break
        @case('plus')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            @break
        @case('pencil')
            <path stroke-linecap="round" stroke-linejoin="round" d="m16.86 4.49 1.28-1.28a2.12 2.12 0 1 1 3 3l-1.28 1.28m-3-3L4.5 16.86a4.5 4.5 0 0 0-1.14 1.98L2.25 22l3.16-1.11a4.5 4.5 0 0 0 1.98-1.14L19.86 7.49m-3-3 3 3" />
            @break
        @case('trash')
            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.35 9m-4.78 0L9.26 9m9.97-3.21c.34.05.68.11 1.02.17m-1.02-.17-1.07 14.06a2.25 2.25 0 0 1-2.24 2.08H8.08a2.25 2.25 0 0 1-2.24-2.08L4.77 5.79m14.46 0a48.1 48.1 0 0 0-3.48-.4m-12 .58c.34-.06.68-.12 1.02-.17m0 0a48.1 48.1 0 0 1 3.48-.4m7.5 0v-.92c0-1.18-.91-2.16-2.09-2.2a51.96 51.96 0 0 0-3.32 0c-1.18.04-2.09 1.02-2.09 2.2v.92m7.5 0a48.67 48.67 0 0 0-7.5 0" />
            @break
        @case('map-pin')
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.14-7.5 11.25-7.5 11.25S4.5 17.64 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            @break
        @case('chevron-down')
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            @break
        @case('chevron-left')
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            @break
        @case('chevron-right')
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            @break
        @case('lock')
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            @break
        @case('photo')
            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.16-5.16a2.25 2.25 0 0 1 3.18 0l5.16 5.16m-1.5-1.5 1.41-1.41a2.25 2.25 0 0 1 3.18 0l2.89 2.89M3.75 21h16.5a1.5 1.5 0 0 0 1.5-1.5V4.5a1.5 1.5 0 0 0-1.5-1.5H3.75a1.5 1.5 0 0 0-1.5 1.5v15a1.5 1.5 0 0 0 1.5 1.5Zm10.5-14.25h.008v.008h-.008V6.75Z" />
            @break
    @endswitch
</svg>
