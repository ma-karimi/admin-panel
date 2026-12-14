@props([
    'title',
    'breadcrumbs' => [],
])

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h4 class="py-3 breadcrumb-wrapper mb-0">
        @if (count($breadcrumbs) > 0)
            @foreach ($breadcrumbs as $crumb)
                @if (!$loop->last)
                    <span class="text-muted fw-light">
                        @if (!empty($crumb['url']))
                            <a href="{{ $crumb['url'] }}" class="text-muted">{{ $crumb['label'] }}</a>
                        @else
                            {{ $crumb['label'] }}
                        @endif
                        /
                    </span>
                @else
                    {{ $crumb['label'] }}
                @endif
            @endforeach
        @else
            {{ $title }}
        @endif
    </h4>

    @if (isset($actions))
        <div class="d-flex align-items-center gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
