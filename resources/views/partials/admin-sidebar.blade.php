<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('images/logo-dprd.jpg') }}" alt="Logo DPRD Kota Bogor" class="brand-logo">
        <h2>DPRD Kota Bogor</h2>
        <p>Sistem Registrasi Tamu</p>
    </div>
    <nav aria-label="Navigasi admin">
        <div class="menu-group">
            <p class="menu-title">Menu Utama</p>
            @foreach([
                'admin.dashboard' => 'Dashboard',
                'admin.tamu' => 'Data Tamu',
                'admin.kunjungan' => 'Data Kunjungan',
                'admin.dokumentasi' => 'Dokumentasi',
                'admin.rekap' => 'Rekap Kunjungan',
            ] as $menuRoute => $menuLabel)
                <a href="{{ route($menuRoute) }}" class="menu-link{{ request()->routeIs($menuRoute) ? ' active' : '' }}" @if(request()->routeIs($menuRoute)) aria-current="page" @endif>{{ $menuLabel }}</a>
            @endforeach
        </div>
        <div class="menu-group system-menu">
            <p class="menu-title">Sistem</p>
            <a href="{{ route('registrasi') }}" class="menu-link" target="_blank" rel="noopener">Halaman Registrasi<span class="sr-only"> (tab baru)</span></a>
            <div class="logout-menu">
                <a href="{{ route('admin.logout') }}" class="menu-link">Keluar</a>
            </div>
        </div>
    </nav>
</aside>
