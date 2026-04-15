@extends('layouts.app')
@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Pembayaran Berhasil</h2>
                <p>Order #{{ $order->order_number }}</p>
            </div>
        </div>

        <div class="page-content" style="display:flex; justify-content:center; align-items:center; padding:40px 20px;">
            <div class="card" style="max-width:550px; width:100%; text-align:center; padding: 40px 30px;">
                <div style="width:80px; height:80px; background:rgba(76, 175, 80, 0.1); color:var(--success); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:2.5rem; margin:0 auto 24px;">
                    <i class="fas fa-check"></i>
                </div>
                <h2 style="margin-bottom:12px;">Pembayaran Berhasil!</h2>
                <p style="color:var(--text-muted); margin-bottom:30px;">
                    Pesanan Anda dengan nomor seri <strong>#{{ $order->order_number }}</strong> telah berhasil dibayar.
                </p>
                
                <div style="background:var(--cream); padding:20px; border-radius:var(--radius-md); margin-bottom:30px; text-align:left;">
                    <h4 style="margin-bottom:15px; font-size:1.05rem;">Langkah Terakhir: <span style="color:var(--terracotta);">Unggah Bukti Transfer</span></h4>
                    <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:20px;">
                        Silakan unggah tangkapan layar (screenshot) bukti pembayaran atau transaksi berhasil dari aplikasi M-Banking/E-Wallet Anda.
                    </p>
                    <form action="{{ route('pelanggan.payment.upload_proof', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group" style="margin-bottom:20px;">
                            <input type="file" name="payment_proof" class="form-control" accept="image/jpeg,image/png,image/jpg" required style="padding:10px;">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%; font-size:1rem; padding:15px;">
                            Selanjutnya <i class="fas fa-arrow-right" style="margin-left:8px;"></i>
                        </button>
                    </form>
                </div>

                <p style="font-size:0.85rem; color:var(--text-muted);">
                    Data ini digunakan oleh tim keuangan kami untuk memverifikasi transaksi secara lebih cepat.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
