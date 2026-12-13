@php
    $user = auth()->user();
    $role = $user->getRoleNames()->first() ?? 'pasien';
    
    $menus = [
        'superadmin' => [
            'Utama' => [
                ['route' => 'admin.dashboard', 'icon' => 'speedometer2', 'label' => 'Dashboard'],
                ['route' => 'admin.antrian', 'icon' => 'list-ol', 'label' => 'Antrian Hari Ini'],   
                ['route' => 'admin.registrations.index', 'icon' => 'clipboard2-plus', 'label' => 'Registrasi'],  
            ],
            'Master Data' => [
                ['route' => 'admin.patients.index',  'icon' => 'people',       'label' => 'Pasien'],
                ['route' => 'admin.doctors.index',   'icon' => 'person-badge', 'label' => 'Dokter'],
                ['route' => 'admin.poliklinik.index','icon' => 'hospital',     'label' => 'Poliklinik'],
                ['route' => 'admin.jadwal.index',    'icon' => 'calendar-week','label' => 'Jadwal Dokter'],
            ],
            'Farmasi' => [
                ['route' => 'admin.medicines.index', 'icon' => 'capsule', 'label' => 'Obat'],
                ['route' => 'admin.suppliers.index', 'icon' => 'truck',   'label' => 'Supplier'],
            ],
            'Konten' => [
                ['route' => 'admin.articles.index', 'icon' => 'newspaper', 'label' => 'Artikel'],
                ['route' => 'admin.banners.index',  'icon' => 'image',     'label' => 'Banner'],
            ],
            'Sistem' => [
                ['route' => 'admin.users.index',     'icon' => 'shield-lock', 'label' => 'Users'],
                ['route' => 'admin.roles.index',     'icon' => 'person-gear', 'label' => 'Roles'],
                ['route' => 'admin.reports.kunjungan','icon' => 'file-earmark-bar-graph', 'label' => 'Laporan'],
                ['route' => 'admin.settings.index',  'icon' => 'gear',        'label' => 'Pengaturan'],
                ['route' => 'admin.activity-logs',   'icon' => 'clock-history','label' => 'Activity Log'],
            ],
        ],
        'admin' => [
            'Utama' => [
                ['route' => 'admin.dashboard', 'icon' => 'speedometer2', 'label' => 'Dashboard'],
            ],
            'Master Data' => [
                ['route' => 'admin.patients.index',  'icon' => 'people',       'label' => 'Pasien'],
                ['route' => 'admin.doctors.index',   'icon' => 'person-badge', 'label' => 'Dokter'],
                ['route' => 'admin.poliklinik.index','icon' => 'hospital',     'label' => 'Poliklinik'],
                ['route' => 'admin.jadwal.index',    'icon' => 'calendar-week','label' => 'Jadwal Dokter'],
            ],
            'Farmasi' => [
                ['route' => 'admin.medicines.index', 'icon' => 'capsule', 'label' => 'Obat'],
                ['route' => 'admin.suppliers.index', 'icon' => 'truck',   'label' => 'Supplier'],
            ],
            'Konten' => [
                ['route' => 'admin.articles.index', 'icon' => 'newspaper', 'label' => 'Artikel'],
                ['route' => 'admin.banners.index',  'icon' => 'image',     'label' => 'Banner'],
            ],
            'Sistem' => [
                ['route' => 'admin.reports.kunjungan','icon' => 'file-earmark-bar-graph', 'label' => 'Laporan'],
                ['route' => 'admin.settings.index',  'icon' => 'gear',        'label' => 'Pengaturan'],
            ],
        ],
        'dokter' => [
            'Utama' => [
                ['route' => 'dokter.dashboard', 'icon' => 'speedometer2', 'label' => 'Dashboard'],
                ['route' => 'dokter.antrian',   'icon' => 'list-ol',      'label' => 'Antrian Pasien'],
            ],
        ],
        'perawat' => [
            'Utama' => [
                ['route' => 'perawat.dashboard', 'icon' => 'speedometer2', 'label' => 'Dashboard'],
                ['route' => 'perawat.antrian',   'icon' => 'list-ol',      'label' => 'Antrian'],
            ],
        ],
        'apoteker' => [
    'Utama' => [
        ['route' => 'apoteker.dashboard', 'icon' => 'speedometer2', 'label' => 'Dashboard'],
        ['route' => 'apoteker.prescriptions', 'icon' => 'prescription2', 'label' => 'Resep Masuk'],
    ],
    'Farmasi' => [
        ['route' => 'apoteker.stock', 'icon' => 'box-seam', 'label' => 'Stok Obat'],
        ['route' => 'apoteker.stock.movements', 'icon' => 'arrow-left-right', 'label' => 'Stock Movement'],
    ],
],
        'kasir' => [
    'Utama' => [
        ['route' => 'kasir.dashboard', 'icon' => 'speedometer2', 'label' => 'Dashboard'],
        ['route' => 'kasir.payments', 'icon' => 'cash-coin', 'label' => 'Pembayaran'],
    ],
],
        'pasien' => [
            'Utama' => [
                ['route' => 'pasien.dashboard',    'icon' => 'speedometer2', 'label' => 'Dashboard'],
                ['route' => 'pasien.history',      'icon' => 'clock-history', 'label' => 'Riwayat Kunjungan'],
                ['route' => 'pasien.appointments.index', 'icon' => 'calendar-plus', 'label' => 'Booking Appointment'],
                ['route' => 'pasien.profile',      'icon' => 'person-circle', 'label' => 'Profil'],
            ],
        ],
    ];

    $menu = $menus[$role] ?? $menus['pasien'];
@endphp

<aside class="sidebar" id="sidebar">
    {{-- HEADER --}}
    <div class="sidebar-header">
        <div class="sidebar-brand-icon">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>
        <div>
            <div class="sidebar-brand-text">{{ config('clinic.name') }}</div>
            <div class="sidebar-brand-sub">Sistem Informasi Klinik</div>
        </div>
    </div>

    {{-- BODY (MENU) --}}
    <div class="sidebar-body">
        @foreach($menu as $section => $items)
            <div class="sidebar-section-title">{{ $section }}</div>
            @foreach($items as $item)
                @php
                    // Cek apakah route ini aktif
                    $routeName = $item['route'];
                    $isActive = request()->routeIs($routeName) || request()->routeIs(str_replace('.index', '.*', $routeName));
                @endphp
                <a href="{{ Route::has($routeName) ? route($routeName) : '#' }}"
                   class="sidebar-link {{ $isActive ? 'active' : '' }}">
                    <i class="bi bi-{{ $item['icon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        @endforeach
    </div>

    {{-- FOOTER (USER INFO) --}}
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <img src="{{ $user->photo ? asset('storage/' . $user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=3b82f6&color=fff' }}"
                 alt="{{ $user->name }}">
            <div class="sidebar-user-info flex-grow-1">
                <div class="sidebar-user-name">{{ $user->name }}</div>
                <div class="sidebar-user-role">{{ $role }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm p-0 text-danger" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</aside>