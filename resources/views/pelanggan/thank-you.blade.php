@extends('layouts.app')
@section('title', 'Terima Kasih - ' . ($global_settings['restaurant_name'] ?? 'RasaKita'))

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Transaksi Berhasil</h2>
            </div>
            <div class="top-bar-right">
                <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-sm btn-outline"><i class="fas fa-home"></i> Beranda</a>
            </div>
        </div>

        <div class="page-content" style="display: flex; align-items: center; justify-content: center; min-height: 70vh;">
            <div class="card" style="max-width: 600px; width: 100%; text-align: center; padding: 50px 30px; box-shadow: 0 10px 30px rgba(198,123,92,0.1); border-radius: 20px;">
                <div style="width: 100px; height: 100px; background: #4CAF50; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; margin: 0 auto 30px; box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);">
                    <i class="fas fa-check"></i>
                </div>
                
                <h1 style="color: var(--text-primary); margin-bottom: 10px; font-size: 2.2rem; font-weight: 800;">
                    @if($order->payment && $order->payment->status === 'pending')
                        Pesanan Berhasil Dicatat!
                    @else
                        Terima Kasih!
                    @endif
                </h1>
                <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 30px; line-height: 1.6;">
                    Telah berbelanja di <strong style="color: var(--terracotta);">{{ $global_settings['restaurant_name'] ?? 'Toko RasaKita' }}</strong>.<br>
                    @if($order->payment && $order->payment->status === 'pending')
                        Satu langkah lagi! Upload bukti pembayaran Anda untuk pesanan <strong>#{{ $order->order_number }}</strong> agar pesanan dapat segera diproses.
                    @else
                        Pembayaran Anda untuk pesanan <strong>#{{ $order->order_number }}</strong> telah kami terima dan pesanan Anda sedang kami proses.
                    @endif
                </p>

                <div style="background: var(--cream); border-radius: 12px; padding: 20px; margin-bottom: 30px; display: inline-block; text-align: left; width: 100%; max-width: 400px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="color: var(--text-muted);">Total Pembayaran</span>
                        <strong style="color: var(--terracotta);">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="color: var(--text-muted);">Status Pesanan</span>
                        <span class="badge badge-warning" style="background: #4CAF50; color: white;"><i class="fas fa-fire-burner"></i> Sedang Diproses</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-muted);">Tipe Pesanan</span>
                        <strong>{{ $order->type === 'dine_in' ? 'Dine In' : 'Takeaway' }}</strong>
                    </div>
                </div>

                @if($order->payment && $order->payment->status === 'pending')
                    <div style="background: rgba(198, 123, 92, 0.05); border: 1px dashed var(--terracotta); border-radius: 12px; padding: 25px; margin-bottom: 30px; text-align: left; margin-left: auto; margin-right: auto; max-width: 400px;">
                        <h4 style="margin-bottom: 15px; color: var(--text-secondary); font-size: 1.1rem; text-align: center;"><i class="fas fa-camera"></i> Upload Bukti Pembayaran</h4>
                        <form action="{{ route('pelanggan.payment.upload', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="font-size: 0.9rem; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 8px;">Pilih Gambar Struk/Bukti Transfer</label>
                                <input type="file" name="payment_proof" required style="display: block; width: 100%; padding: 10px; font-size: 1rem; cursor: pointer; border: 1px solid #ddd; border-radius: var(--radius-md); background: #fff;" accept="image/*">
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.05rem; padding: 12px;"><i class="fas fa-upload"></i> Konfirmasi Pembayaran</button>
                        </form>
                    </div>
                @elseif($order->payment && $order->payment->status === 'waiting_approval')
                    <div class="alert alert-success" style="margin-bottom: 30px; text-align: center; border-radius: 8px; padding: 15px; max-width: 400px; margin-left: auto; margin-right: auto;">
                        <i class="fas fa-clock"></i> Bukti pembayaran telah diunggah! Sedang diverifikasi admin.
                    </div>
                @endif

                <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <a href="{{ route('pelanggan.orders.detail', $order->id) }}" class="btn btn-outline" style="border-radius: 30px; padding: 12px 30px;"><i class="fas fa-receipt"></i> Detail Pesanan</a>
                    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-primary" style="border-radius: 30px; padding: 12px 30px;"><i class="fas fa-arrow-right"></i> Temukan Menu Lain</a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Rating Modal --}}
<div class="modal-overlay" id="ratingModal" style="display: none; align-items: center; justify-content: center; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div class="modal" style="background: white; border-radius: 12px; padding: 20px; width: 90%; max-width: 500px; max-height: 80vh; overflow-y: auto;">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">
            <h3 style="margin: 0;">Beri Rating Pesanan Anda</h3>
            <button onclick="closeRatingModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body">
            <p style="margin-bottom: 15px; color: var(--text-muted);">Bagaimana makanan/minuman yang Anda pesan? Yuk beri rating!</p>
            @foreach($order->items as $item)
            @if($item->menu)
            <div style="border: 1px solid #eee; border-radius: 8px; padding: 15px; margin-bottom: 15px;">
                <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px;">
                    <div style="width: 50px; height: 50px; border-radius: 8px; background: #eee; overflow: hidden;">
                        @if($item->menu->image)
                            <img src="{{ Str::startsWith($item->menu->image, 'http') ? $item->menu->image : asset('storage/' . $item->menu->image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">🍽️</div>
                        @endif
                    </div>
                    <div>
                        <strong style="display: block;">{{ $item->menu->name }}</strong>
                        <span style="font-size: 0.85rem; color: var(--text-muted);">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    </div>
                </div>
                <form onsubmit="submitItemRating(event, {{ $item->menu->id }}, {{ $order->id }})" id="ratingForm-{{ $item->menu->id }}">
                    <div style="margin-bottom: 10px; display: flex; gap: 5px; font-size: 1.5rem; color: #ffc107;" class="star-rating-select" id="star-select-{{ $item->menu->id }}">
                        <i class="far fa-star" onclick="setStar({{ $item->menu->id }}, 1)" style="cursor: pointer;"></i>
                        <i class="far fa-star" onclick="setStar({{ $item->menu->id }}, 2)" style="cursor: pointer;"></i>
                        <i class="far fa-star" onclick="setStar({{ $item->menu->id }}, 3)" style="cursor: pointer;"></i>
                        <i class="far fa-star" onclick="setStar({{ $item->menu->id }}, 4)" style="cursor: pointer;"></i>
                        <i class="far fa-star" onclick="setStar({{ $item->menu->id }}, 5)" style="cursor: pointer;"></i>
                    </div>
                    <input type="hidden" id="rating-val-{{ $item->menu->id }}" required>
                    <textarea class="form-control" id="review-{{ $item->menu->id }}" placeholder="Tulis ulasan Anda (opsional)..." rows="2" style="width: 100%; margin-bottom: 10px;"></textarea>
                    <button type="submit" class="btn btn-sm btn-primary" style="width: 100%;">Kirim Ulasan</button>
                </form>
            </div>
            @endif
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function setStar(menuId, rating) {
        document.getElementById(`rating-val-${menuId}`).value = rating;
        const container = document.getElementById(`star-select-${menuId}`);
        const stars = container.querySelectorAll('i');
        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.replace('far', 'fas');
            } else {
                star.classList.replace('fas', 'far');
            }
        });
    }

    async function submitItemRating(e, menuId, orderId) {
        e.preventDefault();
        const rating = document.getElementById(`rating-val-${menuId}`).value;
        const review = document.getElementById(`review-${menuId}`).value;
        
        if (!rating) {
            alert('Pilih bintang terlebih dahulu!');
            return;
        }

        try {
            const resp = await fetch(`/pelanggan/orders/${orderId}/review`, {
                method: 'POST',
                headers: { 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    menu_id: menuId,
                    rating: rating,
                    comment: review
                })
            });
            const json = await resp.json();
            if (!resp.ok) throw new Error(json.message || 'Error');
            alert(json.message);
            document.getElementById(`ratingForm-${menuId}`).innerHTML = '<div style="color: green; text-align: center; padding: 10px;"><i class="fas fa-check-circle"></i> Terima kasih atas ulasan Anda!</div>';
        } catch (err) {
            alert(err.message);
        }
    }

    function closeRatingModal() {
        document.getElementById('ratingModal').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Show rating modal on load if not rated yet for this order. We use localStorage.
        const orderId = "{{ $order->id }}";
        const hasRated = localStorage.getItem(`rated_order_${orderId}`);
        if (!hasRated) {
            setTimeout(() => {
                document.getElementById('ratingModal').style.display = 'flex';
                localStorage.setItem(`rated_order_${orderId}`, 'true');
            }, 1000);
        }
    });
</script>
@endsection
