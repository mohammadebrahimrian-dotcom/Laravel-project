@props(['name', 'label' => null])

@php
    $icons = [
        'activity' => '<path d="M3 12h4l2.5-7 5 14 2.5-7h4"/>',
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'bell' => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>',
        'calendar' => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M7.5 3v4M16.5 3v4M3.5 9.5h17"/>',
        'chart-column' => '<path d="M4 19.5h16M6.5 16V9M12 16V4.5M17.5 16v-4"/>',
        'chart-line' => '<path d="M4 19V5M4 19h16M7 15l4-4 3 2 5-6"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'chevron-down' => '<path d="m7 10 5 5 5-5"/>',
        'circle-dollar-sign' => '<circle cx="12" cy="12" r="9"/><path d="M15.5 8.5c-.7-.7-1.8-1-3.1-1-1.8 0-3.2.9-3.2 2.2 0 3 6.4 1.2 6.4 4.4 0 1.3-1.4 2.4-3.4 2.4-1.4 0-2.7-.5-3.5-1.3M12 5.5v13"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.2 2"/>',
        'contact' => '<path d="M16 3.5H6A2.5 2.5 0 0 0 3.5 6v12A2.5 2.5 0 0 0 6 20.5h12A2.5 2.5 0 0 0 20.5 18V8Z"/><path d="M16 3.5V8h4.5M8 13h8M8 17h5"/>',
        'database' => '<ellipse cx="12" cy="5" rx="7.5" ry="3"/><path d="M4.5 5v6c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3V5M4.5 11v6c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3v-6"/>',
        'file-text' => '<path d="M6 3.5h8l4 4V20.5H6Z"/><path d="M14 3.5v4h4M9 12h6M9 16h6"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
        'layout-dashboard' => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="4" rx="1.5"/><rect x="13.5" y="9.5" width="7" height="11" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/>',
        'layers' => '<path d="m12 3 9 4.5-9 4.5-9-4.5Z"/><path d="m3 12 9 4.5 9-4.5M3 16.5l9 4.5 9-4.5"/>',
        'log-out' => '<path d="M10 4H5v16h5M14 8l4 4-4 4M18 12H9"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'message-square' => '<path d="M4 5.5h16v11H9l-5 3v-14Z"/><path d="M8 9h8M8 13h5"/>',
        'monitor' => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/>',
        'phone' => '<path d="M8.2 3.5 5 5c-.7.3-1 1-.8 1.7 1.5 6.1 6.2 10.8 12.3 12.3.7.2 1.4-.1 1.7-.8l1.5-3.2-4.5-2.1-1.2 2c-2.4-1.1-4.3-3-5.4-5.4l2-1.2Z"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'package' => '<path d="m3.5 7 8.5-4 8.5 4-8.5 4-8.5-4Z"/><path d="M3.5 7v10l8.5 4 8.5-4V7M12 11v10"/>',
        'radio-tower' => '<path d="M5 19a10 10 0 0 1 14 0M8 15.5a6 6 0 0 1 8 0M11 12a2 2 0 0 1 2 0M12 19v2"/>',
        'receipt' => '<path d="M6 3.5h12a1.5 1.5 0 0 1 1.5 1.5v15L16 17.5l-4 2.5-4-2.5L4.5 20V5A1.5 1.5 0 0 1 6 3.5Z"/><path d="M8.5 8h7M8.5 12h7"/>',
        'settings' => '<path d="m10 3-.5 2.1a7.4 7.4 0 0 0-1.7 1l-2-.7-1.5 2.6 1.5 1.5a7.6 7.6 0 0 0 0 2L4.3 13l1.5 2.6 2-.7a7.4 7.4 0 0 0 1.7 1L10 19h4l.5-2.1a7.4 7.4 0 0 0 1.7-1l2 .7 1.5-2.6-1.5-1.5a7.6 7.6 0 0 0 0-2L19.7 8l-1.5-2.6-2 .7a7.4 7.4 0 0 0-1.7-1L14 3Z"/><circle cx="12" cy="11" r="2.5"/>',
        'shield-check' => '<path d="M12 3 20 6v5c0 5-3.4 8.3-8 10-4.6-1.7-8-5-8-10V6Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/>',
        'sim-card' => '<path d="M7 3h7l4 4v14H7Z"/><path d="M14 3v5h4M10 12h5v5h-5Z"/>',
        'sparkles' => '<path d="M12 3.5 14.2 8l5 2.2-5 2.1-2.2 5-2.1-5-5-2.1 5-2.2ZM18.5 15l.9 1.9 2.1.9-2.1.9-.9 2.1-.9-2.1-2.1-.9 2.1-.9Z"/>',
        'star' => '<path d="m12 3 2.4 5 5.6.8-4 3.9.9 5.6-4.9-2.6-4.9 2.6.9-5.6-4-3.9 5.6-.8Z"/>',
        'trash-2' => '<path d="M4 7h16M9 7V4h6v3M7 7l1 14h8l1-14M10 11v6M14 11v6"/>',
        'triangle-alert' => '<path d="M12 3.5 21 20H3Z"/><path d="M12 9v4.5M12 17h.01"/>',
        'upload' => '<path d="M12 16V4M7 9l5-5 5 5M5 20h14"/>',
        'user' => '<circle cx="12" cy="8" r="3.5"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/>',
        'user-check' => '<circle cx="9" cy="8" r="3.5"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0M16 14l2 2 3.5-4"/>',
        'user-plus' => '<circle cx="9" cy="8" r="3.5"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0M17.5 8v6M14.5 11h6"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0M16 5.5a3.5 3.5 0 0 1 0 6.8M17 14a5 5 0 0 1 3.5 4.8"/>',
        'wallet-cards' => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M16 15h2"/>',
        'x' => '<path d="m6 6 12 12M18 6 6 18"/>',
    ];

    $content = $icons[$name] ?? $icons['activity'];
@endphp

<svg
    {{ $attributes->class('awcc-icon') }}
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.8"
    stroke-linecap="round"
    stroke-linejoin="round"
    @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif
>{!! $content !!}</svg>
