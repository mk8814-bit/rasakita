@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Pembayaran</h2>
                <p>Order #{{ $order->order_number }}</p>
            </div>
        </div>

        <div class="page-content">
            <div style="display:grid;grid-template-columns:1fr 400px;gap:24px;">
                {{-- Payment Section --}}
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-credit-card"></i> Pembayaran Online - Midtrans</h3>
                    </div>
                    <div class="card-body" style="text-align:center;padding:40px;">
                        <div style="width:80px;height:80px;border-radius:50%;background:rgba(198,123,92,0.12);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:2rem;">
                            💳
                        </div>
                        <h3 style="margin-bottom:8px;">Total Pembayaran</h3>
                        <p style="font-size:2rem;font-weight:800;color:var(--terracotta);margin-bottom:24px;">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </p>
                        <p style="color:var(--text-muted);margin-bottom:24px;font-size:0.9rem;">
                            Klik tombol di bawah untuk memulai pembayaran melalui Midtrans.<br>
                            Anda dapat membayar via Transfer Bank, E-Wallet, QRIS, dan lainnya.
                        </p>
                        <button id="payNowBtn" class="btn btn-primary" style="max-width:300px;" onclick="payWithMidtrans()">
                            <i class="fas fa-lock"></i> Bayar Sekarang
                        </button>

                        @if($order->payment && $order->payment->status === 'waiting_approval')
                            <div class="alert alert-success" style="margin-top:24px;">
                                <i class="fas fa-clock"></i>
                                Pembayaran berhasil! Menunggu persetujuan admin keuangan.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Order Details --}}
                <div class="card" style="height:fit-content;">
                    <div class="card-header">
                        <h3><i class="fas fa-receipt"></i> Detail Pesanan</h3>
                    </div>
                    <div class="card-body">
                        <div style="margin-bottom:16px;">
                            <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                                <span style="color:var(--text-muted);font-size:0.85rem;">No. Pesanan</span>
                                <strong style="font-size:0.85rem;">{{ $order->order_number }}</strong>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                                <span style="color:var(--text-muted);font-size:0.85rem;">Tipe</span>
                                <span class="badge badge-terracotta">{{ $order->type === 'dine_in' ? 'Dine In' : 'Takeaway' }}</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--text-muted);font-size:0.85rem;">Status</span>
                                <span class="badge badge-warning">{{ ucfirst($order->status) }}</span>
                            </div>
                        </div>

                        <hr style="border:none;border-top:1px solid var(--cream-dark);margin:12px 0;">

                        @foreach($order->items as $item)
                            <div style="display:flex;justify-content:space-between;padding:8px 0;">
                                <div>
                                    <div style="font-weight:600;font-size:0.85rem;">{{ $item->menu->name }}</div>
                                    <div style="font-size:0.78rem;color:var(--text-muted);">x{{ $item->quantity }} @ Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                                </div>
                                <strong style="font-size:0.85rem;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                            </div>
                        @endforeach

                        <hr style="border:none;border-top:1px solid var(--cream-dark);margin:12px 0;">

                        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:6px;color:var(--text-muted);">
                            <span>Pajak ({{ \App\Models\Setting::getValue('tax', 10) }}%)</span>
                            <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                        </div>
                        <hr style="border:none;border-top:2px solid var(--cream-dark);margin:12px 0;">
                        <div style="display:flex;justify-content:space-between;font-size:1.1rem;">
                            <strong>Total</strong>
                            <strong style="color:var(--terracotta);">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Midtrans Snap JS --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script>
    function payWithMidtrans() {
        // In production, you'd get snap token from server
        // For demo, we simulate the payment callback
        const midtransParams = @json($midtransParams ?? []);

        // Try Midtrans Snap if available
        if (typeof snap !== 'undefined') {
            // You need a snap token from server in production
            // snap.pay(snapToken, { ... });
        }

        // Demo: simulate successful payment
        if (confirm('Simulasi Pembayaran: Apakah Anda ingin melanjutkan pembayaran sebesar Rp ' + formatRupiah({{ (int)$order->total }}).replace('Rp ', '') + '?')) {
            processPayment();
        }
    }

    async function processPayment() {
        try {
            const resp = await apiCall(`/pelanggan/payment/{{ $order->id }}/callback`, 'POST', {
                transaction_id: 'TXN-' + Date.now(),
                order_id: '{{ $order->order_number }}',
                payment_type: 'bank_transfer',
                transaction_status: 'settlement',
                gross_amount: {{ (int)$order->total }}
            });
            showToast('Memproses pembayaran...');
            setTimeout(() => window.location.href = resp.redirect_url, 1500);
        } catch (e) {
            showToast(e.message, 'error');
        }
    }
</script>
@endsection
