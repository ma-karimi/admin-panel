@props([
    'type' => null,
    'message' => null,
    'dismissible' => true,
])

@php
    $flashMap = [
        'status' => 'success',
        'success' => 'success',
        'error' => 'danger',
        'warning' => 'warning',
        'info' => 'info',
    ];

    $resolvedType = $type;
    $resolvedMessage = $message;

    if (!$resolvedMessage) {
        foreach ($flashMap as $sessionKey => $alertType) {
            if (session()->has($sessionKey)) {
                $resolvedType = $resolvedType ?? $alertType;
                $resolvedMessage = session($sessionKey);
                break;
            }
        }
    }

    $resolvedType = $resolvedType ?? 'info';
@endphp

@if ($resolvedMessage || trim($slot) !== '')
    <div {{ $attributes->merge(['class' => "alert alert-{$resolvedType}" . ($dismissible ? ' alert-dismissible' : '')]) }} role="alert">
        {{ $resolvedMessage ?: $slot }}
        @if ($dismissible)
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        @endif
    </div>
@endif
