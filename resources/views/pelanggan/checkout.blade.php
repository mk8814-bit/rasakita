@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Checkout Pesanan</h2>
                <p>Lengkapi detail pesanan Anda</p>
            </div>
        </div>

        <div class="page-content">
            <div style="display:grid;grid-template-columns:1fr 380px;gap:24px;">
                {{-- Order Form --}}
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-clipboard-list"></i> Detail Pesanan</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('pelanggan.checkout.post') }}" id="checkoutForm">
                            @csrf
                            <div class="form-group">
                                <label>Tipe Pesanan</label>
                                <div style="display:flex;gap:12px;">
                                    <label style="flex:1;display:flex;align-items:center;gap:10px;padding:16px;border:2px solid var(--cream-darker);border-radius:var(--radius-md);cursor:pointer;transition:var(--transition);" id="dine-label">
                                        <input type="radio" name="type" value="dine_in" checked onchange="toggleType()" style="accent-color:var(--terracotta);">
                                        <div>
                                            <strong style="font-size:0.9rem;">🍽️ Dine In</strong>
                                            <div style="font-size:0.78rem;color:var(--text-muted);">Makan di tempat</div>
                                        </div>
                                    </label>
                                    <label style="flex:1;display:flex;align-items:center;gap:10px;padding:16px;border:2px solid var(--cream-darker);border-radius:var(--radius-md);cursor:pointer;transition:var(--transition);" id="takeaway-label">
                                        <input type="radio" name="type" value="takeaway" onchange="toggleType()" style="accent-color:var(--terracotta);">
                                        <div>
                                            <strong style="font-size:0.9rem;">🛍️ Takeaway</strong>
                                            <div style="font-size:0.78rem;color:var(--text-muted);">Ambil di tempat / bawa pulang</div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="form-group" id="tableGroup">
                                <label>Pilih Meja</label>
                                <select name="table_id" class="form-control">
                                    <option value="">-- Pilih Meja --</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table->id }}">Meja {{ $table->number }} (Kapasitas {{ $table->capacity }} orang)</option>
                                    @endforeach
                                </select>
                            </div>



                            <div class="form-group">
                                <label>Catatan Tambahan</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Contoh: Tidak pedas, tanpa bawang..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Buat Pesanan & Bayar
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="card" style="height:fit-content;">
                    <div class="card-header">
                        <h3><i class="fas fa-receipt"></i> Ringkasan</h3>
                    </div>
                    <div class="card-body">
                        @php $total = 0; @endphp
                        @foreach($cart as $id => $item)
                            @php $sub = $item['price'] * $item['quantity']; $total += $sub; @endphp
                            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--cream-dark);">
                                <div>
                                    <div style="font-weight:600;font-size:0.88rem;">{{ $item['name'] }}</div>
                                    <div style="font-size:0.78rem;color:var(--text-muted);">x{{ $item['quantity'] }}</div>
                                </div>
                                <strong style="font-size:0.88rem;">Rp {{ number_format($sub, 0, ',', '.') }}</strong>
                            </div>
                        @endforeach

                        <div style="margin-top:16px;">
                            <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:8px;color:var(--text-muted);">
                                <span>Pajak (10%)</span>
                                <span>Rp {{ number_format($total * 0.1, 0, ',', '.') }}</span>
                            </div>
                            <hr style="border:none;border-top:2px solid var(--cream-dark);margin:12px 0;">
                            <div style="display:flex;justify-content:space-between;font-size:1.1rem;">
                                <strong>Total</strong>
                                <strong style="color:var(--terracotta);">Rp {{ number_format($total * 1.1, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleType() {
        const isDineIn = document.querySelector('input[name="type"]:checked').value === 'dine_in';
        document.getElementById('tableGroup').style.display = isDineIn ? 'block' : 'none';
    }
</script>
@endsection
