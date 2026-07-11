{{-- Sidebar Component --}}
<aside class="sk-sidebar" id="sidebar">
    <div class="sk-sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <h5>SIKONVER</h5>
        <small>Academic Credit System</small>
    </div>

    <nav class="sk-sidebar-nav">
        @auth
            @if(Auth::user()->isMahasiswa())
                <a href="{{ route('mahasiswa.dashboard') }}" class="sk-nav-item {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="#" class="sk-nav-item {{ request()->routeIs('mahasiswa.pengajuan*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Pengajuan
                </a>
                <a href="#" class="sk-nav-item {{ request()->routeIs('mahasiswa.riwayat*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat
                </a>
                <a href="#" class="sk-nav-item {{ request()->routeIs('mahasiswa.laporan*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Laporan
                </a>

            @elseif(Auth::user()->isKaprodi())
                <a href="{{ route('kaprodi.dashboard') }}" class="sk-nav-item {{ request()->routeIs('kaprodi.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="#" class="sk-nav-item {{ request()->routeIs('kaprodi.pengajuan*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Pengajuan
                </a>
                <a href="#" class="sk-nav-item {{ request()->routeIs('kaprodi.riwayat*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat
                </a>
                <a href="#" class="sk-nav-item {{ request()->routeIs('kaprodi.laporan*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Laporan
                </a>

            @elseif(Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="sk-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="#" class="sk-nav-item {{ request()->routeIs('admin.pengajuan*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Pengajuan
                </a>
                <a href="#" class="sk-nav-item {{ request()->routeIs('admin.riwayat*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat
                </a>
                <a href="#" class="sk-nav-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Laporan
                </a>
            @endif
        @endauth
    </nav>

    <div class="sk-sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </form>
    </div>
</aside>
