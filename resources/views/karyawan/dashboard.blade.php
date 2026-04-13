@extends('layouts.app')
@section('title', 'Dashboard Karyawan')

@section('styles')
<style>
    .order-pipeline { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .pipeline-column { min-height: 300px; }
    .pipeline-title {
        font-size: 0.9rem; font-weight: 700; padding: 12px 16px;
        border-radius: var(--radius-md) var(--radius-md) 0 0;
        display: flex; align-items: center; gap: 8px;
    }
    .pipeline-title.confirmed { background: rgba(33,150,243,0.12); color: #1565C0; }
    .pipeline-title.preparing { background: rgba(255,152,0,0.12); color: #E65100; }
    .pipeline-title.ready { background: rgba(76,175,80,0.12); color: #2E7D32; }
    .pipeline-body {
        background: var(--cream); border-radius: 0 0 var(--radius-md) var(--radius-md);
        padding: 12px; min-height: 250px;
    }
    .pipeline-card {
        background: var(--white); border-radius: var(--radius-md);
        padding: 16px; margin-bottom: 12px; box-shadow: var(--shadow-sm);
        border-left: 4px solid var(--terracotta); transition: var(--transition);
    }
    .pipeline-card:hover { box-shadow: var(--shadow-md); }
    .pipeline-card .order-type {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 0.72rem; font-weight: 600; padding: 3px 8px;
        border-radius: 12px; background: var(--cream-dark);
    }
    @media (max-width: 768px) { .order-pipeline { grid-template-columns: 1fr; } }
</style>
@endsection

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Pesanan Masuk 📋</h2>
                <p>Kelola pesanan yang perlu disiapkan dan diantar</p>
            </div>
            <div class="top-bar-right">
                <div class="user-info">
                    <div class="user-avatar">@if(auth()->user()->avatar) <img src="{{ asset('storage/' . auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"> @else {{ strtoupper(substr(auth()->user()->name, 0, 1)) }} @endif</div>
                    <div>
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">Karyawan</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-content">
            {{-- Stats --}}
            <div class="stats-grid" style="grid-template-columns:repeat(3, 1fr);">
                <div class="stat-card">
                    <div class="stat-icon warning"><i class="fas fa-fire"></i></div>
                    <div class="stat-value">{{ $totalPendingCount }} <span style="font-size:1rem;color:var(--text-muted);">Pesanan</span></div>
                    <div class="stat-label">Sedang Diproses</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success"><i class="fas fa-check-double"></i></div>
                    <div class="stat-value">{{ $readyCount }} <span style="font-size:1rem;color:var(--text-muted);">Pesanan</span></div>
                    <div class="stat-label">Siap Diantar</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon info"><i class="fas fa-clipboard-check"></i></div>
                    <div class="stat-value">{{ $completedToday }} <span style="font-size:1rem;color:var(--text-muted);">Pesanan</span></div>
                    <div class="stat-label">Selesai Hari Ini</div>
                </div>
            </div>

            {{-- Order Pipeline --}}
            <div class="order-pipeline">
                {{-- Confirmed --}}
                <div class="pipeline-column">
                    <div class="pipeline-title confirmed">
                        <i class="fas fa-inbox"></i> Pesanan Masuk
                        <span class="badge badge-info">{{ $pendingOrders->where('status', 'confirmed')->count() }}</span>
                    </div>
                    <div class="pipeline-body">
                        @foreach($pendingOrders->where('status', 'confirmed') as $order)
                            <div class="pipeline-card">
                                <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:8px;">
                                    <strong style="font-size:0.88rem;">{{ $order->order_number }}</strong>
                                    <span class="order-type">
                                        {{ $order->type === 'dine_in' ? '🍽️ Meja ' . ($order->table->number ?? '-') : '🛵 ' . ($order->delivery_service ?? 'Takeaway') }}
                                    </span>
                                </div>
                                <div style="font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">
                                    <i class="fas fa-user"></i> {{ $order->user->name ?? '-' }}
                                </div>
                                <button class="btn btn-xs btn-outline" style="width:100%;margin:8px 0;font-size:0.75rem" onclick="document.getElementById('details-{{ $order->id }}').style.display = document.getElementById('details-{{ $order->id }}').style.display === 'none' ? 'block' : 'none'">
                                    <i class="fas fa-list"></i> Detail Pesanan
                                </button>
                                <div id="details-{{ $order->id }}" style="display:none;background:var(--cream-dark);padding:8px;border-radius:var(--radius-sm);margin-bottom:8px;">
                                    @foreach($order->items as $item)
                                        <div style="font-size:0.82rem;padding:3px 0;display:flex;justify-content:space-between;border-bottom:1px solid rgba(0,0,0,0.05);">
                                            <span>{{ $item->menu->name ?? '-' }}</span>
                                            <strong>x{{ $item->quantity }}</strong>
                                        </div>
                                    @endforeach
                                </div>
                                @if($order->notes)
                                    <div style="font-size:0.78rem;color:var(--warning);margin-top:6px;">
                                        📝 {{ $order->notes }}
                                    </div>
                                @endif
                                <button class="btn btn-sm btn-warning" style="width:100%;margin-top:12px;" onclick="updateStatus({{ $order->id }}, 'preparing')">
                                    <i class="fas fa-fire"></i> Siapkan
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Preparing --}}
                <div class="pipeline-column">
                    <div class="pipeline-title preparing">
                        <i class="fas fa-fire"></i> Sedang Disiapkan
                        <span class="badge badge-warning">{{ $pendingOrders->where('status', 'preparing')->count() }}</span>
                    </div>
                    <div class="pipeline-body">
                        @foreach($pendingOrders->where('status', 'preparing') as $order)
                            <div class="pipeline-card" style="border-left-color:var(--warning);">
                                <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:8px;">
                                    <strong style="font-size:0.88rem;">{{ $order->order_number }}</strong>
                                    <span class="order-type">
                                        {{ $order->type === 'dine_in' ? '🍽️ Meja ' . ($order->table->number ?? '-') : '🛵 ' . ($order->delivery_service ?? 'Takeaway') }}
                                    </span>
                                </div>
                                @foreach($order->items as $item)
                                    <div style="font-size:0.82rem;padding:3px 0;">
                                        • {{ $item->menu->name ?? '-' }} <strong>x{{ $item->quantity }}</strong>
                                    </div>
                                @endforeach
                                <button class="btn btn-sm btn-success" style="width:100%;margin-top:12px;" onclick="updateStatus({{ $order->id }}, 'ready')">
                                    <i class="fas fa-check"></i> Siap!
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Ready --}}
                <div class="pipeline-column">
                    <div class="pipeline-title ready">
                        <i class="fas fa-concierge-bell"></i> Siap Diantar
                        <span class="badge badge-success">{{ $pendingOrders->where('status', 'ready')->count() }}</span>
                    </div>
                    <div class="pipeline-body">
                        @foreach($pendingOrders->where('status', 'ready') as $order)
                            <div class="pipeline-card" style="border-left-color:var(--success);">
                                <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:8px;">
                                    <strong style="font-size:0.88rem;">{{ $order->order_number }}</strong>
                                    <span class="order-type">
                                        {{ $order->type === 'dine_in' ? '🍽️ Meja ' . ($order->table->number ?? '-') : '🛵 ' . ($order->delivery_service ?? 'Takeaway') }}
                                    </span>
                                </div>
                                <div style="font-size:0.82rem;color:var(--text-muted);">
                                    {{ $order->user->name ?? '-' }}
                                </div>
                                <div style="display:flex;gap:6px;margin-top:12px;">
                                    <button class="btn btn-sm btn-success" style="width:100%;" onclick="updateStatus({{ $order->id }}, 'completed')">
                                        <i class="fas fa-check-double"></i> {{ $order->type === 'dine_in' ? 'Siap di antar' : 'Takeaway' }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function updateStatus(orderId, status) {
        const labels = {preparing:'Siapkan', ready:'Tandai Siap', delivered:'Tandai Diantar', completed:'Selesaikan'};
        if (!confirm(`${labels[status]} pesanan ini?`)) return;
        try {
            const resp = await apiCall(`/karyawan/orders/${orderId}/status`, 'PATCH', { status });
            showToast(resp.message);
            setTimeout(() => location.reload(), 800);
        } catch (e) { showToast(e.message, 'error'); }
    }

    // Auto-refresh every 30s
    setInterval(() => location.reload(), 30000);
</script>
@endsection
