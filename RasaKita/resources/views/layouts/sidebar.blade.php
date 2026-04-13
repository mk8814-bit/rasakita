{{-- Sidebar component reusable across all dashboards --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h2><i class="fas fa-utensils"></i> {{ $global_settings['restaurant_name'] ?? 'RasaKita' }}</h2>
        <small>{{ ucfirst(auth()->user()->role) }} Panel</small>
    </div>

    <ul class="sidebar-menu">
        @if(auth()->user()->role === 'pelanggan')
            <li class="sidebar-section-title">Menu Utama</li>
            <li><a href="{{ route('pelanggan.dashboard') }}" class="{{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="{{ route('pelanggan.favorites') }}" class="{{ request()->routeIs('pelanggan.favorites') ? 'active' : '' }}"><i class="fas fa-heart"></i> Favorit</a></li>
            <li><a href="{{ route('pelanggan.cart') }}" class="{{ request()->routeIs('pelanggan.cart') ? 'active' : '' }}"><i class="fas fa-shopping-cart"></i> Keranjang <span class="cart-count-badge" id="sidebarCartCount"></span></a></li>
            <li class="sidebar-divider"></li>
            <li class="sidebar-section-title">Pesanan</li>
            <li><a href="{{ route('pelanggan.orders') }}" class="{{ request()->routeIs('pelanggan.orders*') ? 'active' : '' }}"><i class="fas fa-receipt"></i> Riwayat Pesanan</a></li>

        @elseif(auth()->user()->role === 'admin')
            <li class="sidebar-section-title">Menu Utama</li>
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <li class="sidebar-divider"></li>
            <li class="sidebar-section-title">Keuangan</li>
            <li><a href="{{ route('admin.payments') }}" class="{{ request()->routeIs('admin.payments') ? 'active' : '' }}"><i class="fas fa-credit-card"></i> Pembayaran</a></li>
            <li><a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}"><i class="fas fa-file-alt"></i> Laporan</a></li>
            <li class="sidebar-divider"></li>
            <li class="sidebar-section-title">Manajemen</li>
            <li><a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}"><i class="fas fa-users"></i> Kelola Pengguna</a></li>
            <li><a href="{{ route('admin.menus') }}" class="{{ request()->routeIs('admin.menus') ? 'active' : '' }}"><i class="fas fa-utensils"></i> Kelola Menu</a></li>
        @elseif(auth()->user()->role === 'karyawan')
            <li class="sidebar-section-title">Menu Utama</li>
            <li><a href="{{ route('karyawan.dashboard') }}" class="{{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}"><i class="fas fa-tasks"></i> Pesanan Masuk</a></li>
            <li><a href="{{ route('karyawan.orders.history') }}" class="{{ request()->routeIs('karyawan.orders.history') ? 'active' : '' }}"><i class="fas fa-history"></i> Riwayat Pesanan</a></li>

        @elseif(auth()->user()->role === 'superadmin')
            <li class="sidebar-section-title">Menu Utama</li>
            <li><a href="{{ route('superadmin.dashboard') }}" class="{{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li class="sidebar-divider"></li>
            <li class="sidebar-section-title">Manajemen</li>
            <li><a href="{{ route('superadmin.users') }}" class="{{ request()->routeIs('superadmin.users') ? 'active' : '' }}"><i class="fas fa-users-cog"></i> Pengguna</a></li>
            <li><a href="{{ route('superadmin.menus') }}" class="{{ request()->routeIs('superadmin.menus') ? 'active' : '' }}"><i class="fas fa-utensils"></i> Menu</a></li>
            <li><a href="{{ route('superadmin.categories') }}" class="{{ request()->routeIs('superadmin.categories') ? 'active' : '' }}"><i class="fas fa-tags"></i> Kategori</a></li>
            <li><a href="{{ route('superadmin.tables') }}" class="{{ request()->routeIs('superadmin.tables') ? 'active' : '' }}"><i class="fas fa-chair"></i> Meja & QR</a></li>
            <li class="sidebar-divider"></li>
            <li class="sidebar-section-title">Pengaturan</li>
            <li><a href="{{ route('superadmin.settings') }}" class="{{ request()->routeIs('superadmin.settings') ? 'active' : '' }}"><i class="fas fa-cog"></i> Pengaturan Global</a></li>
        @endif

        <li class="sidebar-divider"></li>
        <li>
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                @csrf
                <a href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();" style="color: rgba(255,255,255,0.5);">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </a>
            </form>
        </li>
    </ul>
</aside>
