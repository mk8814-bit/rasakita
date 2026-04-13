@extends('layouts.app')
@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
                <p>Temukan menu favoritmu hari ini</p>
                <div class="social-links mt-2" style="display: flex; gap: 15px; align-items: center; margin-top: 8px;">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $global_settings['restaurant_phone'] ?? '628127000727') }}" target="_blank" style="text-decoration: none; color: #25D366; display: flex; align-items: center; gap: 5px; font-weight: 500; font-size: 0.95rem;">
                        <i class="fab fa-whatsapp" style="font-size: 1.2rem;"></i> {{ $global_settings['restaurant_phone'] ?? '0812-7000-727' }}
                    </a>
                    <a href="https://instagram.com/betaakitchen" target="_blank" style="text-decoration: none; color: #E1306C; display: flex; align-items: center; gap: 5px; font-weight: 500; font-size: 0.95rem;">
                        <i class="fab fa-instagram" style="font-size: 1.2rem;"></i> betaakitchen
                    </a>
                </div>
            </div>
            <div class="top-bar-right">
                <button onclick="openCart()" class="btn btn-sm btn-outline cart-badge" id="cartBtn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="count" id="cartCount">{{ count(session('cart', [])) }}</span>
                </button>
                <div class="user-info">
                    <div class="user-avatar">@if(auth()->user()->avatar) <img src="{{ asset('storage/' . auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"> @else {{ strtoupper(substr(auth()->user()->name, 0, 1)) }} @endif</div>
                    <div>
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">Pelanggan</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-content">

            {{-- Search & Filter --}}
            <div class="search-section">
                <form method="GET" action="{{ route('pelanggan.dashboard') }}" class="search-bar" style="width: 100%; display: flex;">
                    <div class="search-input-wrapper" style="flex: 1; width: 100%;">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Cari menu makanan atau minuman (Tekan Enter)..." value="{{ $search ?? '' }}" style="width: 100%;">
                    </div>
                </form>
                <div class="category-filters">
                    <a href="{{ route('pelanggan.dashboard') }}" class="category-chip {{ !$categoryFilter ? 'active' : '' }}">🍽️ Semua</a>
                    @foreach($categories as $cat)
                        <a href="{{ route('pelanggan.dashboard', ['category' => $cat->id, 'search' => $search]) }}" class="category-chip {{ $categoryFilter == $cat->id ? 'active' : '' }}">
                            {{ $cat->icon }} {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Menu Grid --}}
            @if($menus->count() > 0)
                <div class="menu-grid">
                    @foreach($menus as $menu)
                        <div class="menu-card" id="menu-{{ $menu->id }}">
                            <div class="menu-card-image" style="position: relative;">
                                @if($menu->image)
                                    <img src="{{ Str::startsWith($menu->image, 'http') ? $menu->image : asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" style="{{ !$menu->is_available ? 'filter: grayscale(100%); opacity: 0.6;' : '' }}">
                                @else
                                    <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:4rem; {{ !$menu->is_available ? 'filter: grayscale(100%); opacity: 0.6;' : '' }}">{{ $menu->category->icon ?? '🍽️' }}</div>
                                @endif
                                @if(!$menu->is_available)
                                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.5rem; text-transform: uppercase; z-index: 2; border-radius: 15px 15px 0 0;">Habis</div>
                                @endif
                                @if($menu->is_featured)
                                    <span class="menu-card-badge">⭐ Populer</span>
                                @endif
                                <button class="menu-card-favorite {{ in_array($menu->id, $favoriteIds) ? 'active' : '' }}" onclick="toggleFavorite({{ $menu->id }})" id="fav-{{ $menu->id }}">
                                    <i class="{{ in_array($menu->id, $favoriteIds) ? 'fas' : 'far' }} fa-heart"></i>
                                </button>
                            </div>
                            <div class="menu-card-body">
                                <div class="menu-card-category">{{ $menu->category->name ?? '' }}</div>
                                <h3 class="menu-card-name">{{ $menu->name }}</h3>
                                <p class="menu-card-desc">{{ $menu->description }}</p>
                                <div class="menu-card-footer">
                                    <span class="menu-card-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                    <div class="menu-card-rating">
                                        <i class="fas fa-star"></i>
                                        <span>{{ number_format($menu->avg_rating, 1) }}</span>
                                        <small>({{ $menu->total_reviews }})</small>
                                    </div>
                                </div>
                                @if($menu->is_available)
                                <button class="btn-add-cart" onclick="addToCart({{ $menu->id }})">
                                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                </button>
                                @else
                                <button class="btn-add-cart" style="background: #9e9e9e; color: white; cursor: not-allowed; border: none;" disabled>
                                    <i class="fas fa-times-circle"></i> Tidak Tersedia
                                </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pagination">
                    {{ $menus->appends(['search' => $search, 'category' => $categoryFilter])->links('pagination::simple-bootstrap-5') }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <p>Menu tidak ditemukan. Coba kata kunci lain.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function toggleFavorite(menuId) {
        try {
            const resp = await apiCall(`/pelanggan/favorite/${menuId}`, 'POST');
            const btn = document.getElementById(`fav-${menuId}`);
            const icon = btn.querySelector('i');
            if (resp.status === 'added') {
                btn.classList.add('active');
                icon.classList.replace('far', 'fas');
                showToast('Ditambahkan ke favorit ❤️');
            } else {
                btn.classList.remove('active');
                icon.classList.replace('fas', 'far');
                showToast('Dihapus dari favorit', 'info');
            }
        } catch (e) {
            showToast(e.message, 'error');
        }
    }

    async function addToCart(menuId) {
        try {
            const resp = await apiCall(`/pelanggan/cart/add/${menuId}`, 'POST');
            document.getElementById('cartCount').textContent = resp.count;
            showToast('Berhasil ditambahkan ke keranjang');
            openCart();
            renderCart(resp);
        } catch (e) {
            showToast(e.message, 'error');
        }
    }
</script>
@endsection
