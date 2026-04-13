@extends('layouts.app')
@section('title', 'Instruksi Pembayaran')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Instruksi Pembayaran</h2>
                <p>Upload Bukti Pembayaran untuk Order #{{ $order->order_number }}</p>
            </div>
            <div class="top-bar-right">
                <a href="{{ route('pelanggan.payment', $order->id) }}" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </div>

        <div class="page-content">
            <div style="display:grid;grid-template-columns:1fr 450px;gap:24px;">
                {{-- Payment Details & Form --}}
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-university"></i> Transfer Rekening Manual</h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info" style="margin-bottom:24px; padding: 20px;">
                            <h4 style="margin-top:0; margin-bottom: 10px;"><i class="fas fa-info-circle"></i> Segera lakukan pembayaran sebesar:</h4>
                            <span style="font-size:2rem;font-weight:800;color:var(--terracotta);">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                        
                        <div style="background:var(--cream);border-radius:var(--radius-md);padding:24px;margin-bottom:24px;">
                            <div style="margin-bottom:16px;">
                                <div style="color:var(--text-muted);font-size:0.85rem;margin-bottom:4px;">Bank BCA</div>
                                <div style="font-weight:700;font-size:1.2rem;">8123 4567 890</div>
                                <div>a.n. Warung RasaKita</div>
                            </div>
                            <div>
                                <div style="color:var(--text-muted);font-size:0.85rem;margin-bottom:4px;">Bank Mandiri</div>
                                <div style="font-weight:700;font-size:1.2rem;">110 00 1234567 8</div>
                                <div>a.n. Warung RasaKita</div>
                            </div>
                        </div>

                        <hr style="margin: 24px 0; border: 0; border-top: 1px solid var(--cream-dark);">
                        
                        <a href="{{ route('pelanggan.thank-you', $order->id) }}" class="btn btn-primary" style="width: 100%; text-align: center; font-size: 1.05rem; padding: 12px; display: inline-block;">
                            <i class="fas fa-check-circle"></i> Saya Sudah Transfer / Lanjut
                        </a>
                    </div>
                </div>

                <div>
                {{-- Order Summary --}}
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
                            <span>Pajak (10%)</span>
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
</div>
@endsection
