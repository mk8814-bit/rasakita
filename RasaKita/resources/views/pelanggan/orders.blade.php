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
            @if($activeOrder)
            <div class="active-order-status" style="background: white; border-radius: 12px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #4CAF50;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h3 style="margin: 0; font-size: 1.2rem; color: #333; font-weight: 700;"><i class="fas fa-receipt" style="color: #4CAF50; margin-right: 8px;"></i> Pesanan Aktif #{{ $activeOrder->order_number }}</h3>
                    <a href="{{ route('pelanggan.orders.detail', $activeOrder->id) }}" class="btn btn-sm btn-outline-primary" style="font-size: 0.85rem; padding: 5px 12px; border: 1px solid #4CAF50; color: #4CAF50; border-radius: 20px; text-decoration: none;">Detail Pesanan</a>
                </div>
                
                @php
                    $steps = [
                        'pending' => ['icon' => 'fa-clock', 'label' => 'Menunggu Pembayaran'],
                        'confirmed' => ['icon' => 'fa-check-circle', 'label' => 'Dikonfirmasi'],
                        'processing' => ['icon' => 'fa-fire-burner', 'label' => 'Sedang Dimasak'],
                        'delivering' => ['icon' => 'fa-motorcycle', 'label' => 'Sedang Diantar'],
                        'ready_for_pickup' => ['icon' => 'fa-bag-shopping', 'label' => 'Siap Diambil']
                    ];
                    
                    $statusKeys = array_keys($steps);
                    $currentStatusIndex = array_search($activeOrder->status, $statusKeys);
                    if($currentStatusIndex === false) {
                       $currentStatusIndex = 0; // fallback
                    }
                @endphp
                
                <div class="stepper-wrapper" style="position: relative; padding: 0 20px;">
                    <!-- Line behind the steps -->
                    <div style="position: absolute; top: 20px; left: 50px; right: 50px; height: 4px; background: #eee; z-index: 1;"></div>
                    <!-- Active Status Line -->
                    <div style="position: absolute; top: 20px; left: 50px; height: 4px; background: #4CAF50; z-index: 2; width: {{ $currentStatusIndex > 0 ? ($currentStatusIndex / (count($steps) - 1)) * 100 : 0 }}%; transition: width 0.5s ease-in-out;"></div>
                    
                    <div class="stepper-steps" style="display: flex; justify-content: space-between; position: relative; z-index: 3;">
                        @php $i = 0; @endphp
                        @foreach($steps as $key => $step)
                            @php 
                                $isActive = $i <= $currentStatusIndex; 
                                $isCurrent = $activeOrder->status == $key;
                            @endphp
                            <div class="step-item" style="display: flex; flex-direction: column; align-items: center; width: 100px; text-align: center;">
                                <div class="step-icon" style="width: 45px; height: 45px; border-radius: 50%; background: {{ $isActive ? '#4CAF50' : '#fff' }}; color: {{ $isActive ? '#fff' : '#ccc' }}; border: 3px solid {{ $isActive ? '#4CAF50' : '#eee' }}; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-bottom: 10px; transition: all 0.3s ease; {{ $isCurrent ? 'box-shadow: 0 0 0 5px rgba(76, 175, 80, 0.2); transform: scale(1.1);' : '' }}">
                                    <i class="fas {{ $step['icon'] }}"></i>
                                </div>
                                <span style="font-size: 0.85rem; color: {{ $isCurrent ? '#333' : ($isActive ? '#666' : '#aaa') }}; font-weight: {{ $isCurrent ? '700' : ($isActive ? '600' : '500') }}; line-height: 1.3;">{{ $step['label'] }}</span>
                            </div>
                            @php $i++; @endphp
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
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
