@extends('layouts.app')
@section('title', 'Pengaturan Global - Super Admin')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Pengaturan Global</h2>
                <p>Konfigurasi sistem RasaKita</p>
            </div>
        </div>

        <div class="page-content">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-cog" style="color:var(--terracotta);"></i> Pengaturan Restoran</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Tempat Makan</label>
                        <input type="text" class="form-control" id="setting_restaurant_name" value="{{ $settings['restaurant_name']->value ?? 'RasaKita' }}">
                    </div>
                    <div class="form-group">
                        <label>Tagline</label>
                        <input type="text" class="form-control" id="setting_restaurant_tagline" value="{{ $settings['restaurant_tagline']->value ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea class="form-control" id="setting_restaurant_address" rows="2">{{ $settings['restaurant_address']->value ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" class="form-control" id="setting_restaurant_phone" value="{{ $settings['restaurant_phone']->value ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label>Pajak (%)</label>
                        <input type="number" class="form-control" id="setting_tax_percentage" value="{{ $settings['tax_percentage']->value ?? '10' }}" min="0" max="100">
                    </div>

                    <button class="btn btn-primary" onclick="saveSettings()" style="margin-top:16px;">
                        <i class="fas fa-save"></i> Simpan Pengaturan
                    </button>
                </div>
            </div>

            {{-- Info Card --}}
            <div class="card" style="margin-top:24px;">
                <div class="card-header">
                    <h3><i class="fas fa-info-circle" style="color:var(--info);"></i> Informasi Sistem</h3>
                </div>
                <div class="card-body">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;">
                        <div style="background:var(--cream);border-radius:var(--radius-md);padding:16px;">
                            <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:4px;">Framework</div>
                            <strong>Laravel {{ app()->version() }}</strong>
                        </div>
                        <div style="background:var(--cream);border-radius:var(--radius-md);padding:16px;">
                            <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:4px;">PHP Version</div>
                            <strong>{{ phpversion() }}</strong>
                        </div>
                        <div style="background:var(--cream);border-radius:var(--radius-md);padding:16px;">
                            <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:4px;">Database</div>
                            <strong>{{ config('database.default') }}</strong>
                        </div>
                        <div style="background:var(--cream);border-radius:var(--radius-md);padding:16px;">
                            <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:4px;">Environment</div>
                            <strong>{{ app()->environment() }}</strong>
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
    async function saveSettings() {
        try {
            await apiCall('/superadmin/settings', 'POST', {
                settings: {
                    restaurant_name: document.getElementById('setting_restaurant_name').value,
                    restaurant_tagline: document.getElementById('setting_restaurant_tagline').value,
                    restaurant_address: document.getElementById('setting_restaurant_address').value,
                    restaurant_phone: document.getElementById('setting_restaurant_phone').value,
                    tax_percentage: document.getElementById('setting_tax_percentage').value,
                }
            });
            showToast('Pengaturan berhasil disimpan ⚙️');
        } catch (e) { showToast(e.message, 'error'); }
    }
</script>
@endsection
