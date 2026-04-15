@extends('layouts.app')
@section('title', 'Terima Kasih')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Pesanan Diproses</h2>
            </div>
        </div>

        <div class="page-content" style="display:flex; justify-content:center; align-items:center; padding:40px 20px;">
            <div class="card" style="max-width:550px; width:100%; text-align:center; padding: 50px 30px;">
                <div style="width:100px; height:100px; margin:0 auto 24px;">
                    <div style="width:100%; height:100%; background:var(--terracotta-lighter); color:var(--terracotta-dark); border-radius:30%; display:flex; align-items:center; justify-content:center; font-size:3rem; transform:rotate(-10deg);">
                        <i class="fas fa-heart"></i>
                    </div>
                </div>
                <h2 style="margin-bottom:15px; font-size:1.8rem; font-weight:800; color:var(--text-primary);">Terima Kasih Banyak!</h2>
                <p style="color:var(--text-muted); margin-bottom:30px; line-height:1.6; font-size:1.05rem;">
                    Senang rasanya Anda mempercayakan pesanan <strong>#{{ $order->order_number }}</strong> Anda kepada RasaKita.<br><br>
                    Kami telah menerima bukti pembayaran Anda, dan tim kami sedang memeriksanya. Mohon menunggu dengan sabar, kami akan memproses pesanan Anda secepatnya!
                </p>
                <div style="display:flex; flex-direction:column; gap:15px; justify-content:center; max-width:300px; margin:0 auto;">
                    <a href="{{ route('pelanggan.orders') }}" class="btn btn-primary" style="padding:15px;">
                        <i class="fas fa-list-alt"></i> Lihat Pesanan Saya
                    </a>
                    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-outline" style="padding:15px;">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
