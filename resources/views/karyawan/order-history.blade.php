@extends('layouts.app')
@section('title', 'Riwayat Pesanan - Karyawan')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Riwayat Pesanan</h2>
                <p>Semua pesanan yang sudah diproses</p>
            </div>
        </div>

        <div class="page-content">
            <div class="search-section" style="margin-bottom:20px;">
                <form method="GET" class="search-bar" style="gap:12px;">
                    <select name="status" class="form-control" style="max-width:200px;">
                        <option value="">Semua Status</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Diantar</option>
                    </select>
                    <input type="date" name="date" class="form-control" style="max-width:200px;" value="{{ request('date') }}">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter"></i> Filter</button>
                </form>
            </div>

            <div class="card">
                <div class="card-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Order</th>
                                <th>Pelanggan</th>
                                <th>Tipe</th>
                                <th>Items</th>
                                <th>Status</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                    <td>{{ $order->user->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-terracotta">
                                            {{ $order->type === 'dine_in' ? '🍽️ Dine In' : '🛵 Takeaway' }}
                                        </span>
                                    </td>
                                    <td>
                                        @foreach($order->items as $item)
                                            <div style="font-size:0.82rem;">{{ $item->menu->name ?? '-' }} x{{ $item->quantity }}</div>
                                        @endforeach
                                    </td>
                                    <td>
                                        @php $sc = ['completed'=>'success','delivered'=>'info','cancelled'=>'danger','pending'=>'warning','confirmed'=>'info','preparing'=>'warning','ready'=>'success']; @endphp
                                        <span class="badge badge-{{ $sc[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td style="font-size:0.82rem;color:var(--text-muted);">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="empty-state"><p>Tidak ada data</p></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="pagination">{{ $orders->links() }}</div>
        </div>
    </div>
</div>
@endsection
