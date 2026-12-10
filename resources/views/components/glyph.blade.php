@props(['name', 'label' => null])
{{-- Ikon digambar khusus untuk Impresia: grid 24, garis 1.75, ujung persegi (kesan presisi alat kamera, beda dari set ikon bawaan). --}}
@php
    $filled = in_array($name, ['play', 'pause'], true);
    $paths = [
        'camera' => '<path d="M3 8h4l2-3h6l2 3h4v11H3z"/><circle cx="12" cy="13" r="3.5"/>',
        'clapper' => '<path d="M3 10h18v10H3z"/><path d="m3 10 1.2-5 16.4 3.4L20 10"/><path d="m8.3 5.9 1.6 3.4M13.4 7l1.6 3"/>',
        'film' => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="1.2"/><circle cx="12" cy="7.2" r="1.6"/><circle cx="12" cy="16.8" r="1.6"/><circle cx="7.2" cy="12" r="1.6"/><circle cx="16.8" cy="12" r="1.6"/>',
        'drone' => '<path d="M9 11h6v3H9z"/><path d="M6 8v4h3M18 8v4h-3"/><path d="M3 7h6M15 7h6"/><path d="m10 14-1.5 3M14 14l1.5 3"/>',
        'mic' => '<path d="M9 3h6v10H9z"/><path d="M5.5 11a6.5 6.5 0 0 0 13 0"/><path d="M12 17.5V21M8.5 21h7"/>',
        'timeline' => '<path d="M3 5h18v14H3z"/><path d="M3 12.5h18"/><path d="M6 15.5h5M13 15.5h5M6 8.5h7"/><path d="M15.5 4v16"/>',
        'calendar' => '<path d="M3.5 6h17v14h-17z"/><path d="M3.5 10h17M8 3.5V8M16 3.5V8"/><path d="m9 15 2 2 4-4"/>',
        'handshake' => '<path d="m2.5 9.5 4-3.5 3 1.2 2.5-1.7 2.5 1.7 3-1.2 4 3.5"/><path d="M6.5 6v6l4.5 4.5 1.5-1.5M17.5 6v6l-3.5 3.5"/><path d="m9.5 13.5 2.5 2.5"/>',
        'idea' => '<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.5 10.9V16h7v-2.1A6 6 0 0 0 12 3z"/>',
        'chat' => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9.5h8M8 12.5h5"/>',
        'quality' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 3.5 15 12M20.5 12 12 15M12 20.5 9 12M3.5 12 12 9"/>',
        'people' => '<circle cx="9" cy="8" r="3"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0"/><circle cx="17" cy="9" r="2.4"/><path d="M15.6 14.2A4.5 4.5 0 0 1 21 18.5"/>',
        'trophy' => '<path d="M8 4h8v5a4 4 0 0 1-8 0z"/><path d="M8 6H4.5v1.5A3.5 3.5 0 0 0 8 11M16 6h3.5v1.5A3.5 3.5 0 0 1 16 11"/><path d="M12 13v4M10 17h4v3h-4zM8 20h8"/>',
        'phone-social' => '<path d="M7 2.5h10v19H7z"/><path d="M11 18.5h2"/><path d="M10.5 8.5v5l4-2.5z"/>',
        'book' => '<path d="M4 4.5h6a2 2 0 0 1 2 2V20a2 2 0 0 0-2-2H4z"/><path d="M20 4.5h-6a2 2 0 0 0-2 2V20a2 2 0 0 1 2-2h6z"/>',
        'play' => '<path d="M8 4.5v15l12-7.5z"/>',
        'pause' => '<path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-left' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'mail' => '<path d="M3 5.5h18v13H3z"/><path d="m3 6 9 7 9-7"/>',
        'phone' => '<path d="M5 3.5h4l2 5-2.5 1.5a11 11 0 0 0 5.5 5.5l1.5-2.5 5 2v4a2 2 0 0 1-2 2A17 17 0 0 1 3 5.5a2 2 0 0 1 2-2z"/>',
        'map-pin' => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.5 2"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9"/><path d="M18 14v6H4V6h6"/>',
        'whatsapp' => '<path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3z"/><path d="M9 8.3c0 3.7 3 6.7 6.7 6.7l1-1.6-2-1-1 .9a4.6 4.6 0 0 1-2.3-2.3l.9-1-1-2z"/>',
        'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="4"/><path d="M17.2 6.8h.01"/>',
        'youtube' => '<path d="M3 8.5a3 3 0 0 1 2.7-3C8 5.2 10 5 12 5s4 .2 6.3.5a3 3 0 0 1 2.7 3v7a3 3 0 0 1-2.7 3c-2.3.3-4.3.5-6.3.5s-4-.2-6.3-.5a3 3 0 0 1-2.7-3z"/><path d="M10 9v6l5-3z"/>',
        'tiktok' => '<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3a5 5 0 0 0 5 5"/>',
        'facebook' => '<path d="M14 21v-8h3l.5-3.5H14V7.5c0-1 .4-1.7 1.8-1.7H18V2.7a20 20 0 0 0-2.6-.2C12.8 2.5 10.5 4 10.5 7v2.5h-3V13h3v8"/>',
        'linkedin' => '<path d="M3.5 3.5h17v17h-17z"/><path d="M8 10.5V17M8 7.5v.5M11.5 17v-6.5M11.5 13.5c0-1.7 1-3 2.8-3 1.7 0 2.7 1 2.7 3V17"/>',
    ];
@endphp
<svg {{ $attributes->merge(['class' => 'size-6 shrink-0']) }} viewBox="0 0 24 24" @if ($filled) fill="currentColor" stroke="none" @else fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="square" stroke-linejoin="miter" @endif
    @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" focusable="false" @endif>{!! $paths[$name] ?? $paths['play'] !!}</svg>
