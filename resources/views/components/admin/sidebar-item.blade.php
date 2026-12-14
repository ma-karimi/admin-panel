@props([
    'href' => 'javascript:void(0);',
    'icon' => null,
    'active' => false,
    'open' => false,
    'badge' => null,
    'badgeClass' => 'bg-label-primary',
    'hasSubmenu' => false,
])

@php
    $classes = ['menu-item'];
    if ($active) {
        $classes[] = 'active';
    }
    if ($open) {
        $classes[] = 'open';
    }
@endphp

<li {{ $attributes->merge(['class' => implode(' ', $classes)]) }}>
    <a href="{{ $hasSubmenu ? 'javascript:void(0);' : $href }}" class="menu-link {{ $hasSubmenu ? 'menu-toggle' : '' }}">
        @if ($icon)
            <i class="menu-icon tf-icons {{ $icon }}"></i>
        @endif
        <div>{{ $slot }}</div>
        @if ($badge)
            <div class="badge {{ $badgeClass }} rounded-pill ms-auto">{{ $badge }}</div>
        @endif
    </a>

    @if ($hasSubmenu && isset($submenu))
        <ul class="menu-sub">
            {{ $submenu }}
        </ul>
    @endif
</li>
