@props([
    'title' => '',
    'subtitle' => null,
])

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">{{ $title }}</h4>
        @if($subtitle)
            <p class="text-muted small mb-0">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="d-flex gap-2">{{ $actions }}</div>
    @endisset
</div>