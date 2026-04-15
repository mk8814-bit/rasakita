@extends('layouts.app')
@section('title', 'Detail Pesanan #' . $order->order_number)

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Detail Pesanan #{{ $order->order_number }}</h2>
                <p>Informasi lengkap pesanan Anda</p>
            </div>
            <div class="top-bar-right">
                <a href="{{ route('pelanggan.orders') }}" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </div>

        <div class="page-content">
            <div class="card">
                <div class="card-header">
                    <h3>Status: <strong style="text-transform: uppercase;">{{ str_replace('_', ' ', $order->status) }}</strong></h3>
                    <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="card-body">
                    <p><strong>Tipe Pesanan:</strong> {{ $order->type === 'dine_in' ? 'Dine In' : 'Takeaway' }}</p>
                    @if($order->type === 'dine_in' && $order->table)
                        <p><strong>Meja:</strong> {{ $order->table->name }}</p>
                    @endif
                    @if($order->notes)
                        <p><strong>Catatan:</strong> {{ $order->notes }}</p>
                    @endif

                    <h4 style="margin-top: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Daftar Menu</h4>
                    <table class="data-table mt-2">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->menu->name ?? 'Menu dihapus' }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>x{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: right; border:none; padding-top: 15px;"><strong>Subtotal:</strong></td>
                                <td style="border:none; padding-top: 15px;">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align: right; border:none;"><strong>Pajak (10%):</strong></td>
                                <td style="border:none;">Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align: right; border:none; font-size: 1.2rem; color: var(--terracotta);"><strong>Total:</strong></td>
                                <td style="border:none; font-size: 1.2rem; color: var(--terracotta);"><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
