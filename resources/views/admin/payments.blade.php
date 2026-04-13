@extends('layouts.app')
@section('title', 'Pembayaran - Admin')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Status Pembayaran</h2>
                <p>Kelola semua pembayaran masuk</p>
            </div>
        </div>

        <div class="page-content">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-credit-card" style="color:var(--terracotta);"></i> Semua Pembayaran</h3>
                </div>
                <div class="card-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Pelanggan</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Tanggal Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                                <tr>
                                    <td><strong>{{ $payment->order->order_number ?? '-' }}</strong></td>
                                    <td>{{ $payment->order->user->name ?? '-' }}</td>
                                    <td><strong style="color:var(--terracotta);">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                                    <td>{{ $payment->payment_type ?? 'Belum bayar' }}</td>
                                    <td>
                                        @php
                                            $pc = ['pending'=>'warning','waiting_approval'=>'info','approved'=>'success','paid'=>'success','failed'=>'danger','refunded'=>'secondary'];
                                            $pl = ['pending'=>'Menunggu','waiting_approval'=>'Perlu Approval','approved'=>'Disetujui','paid'=>'Lunas','failed'=>'Gagal','refunded'=>'Refund'];
                                        @endphp
                                        <span class="badge badge-{{ $pc[$payment->status] ?? 'secondary' }}">{{ $pl[$payment->status] ?? $payment->status }}</span>
                                    </td>
                                    <td style="font-size:0.82rem;color:var(--text-muted);">{{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td>
                                        <div style="display:flex;gap:4px;flex-wrap:wrap;align-items:center;">
                                        @if($payment->payment_proof)
                                            <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank" class="btn btn-xs btn-outline-primary" title="Lihat Bukti"><i class="fas fa-image"></i></a>
                                        @endif
                                        @if($payment->status === 'waiting_approval')
                                                <button class="btn btn-xs btn-success" onclick="approvePayment({{ $payment->id }})" title="Setujui"><i class="fas fa-check"></i></button>
                                                <button class="btn btn-xs btn-danger" onclick="rejectPayment({{ $payment->id }})" title="Tolak"><i class="fas fa-times"></i></button>
                                        @elseif($payment->status !== 'waiting_approval' && !$payment->payment_proof)
                                            <span style="color:var(--text-muted);font-size:0.82rem;">-</span>
                                        @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="pagination">{{ $payments->links() }}</div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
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
            showToast('Pembayaran ditolak');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }
</script>
@endsection
