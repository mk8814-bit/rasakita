@extends('layouts.app')
@section('title', 'Riwayat Pesanan')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Riwayat Pesanan</h2>
                <p>Semua pesanan Anda</p>
            </div>
        </div>

        <div class="page-content">
            @if($orders->count() > 0)
                @foreach($orders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <strong style="font-size:1rem;">{{ $order->order_number }}</strong>
                                <div style="font-size:0.82rem;color:var(--text-muted);margin-top:4px;">
                                    <i class="far fa-clock"></i> {{ $order->created_at->format('d M Y, H:i') }}
                                    &nbsp;|&nbsp;
                                    {{ $order->type === 'dine_in' ? '🍽️ Dine In' : '🛵 Takeaway' }}
                                </div>
                            </div>
                            <div style="text-align:right;">
                                @php
                                    $statusColors = [
                                        'pending' => 'warning', 'confirmed' => 'info', 'preparing' => 'info',
                                        'ready' => 'success', 'delivered' => 'success', 'completed' => 'success', 'cancelled' => 'danger'
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'preparing' => 'Disiapkan',
                                        'ready' => 'Siap', 'delivered' => 'Diantar', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'
                                    ];
                                @endphp
                                <span class="badge badge-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                    {{ $statusLabels[$order->status] ?? $order->status }}
                                </span>
                                @if($order->payment)
                                    <div style="margin-top:6px;">
                                        @php
                                            $payColors = ['pending' => 'warning', 'waiting_approval' => 'info', 'approved' => 'success', 'paid' => 'success', 'failed' => 'danger'];
                                            $payLabels = ['pending' => 'Belum Bayar', 'waiting_approval' => 'Menunggu Approval', 'approved' => 'Disetujui', 'paid' => 'Lunas', 'failed' => 'Gagal'];
                                        @endphp
                                        <span class="badge badge-{{ $payColors[$order->payment->status] ?? 'secondary' }}" style="font-size:0.7rem;">
                                            💳 {{ $payLabels[$order->payment->status] ?? $order->payment->status }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="order-items-list">
                            @foreach($order->items as $item)
                                <div class="order-item-row">
                                    <div>
                                        <span style="font-weight:600;">{{ $item->menu->name ?? 'Menu dihapus' }}</span>
                                        <span style="color:var(--text-muted);font-size:0.82rem;"> x{{ $item->quantity }}</span>
                                    </div>
                                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;padding-top:16px;border-top:2px solid var(--cream-dark);">
                            <strong style="font-size:1.1rem;color:var(--terracotta);">Total: Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                            <div style="display:flex;gap:8px;">
                                @if($order->payment && $order->payment->status === 'pending')
                                    <a href="{{ route('pelanggan.payment', $order->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-credit-card"></i> Bayar
                                    </a>
                                @endif
                                @if($order->status === 'completed')
                                    <button class="btn btn-sm btn-outline" onclick="openReviewModal({{ $order->id }}, {{ json_encode($order->items->map(fn($i) => ['id' => $i->menu_id, 'name' => $i->menu->name ?? ''])) }})">
                                        <i class="fas fa-star"></i> Review
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="pagination">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <p>Belum ada pesanan. Mulai pesan sekarang!</p>
                    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-primary btn-sm" style="margin-top:16px;">Eksplor Menu</a>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Review Modal --}}
<div class="modal-overlay" id="reviewModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-star" style="color:var(--warning);"></i> Beri Review</h3>
            <button class="modal-close" onclick="closeModal('reviewModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body" id="reviewModalBody"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openReviewModal(orderId, items) {
        let html = '';
        items.forEach(item => {
            html += `
                <div style="background:var(--cream);border-radius:var(--radius-md);padding:16px;margin-bottom:12px;">
                    <strong>${item.name}</strong>
                    <div style="display:flex;gap:4px;margin:8px 0;" id="stars-${item.id}">
                        ${[1,2,3,4,5].map(s => `<button onclick="setRating(${item.id}, ${s})" style="background:none;border:none;font-size:1.5rem;cursor:pointer;color:${s <= 5 ? 'var(--warning)' : '#ddd'};" data-star="${s}">★</button>`).join('')}
                    </div>
                    <input type="hidden" id="rating-${item.id}" value="5">
                    <textarea class="form-control" id="comment-${item.id}" placeholder="Tulis komentar..." rows="2" style="font-size:0.85rem;"></textarea>
                    <button class="btn btn-sm btn-primary" style="margin-top:8px;" onclick="submitReview(${orderId}, ${item.id})">
                        <i class="fas fa-paper-plane"></i> Kirim
                    </button>
                </div>
            `;
        });
        document.getElementById('reviewModalBody').innerHTML = html;
        openModal('reviewModal');
    }

    function setRating(menuId, rating) {
        document.getElementById(`rating-${menuId}`).value = rating;
        const stars = document.getElementById(`stars-${menuId}`).querySelectorAll('button');
        stars.forEach(s => {
            s.style.color = parseInt(s.dataset.star) <= rating ? 'var(--warning)' : '#ddd';
        });
    }

    async function submitReview(orderId, menuId) {
        try {
            await apiCall(`/pelanggan/orders/${orderId}/review`, 'POST', {
                menu_id: menuId,
                rating: parseInt(document.getElementById(`rating-${menuId}`).value),
                comment: document.getElementById(`comment-${menuId}`).value,
            });
            showToast('Review berhasil dikirim! ⭐');
        } catch (e) { showToast(e.message, 'error'); }
    }
</script>
@endsection
