@props([
    'label' => '',
    'value' => '0',
    'icon' => 'graph-up',
    'color' => 'primary',  // primary|success|warning|danger|info
    'subtitle' => null,
])

@php
    $gradients = [
        'primary' => 'linear-gradient(135deg, #667eea, #764ba2)',
        'success' => 'linear-gradient(135deg, #10b981, #059669)',
        'warning' => 'linear-gradient(135deg, #f59e0b, #d97706)',
        'danger'  => 'linear-gradient(135deg, #ef4444, #dc2626)',
        'info'    => 'linear-gradient(135deg, #3b82f6, #2563eb)',
    ];
@endphp

<div class="stat-card" style="background: {{ $gradients[$color] ?? $gradients['primary'] }};">
    <div>
        <div class="stat-card-label">{{ $label }}</div>
        <div class="stat-card-value">{{ $value }}</div>
        @if($subtitle)
            <div class="small mt-1" style="opacity: .75;">{{ $subtitle }}</div>
        @endif
    </div>
    <div class="stat-card-icon">
        <i class="bi bi-{{ $icon }}"></i>
    </div>
</div>