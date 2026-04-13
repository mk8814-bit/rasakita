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
        </div>

        <div class="page-content">
            <div class="active-order-status" style="background: white; border-radius: 12px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid {{ $order->status === 'cancelled' ? '#f44336' : '#4CAF50' }};">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h3 style="margin: 0; font-size: 1.2rem; color: #333; font-weight: 700;">
                        <i class="fas fa-receipt" style="color: {{ $order->status === 'cancelled' ? '#f44336' : '#4CAF50' }}; margin-right: 8px;"></i>
                        #{{ $order->order_number }}
                    </h3>
                    <a href="{{ route('pelanggan.orders') }}" style="font-size: 0.85rem; padding: 5px 15px; border: 1px solid #4CAF50; color: #4CAF50; border-radius: 20px; text-decoration: none; white-space: nowrap;">
                        &larr; Kembali
                    </a>
                </div>
                
                @php
                    if ($order->type === 'dine_in') {
                        $steps = [
                            'pending' => ['icon' => 'fa-clock', 'label' => 'Menunggu Pembayaran'],
                            'confirmed' => ['icon' => 'fa-check-circle', 'label' => 'Dikonfirmasi'],
                            'preparing' => ['icon' => 'fa-fire-burner', 'label' => 'Sedang Dimasak'],
                            'ready' => ['icon' => 'fa-check-double', 'label' => 'Selesai Dimasak'],
                            'delivered' => ['icon' => 'fa-concierge-bell', 'label' => 'Siap Diantar ke Meja']
                        ];
                    } else {
                        $steps = [
                            'pending' => ['icon' => 'fa-clock', 'label' => 'Menunggu Pembayaran'],
                            'confirmed' => ['icon' => 'fa-check-circle', 'label' => 'Dikonfirmasi'],
                            'preparing' => ['icon' => 'fa-fire-burner', 'label' => 'Sedang Dimasak'],
                            'delivered' => ['icon' => 'fa-check-double', 'label' => 'Selesai Dimasak'],
                            'ready' => ['icon' => 'fa-bag-shopping', 'label' => 'Siap Diambil']
                        ];
                    }
                    
                    if ($order->status === 'completed') {
                        $steps['completed'] = ['icon' => 'fa-star', 'label' => 'Selesai'];
                    }

                    if($order->status === 'cancelled') {
                        $steps = [
                            'pending' => ['icon' => 'fa-clock', 'label' => 'Menunggu Pembayaran'],
                            'cancelled' => ['icon' => 'fa-times-circle', 'label' => 'Dibatalkan']
                        ];
                    }

                    $statusKeys = array_keys($steps);
                    $currentStatusIndex = array_search($order->status, $statusKeys);
                    if($currentStatusIndex === false) {
                       $currentStatusIndex = count($steps) - 1; // fallback
                    }
                @endphp
                
                <div class="stepper-wrapper" style="position: relative; padding: 0 20px;">
                    <!-- Stepper Line -->
                    <div style="position: absolute; top: 20px; left: 50px; right: 50px; height: 4px; background: #eee; z-index: 1;">
                        <div style="width: {{ $currentStatusIndex > 0 ? ($currentStatusIndex / (count($steps) - 1)) * 100 : 0 }}%; height: 100%; background: {{ $order->status === 'cancelled' ? '#f44336' : '#4CAF50' }}; transition: width 0.5s ease-in-out;"></div>
                    </div>
                    
                    <div class="stepper-steps" style="display: flex; justify-content: space-between; position: relative; z-index: 3;">
                        @php $i = 0; @endphp
                        @foreach($steps as $key => $step)
                            @php 
                                $isActive = $i <= $currentStatusIndex; 
                                $isCurrent = $order->status == $key;
                                $color = ($order->status === 'cancelled' && $isActive) ? '#f44336' : '#4CAF50';
                            @endphp
                            <div class="step-item" style="display: flex; flex-direction: column; align-items: center; width: 100px; text-align: center;">
                                <div class="step-icon" style="width: 45px; height: 45px; border-radius: 50%; background: {{ $isActive ? $color : '#fff' }}; color: {{ $isActive ? '#fff' : '#ccc' }}; border: 3px solid {{ $isActive ? $color : '#eee' }}; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-bottom: 10px; transition: all 0.3s ease; {{ $isCurrent ? 'box-shadow: 0 0 0 5px '.($order->status==="cancelled" ? "rgba(244,67,54,0.2)" : "rgba(76, 175, 80, 0.2)").'; transform: scale(1.1);' : '' }}">
                                    <i class="fas {{ $step['icon'] }}"></i>
                                </div>
                                <span style="font-size: 0.85rem; color: {{ $isCurrent ? '#333' : ($isActive ? '#666' : '#aaa') }}; font-weight: {{ $isCurrent ? '700' : ($isActive ? '600' : '500') }}; line-height: 1.3;">{{ $step['label'] }}</span>
                            </div>
                            @php $i++; @endphp
                        @endforeach
                    </div>
                </div>
            </div>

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
