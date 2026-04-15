@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Keranjang Belanja</h2>
                <p>Review pesanan Anda sebelum checkout</p>
            </div>
            <div class="top-bar-right">
                <div class="user-info">
                    <div class="user-avatar">@if(auth()->user()->avatar) <img src="{{ asset('storage/' . auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"> @else {{ strtoupper(substr(auth()->user()->name, 0, 1)) }} @endif</div>
                </div>
            </div>
        </div>

        <div class="page-content">
            @php $cart = session('cart', []); @endphp

            @if(count($cart) > 0)
                <div class="card" style="margin-bottom:24px;">
                    <div class="card-header">
                        <h3><i class="fas fa-shopping-cart"></i> Item di Keranjang</h3>
                        <span class="badge badge-terracotta">{{ count($cart) }} item</span>
                    </div>
                    <div class="card-body" style="padding:0;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cartBody">
                                @php $grandTotal = 0; @endphp
                                @foreach($cart as $id => $item)
                                    @php $subtotal = $item['price'] * $item['quantity']; $grandTotal += $subtotal; @endphp
                                    <tr id="cart-row-{{ $id }}">
                                        <td>
                                            <div style="display:flex;align-items:center;gap:12px;">
                                                <div style="width:48px;height:48px;border-radius:10px;background:var(--cream-dark);display:flex;align-items:center;justify-content:center;font-size:1.5rem;overflow:hidden;">
                                                    @if(!empty($item['image']))
                                                        <img src="{{ \Illuminate\Support\Str::startsWith($item['image'], 'http') ? $item['image'] : asset('storage/' . $item['image']) }}" style="width:100%;height:100%;object-fit:cover;">
                                                    @else
                                                        🍽️
                                                    @endif
                                                </div>
                                                <strong>{{ $item['name'] }}</strong>
                                            </div>
                                        </td>
                                        <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                        <td>
                                            <div style="display:flex;align-items:center;gap:8px;">
                                                <button class="btn btn-xs btn-secondary" onclick="updateQty({{ $id }}, -1)">−</button>
                                                <span id="qty-{{ $id }}" style="font-weight:700;min-width:20px;text-align:center;">{{ $item['quantity'] }}</span>
                                                <button class="btn btn-xs btn-secondary" onclick="updateQty({{ $id }}, 1)">+</button>
                                            </div>
                                        </td>
                                        <td><strong id="sub-{{ $id }}">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></td>
                                        <td>
                                            <button class="btn btn-xs btn-danger" onclick="removeItem({{ $id }})"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card" style="max-width:400px; margin-left:auto;">
                    <div class="card-body">
                        <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
                            <span>Subtotal</span>
                            <strong id="grandTotal">Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>
                        </div>
                        @php $taxRate = \App\Models\Setting::getValue('tax_percentage', 10); @endphp
                        <div style="display:flex;justify-content:space-between;margin-bottom:12px;color:var(--text-muted);">
                            <span>Pajak ({{ $taxRate }}%)</span>
                            <span id="taxTotal">Rp {{ number_format($grandTotal * ($taxRate / 100), 0, ',', '.') }}</span>
                        </div>
                        <hr style="border:none;border-top:2px solid var(--cream-dark);margin:16px 0;">
                        <div style="display:flex;justify-content:space-between;font-size:1.15rem;">
                            <strong>Total</strong>
                            <strong style="color:var(--terracotta);" id="finalTotal">Rp {{ number_format($grandTotal * 1.1, 0, ',', '.') }}</strong>
                        </div>
                        <a href="{{ route('pelanggan.checkout') }}" class="btn btn-primary" style="width:100%;margin-top:20px;">
                            <i class="fas fa-arrow-right"></i> Checkout
                        </a>
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <p>Keranjang masih kosong. Yuk mulai pesan!</p>
                    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-primary btn-sm" style="margin-top:16px;">Eksplor Menu</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let cartData = @json(session('cart', []));

    async function updateQty(id, delta) {
        const current = parseInt(document.getElementById(`qty-${id}`).textContent);
        const newQty = Math.max(1, current + delta);
        try {
            await apiCall(`/pelanggan/cart/update/${id}`, 'PATCH', { quantity: newQty });
            document.getElementById(`qty-${id}`).textContent = newQty;
            location.reload();
        } catch (e) { showToast(e.message, 'error'); }
    }

    async function removeItem(id) {
        try {
            await apiCall(`/pelanggan/cart/remove/${id}`, 'DELETE');
            document.getElementById(`cart-row-${id}`).remove();
            showToast('Item dihapus dari keranjang');
            location.reload();
        } catch (e) { showToast(e.message, 'error'); }
    }
</script>
@endsection
