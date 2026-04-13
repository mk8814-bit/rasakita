@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Dashboard Admin Keuangan</h2>
                <p>{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="top-bar-right">
                <div class="period-toggle">
                    <a href="{{ route('admin.dashboard', ['period' => 'monthly', 'year' => $year, 'month' => $month]) }}" class="{{ $period === 'monthly' ? 'active' : '' }}">Bulanan</a>
                    <a href="{{ route('admin.dashboard', ['period' => 'yearly', 'year' => $year]) }}" class="{{ $period === 'yearly' ? 'active' : '' }}">Tahunan</a>
                </div>
                <div class="user-info">
                    <div class="user-avatar">@if(auth()->user()->avatar) <img src="{{ asset('storage/' . auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"> @else {{ strtoupper(substr(auth()->user()->name, 0, 1)) }} @endif</div>
                    <div>
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">Admin Keuangan</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-content">
            {{-- Stats --}}
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon terracotta"><i class="fas fa-money-bill-wave"></i></div>
                    <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    <div class="stat-label">Total Pendapatan {{ $period === 'monthly' ? 'Bulan Ini' : 'Tahun Ini' }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon info"><i class="fas fa-shopping-bag"></i></div>
                    <div class="stat-value">{{ $totalOrdersCount }}</div>
                    <div class="stat-label">Total Pesanan</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning"><i class="fas fa-clock"></i></div>
                    <div class="stat-value">{{ $pendingPayments->count() }}</div>
                    <div class="stat-label">Menunggu Persetujuan</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success"><i class="fas fa-chart-line"></i></div>
                    <div class="stat-value">{{ $totalOrdersCount > 0 ? 'Rp ' . number_format($totalRevenue / max($totalOrdersCount, 1), 0, ',', '.') : '0' }}</div>
                    <div class="stat-label">Rata-rata per Pesanan</div>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px;">
                {{-- Revenue Chart --}}
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-bar" style="color:var(--terracotta);"></i> Grafik Pendapatan</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="250"></canvas>
                    </div>
                </div>

                {{-- Pending Payments --}}
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-exclamation-circle" style="color:var(--warning);"></i> Pembayaran Menunggu Approval</h3>
                        <span class="badge badge-warning">{{ $pendingPayments->count() }}</span>
                    </div>
                    <div class="card-body" style="max-height:350px;overflow-y:auto;">
                        @forelse($pendingPayments as $payment)
                            <div style="background:var(--cream);border-radius:var(--radius-md);padding:16px;margin-bottom:12px;">
                                <div style="display:flex;justify-content:space-between;align-items:start;">
                                    <div>
                                        <strong style="font-size:0.9rem;">{{ $payment->order->order_number }}</strong>
                                        <div style="font-size:0.78rem;color:var(--text-muted);">{{ $payment->order->user->name ?? '-' }}</div>
                                        <div style="font-size:0.78rem;color:var(--text-muted);">{{ $payment->created_at->format('d/m/Y H:i') }}</div>
                                    </div>
                                    <strong style="color:var(--terracotta);">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                                </div>
                                <div style="display:flex;gap:8px;margin-top:12px;">
                                    @if($payment->payment_proof)
                                        <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank" class="btn btn-xs btn-outline-primary" style="margin-right:4px;">
                                            <i class="fas fa-image"></i> Lihat Bukti
                                        </a>
                                    @endif
                                    <button class="btn btn-xs btn-success" onclick="approvePayment({{ $payment->id }})">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                    <button class="btn btn-xs btn-danger" onclick="rejectPayment({{ $payment->id }})">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:30px;">
                                <i class="fas fa-check-circle" style="color:var(--success);font-size:2rem;"></i>
                                <p style="font-size:0.88rem;">Tidak ada pembayaran menunggu</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Recent Orders --}}
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-history" style="color:var(--terracotta);"></i> Pesanan Terbaru</h3>
                </div>
                <div class="card-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Order</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status Order</th>
                                <th>Status Bayar</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                    <td>{{ $order->user->name ?? '-' }}</td>
                                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td>
                                        @php $sc = ['pending'=>'warning','confirmed'=>'info','preparing'=>'info','ready'=>'success','delivered'=>'success','completed'=>'success','cancelled'=>'danger']; @endphp
                                        <span class="badge badge-{{ $sc[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td>
                                        @if($order->payment)
                                            @php $pc = ['pending'=>'warning','waiting_approval'=>'info','approved'=>'success','paid'=>'success','failed'=>'danger']; @endphp
                                            <span class="badge badge-{{ $pc[$order->payment->status] ?? 'secondary' }}">{{ ucfirst(str_replace('_', ' ', $order->payment->status)) }}</span>
                                        @else
                                            <span class="badge badge-secondary">-</span>
                                        @endif
                                    </td>
                                    <td style="font-size:0.82rem;color:var(--text-muted);">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Revenue Chart
    const chartData = @json($chartData);
    const labels = chartData.map(d => '{{ $period }}' === 'monthly' ? 'Tgl ' + d.day : 'Bln ' + d.month);
    const values = chartData.map(d => d.total);

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan',
                data: values,
                backgroundColor: 'rgba(198, 123, 92, 0.6)',
                borderColor: 'rgba(198, 123, 92, 1)',
                borderWidth: 1,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + new Intl.NumberFormat('id-ID').format(v) } }
            }
        }
    });

    async function approvePayment(id) {
        if (!confirm('Setujui pembayaran ini?')) return;
        try {
            await apiCall(`/admin/payments/${id}/approve`, 'POST');
            showToast('Pembayaran disetujui ✅');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }

    async function rejectPayment(id) {
        if (!confirm('Tolak pembayaran ini?')) return;
        try {
            await apiCall(`/admin/payments/${id}/reject`, 'POST');
            showToast('Pembayaran ditolak', 'error');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }
</script>
@endsection
