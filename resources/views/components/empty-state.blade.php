@props([
    'icon' => 'inbox',
    'title' => 'Belum ada data',
    'message' => 'Data akan muncul di sini ketika sudah ditambahkan.',
])

<div class="text-center py-5">
    <div class="mb-3">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light"
             style="width: 80px; height: 80px;">
            <i class="bi bi-{{ $icon }} fs-1 text-muted"></i>
        </div>
    </div>
    <h5 class="fw-semibold mb-1">{{ $title }}</h5>
    <p class="text-muted small mb-3">{{ $message }}</p>
    @isset($action)
        {{ $action }}
    @endisset
</div>