@extends('layouts.app')
@section('title', 'Favorit Saya')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Menu Favorit Saya</h2>
                <p>Koleksi menu favorit Anda</p>
            </div>
            <div class="top-bar-right">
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
            @if($favorites->count() > 0)
                <div class="menu-grid">
                    @foreach($favorites as $fav)
                        <div class="menu-card" id="fav-card-{{ $fav->menu->id }}">
                            <div class="menu-card-image">
                                @if($fav->menu->image)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($fav->menu->image, 'http') ? $fav->menu->image : asset('storage/' . $fav->menu->image) }}" alt="{{ $fav->menu->name }}">
                                @else
                                    {{ $fav->menu->category->icon ?? '🍽️' }}
                                @endif
                                <button class="menu-card-favorite active" onclick="removeFavorite({{ $fav->menu->id }})">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                            <div class="menu-card-body">
                                <div class="menu-card-category">{{ $fav->menu->category->name ?? '' }}</div>
                                <h3 class="menu-card-name">{{ $fav->menu->name }}</h3>
                                <p class="menu-card-desc">{{ $fav->menu->description }}</p>
                                <div class="menu-card-footer">
                                    <span class="menu-card-price">Rp {{ number_format($fav->menu->price, 0, ',', '.') }}</span>
                                    <div class="menu-card-rating">
                                        <i class="fas fa-star"></i>
                                        <span>{{ number_format($fav->menu->avg_rating, 1) }}</span>
                                    </div>
                                </div>
                                <button class="btn-add-cart" onclick="addToCart({{ $fav->menu->id }})">
                                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="far fa-heart"></i>
                    <p>Belum ada menu favorit. Eksplor menu dan tambahkan favoritmu!</p>
                    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-primary btn-sm" style="margin-top:16px;">Eksplor Menu</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function removeFavorite(menuId) {
        try {
            await apiCall(`/pelanggan/favorite/${menuId}`, 'POST');
            document.getElementById(`fav-card-${menuId}`).style.display = 'none';
            showToast('Dihapus dari favorit', 'info');
        } catch (e) {
            showToast(e.message, 'error');
        }
    }

    async function addToCart(menuId) {
        try {
            const resp = await apiCall(`/pelanggan/cart/add/${menuId}`, 'POST');
            showToast(resp.message);
        } catch (e) {
            showToast(e.message, 'error');
        }
    }
</script>
@endsection
