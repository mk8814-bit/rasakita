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
            </div>
            <div class="top-bar-right">
                <a href="{{ route('pelanggan.cart') }}" class="btn btn-sm btn-outline cart-badge" id="cartBtn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="count" id="cartCount">{{ count(session('cart', [])) }}</span>
                </a>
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
                <form method="GET" action="{{ route('pelanggan.dashboard') }}" class="search-bar">
                    <div class="search-input-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Ketik lalu tekan Enter untuk mencari menu..." value="{{ $search ?? '' }}">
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
                            <div class="menu-card-image">
                                @if($menu->image)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($menu->image, 'http') ? $menu->image : asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}">
                                @else
                                    {{ $menu->category->icon ?? '🍽️' }}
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
                                <button class="btn-add-cart" onclick="addToCart({{ $menu->id }})">
                                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                </button>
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

{{-- Cart Side Panel (Layar Kedua) --}}
<div class="cart-panel-overlay" id="cartPanelOverlay" onclick="closeCartPanel()"></div>
<div class="cart-panel" id="cartPanel">
    <div class="cart-panel-header">
        <h3>🛒 Keranjang Anda</h3>
        <button class="btn-close" onclick="closeCartPanel()"><i class="fas fa-times"></i></button>
    </div>
    <div class="cart-panel-body" id="cartPanelBody">
        <!-- Akan diisi otomatis oleh JavaScript -->
        <div class="empty-state" style="margin-top: 50%;">
            <p>Memuat keranjang...</p>
        </div>
    </div>
    <div class="cart-panel-footer">
        <div style="display:flex; justify-content:space-between; margin-bottom: 12px; color:var(--text-muted);">
            <span>Jumlah Menu</span>
            <strong id="cp-count">0</strong>
        </div>
        <div style="display:flex; justify-content:space-between; margin-bottom: 20px; font-size: 1.15rem;">
            <strong>Total Harga</strong>
            <strong id="cp-total" style="color:var(--terracotta);">Rp 0</strong>
        </div>
        <a href="{{ route('pelanggan.cart') }}" class="btn btn-primary" style="width:100%;">
            <i class="fas fa-arrow-right"></i> Checkout Sekarang
        </a>
    </div>
</div>
@endsection

@section('scripts')
<style>
    /* Cart Side Panel Styles */
    .cart-panel {
        position: fixed; top: 0; right: -420px; width: 420px; height: 100vh;
        background: var(--white); box-shadow: -5px 0 25px rgba(0,0,0,0.1);
        z-index: 1050; transition: right 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex; flex-direction: column;
    }
    .cart-panel.open { right: 0; }
    .cart-panel-header {
        padding: 24px; border-bottom: 1px solid var(--cream-dark);
        display: flex; justify-content: space-between; align-items: center; background: var(--cream);
    }
    .cart-panel-header h3 { margin: 0; font-size: 1.15rem; color: var(--terracotta-dark); font-weight: 800; }
    .cart-panel-header .btn-close {
        background: rgba(198, 123, 92, 0.1); border: none; font-size: 1.2rem; cursor: pointer; color: var(--terracotta-dark);
        width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        transition: var(--transition);
    }
    .cart-panel-header .btn-close:hover { background: var(--terracotta-dark); color: var(--white); transform: rotate(90deg); }
    .cart-panel-body { flex: 1; overflow-y: auto; padding: 24px; }
    .cart-item {
        display: flex; align-items: center; gap: 16px; margin-bottom: 20px; padding-bottom: 20px;
        border-bottom: 1px dashed var(--cream-dark);
    }
    .cart-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .cart-item img {
        width: 65px; height: 65px; object-fit: cover; border-radius: var(--radius-sm);
        box-shadow: var(--shadow-sm);
    }
    .cart-item-info { flex: 1; }
    .cart-item-name { font-weight: 700; font-size: 0.95rem; margin-bottom: 6px; color: var(--text-primary); }
    .cart-item-price { font-size: 0.85rem; color: var(--text-muted); font-weight: 500; }
    .cart-item-subtotal { font-weight: 800; font-size: 0.95rem; color: var(--text-primary); }
    .cart-panel-footer {
        padding: 24px; border-top: 1px solid var(--cream-dark); background: var(--white); box-shadow: 0 -4px 15px rgba(0,0,0,0.03);
    }
    .cart-panel-overlay {
        position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
        background: rgba(62, 40, 32, 0.4); backdrop-filter: blur(2px); z-index: 1040;
        opacity: 0; visibility: hidden; transition: all 0.3s ease;
    }
    .cart-panel-overlay.active { opacity: 1; visibility: visible; }
    @media(max-width: 480px) { .cart-panel { width: 100%; right: -100%; } }
</style>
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
            
            // Build the cart items HTML
            const cartItems = resp.cart;
            let html = '';
            for(let id in cartItems) {
                let item = cartItems[id];
                let imgSrc = item.image ? (item.image.startsWith('http') ? item.image : '/storage/'+item.image) : '';
                let imgHtml = imgSrc ? `<img src="${imgSrc}" alt="${item.name}">` : `<div style="width:65px;height:65px;background:var(--cream-dark);display:flex;align-items:center;justify-content:center;border-radius:var(--radius-sm);font-size:1.5rem;">🍽️</div>`;
                
                html += `
                <div class="cart-item">
                    ${imgHtml}
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">${item.quantity} x Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</div>
                    </div>
                    <div class="cart-item-subtotal">Rp ${new Intl.NumberFormat('id-ID').format(item.price * item.quantity)}</div>
                </div>`;
            }
            
            document.getElementById('cartPanelBody').innerHTML = html;
            document.getElementById('cp-count').textContent = resp.count;
            
            // Note: resp.total is the grand total (including tax). If we just want total items price, use resp.subtotal
            document.getElementById('cp-total').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(resp.total);
            
            // Open the panel
            document.getElementById('cartPanel').classList.add('open');
            document.getElementById('cartPanelOverlay').classList.add('active');
            
            showToast(resp.message);
        } catch (e) {
            showToast(e.message, 'error');
        }
    }
    
    function closeCartPanel() {
        document.getElementById('cartPanel').classList.remove('open');
        document.getElementById('cartPanelOverlay').classList.remove('active');
    }
    
    // Optional: Also open cart panel when clicking the main top bar cart badge
    document.getElementById('cartBtn').addEventListener('click', function(e) {
        if(window.innerWidth > 768) { // Only do this intercept on desktop layout if we want, or do it everywhere
            // wait, it is a link. We can let the link work normally, or intercept it to trigger a fetch.
            // Let's keep it as is, so if they want to view full cart they can click the top badge.
        }
    });

</script>
@endsection
