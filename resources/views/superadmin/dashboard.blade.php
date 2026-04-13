@extends('layouts.app')
@section('title', 'Dashboard Super Admin')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Dashboard Super Admin 🛡️</h2>
                <p>Kelola seluruh sistem RasaKita</p>
            </div>
            <div class="top-bar-right">
                <div class="user-info">
                    <div class="user-avatar" style="background:linear-gradient(135deg,#8B5CF6,#6D28D9);">@if(auth()->user()->avatar) <img src="{{ asset('storage/' . auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"> @else {{ strtoupper(substr(auth()->user()->name, 0, 1)) }} @endif</div>
                    <div>
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">Super Admin</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-content">
            {{-- Stats --}}
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon terracotta"><i class="fas fa-users"></i></div>
                    <div class="stat-value">{{ $stats['users'] }}</div>
                    <div class="stat-label">Total Pengguna</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success"><i class="fas fa-utensils"></i></div>
                    <div class="stat-value">{{ $stats['menus'] }}</div>
                    <div class="stat-label">Total Menu</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon info"><i class="fas fa-shopping-bag"></i></div>
                    <div class="stat-value">{{ $stats['orders'] }}</div>
                    <div class="stat-label">Total Pesanan</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning"><i class="fas fa-money-bill-wave"></i></div>
                    <div class="stat-value">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
                    <div class="stat-label">Total Pendapatan</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon danger"><i class="fas fa-chair"></i></div>
                    <div class="stat-value">{{ $stats['tables'] }}</div>
                    <div class="stat-label">Total Meja</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon info"><i class="fas fa-tags"></i></div>
                    <div class="stat-value">{{ $stats['categories'] }}</div>
                    <div class="stat-label">Kategori Menu</div>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                {{-- Recent Users --}}
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-user-plus" style="color:var(--terracotta);"></i> Pengguna Terbaru</h3>
                        <a href="{{ route('superadmin.users') }}" class="btn btn-xs btn-outline">Lihat Semua</a>
                    </div>
                    <div class="card-body" style="padding:0;">
                        <table class="data-table">
                            <thead><tr><th>Nama</th><th>Role</th><th>Tanggal</th></tr></thead>
                            <tbody>
                                @foreach($recentUsers as $user)
                                    <tr>
                                        <td>
                                            <div style="display:flex;align-items:center;gap:8px;">
                                                <div class="user-avatar" style="width:32px;height:32px;font-size:0.7rem;">@if($user->avatar) <img src="{{ asset('storage/' . $user->avatar) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"> @else {{ strtoupper(substr($user->name, 0, 1)) }} @endif</div>
                                                <div>
                                                    <strong style="font-size:0.85rem;">{{ $user->name }}</strong>
                                                    <div style="font-size:0.75rem;color:var(--text-muted);">{{ $user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge badge-terracotta">{{ ucfirst($user->role) }}</span></td>
                                        <td style="font-size:0.82rem;color:var(--text-muted);">{{ $user->created_at->format('d/m/Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Recent Orders --}}
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-receipt" style="color:var(--terracotta);"></i> Pesanan Terbaru</h3>
                    </div>
                    <div class="card-body" style="padding:0;">
                        <table class="data-table">
                            <thead><tr><th>Order</th><th>Pelanggan</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td><strong style="font-size:0.85rem;">{{ $order->order_number }}</strong></td>
                                        <td>{{ $order->user->name ?? '-' }}</td>
                                        <td>
                                            @php $sc = ['pending'=>'warning','confirmed'=>'info','preparing'=>'info','ready'=>'success','completed'=>'success','cancelled'=>'danger']; @endphp
                                            <span class="badge badge-{{ $sc[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="card" style="margin-top:24px;">
                <div class="card-header">
                    <h3><i class="fas fa-bolt" style="color:var(--warning);"></i> Aksi Cepat</h3>
                </div>
                <div class="card-body">
                    <div style="display:flex;gap:12px;flex-wrap:wrap;">
                        <a href="{{ route('superadmin.users') }}" class="btn btn-sm btn-outline"><i class="fas fa-users-cog"></i> Kelola Pengguna</a>
                        <a href="{{ route('superadmin.menus') }}" class="btn btn-sm btn-outline"><i class="fas fa-utensils"></i> Kelola Menu</a>
                        <a href="{{ route('superadmin.categories') }}" class="btn btn-sm btn-outline"><i class="fas fa-tags"></i> Kelola Kategori</a>
                        <a href="{{ route('superadmin.tables') }}" class="btn btn-sm btn-outline"><i class="fas fa-chair"></i> Kelola Meja & QR</a>
                        <a href="{{ route('superadmin.settings') }}" class="btn btn-sm btn-outline"><i class="fas fa-cog"></i> Pengaturan Global</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
