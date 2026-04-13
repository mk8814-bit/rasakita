@extends('layouts.app')
@section('title', 'Kelola Meja & QR - Super Admin')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Kelola Meja & QR Code</h2>
                <p>Atur meja restoran dan QR code</p>
            </div>
            <div class="top-bar-right">
                <button class="btn btn-sm btn-primary" onclick="openModal('createTableModal')"><i class="fas fa-plus"></i> Tambah Meja</button>
            </div>
        </div>

        <div class="page-content">
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:20px;">
                @foreach($tables as $table)
                    <div class="card" id="table-card-{{ $table->id }}">
                        <div class="card-body" style="text-align:center;">
                            <div style="width:80px;height:80px;border-radius:50%;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-size:2rem;
                                {{ $table->status === 'available' ? 'background:rgba(76,175,80,0.12);color:var(--success);' : ($table->status === 'occupied' ? 'background:rgba(229,57,53,0.12);color:var(--danger);' : 'background:rgba(255,152,0,0.12);color:var(--warning);') }}">
                                🪑
                            </div>
                            <h3 style="font-size:1.2rem;margin-bottom:4px;">Meja {{ $table->number }}</h3>
                            <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:8px;">Kapasitas: {{ $table->capacity }} orang</p>
                            <span class="badge {{ $table->status === 'available' ? 'badge-success' : ($table->status === 'occupied' ? 'badge-danger' : 'badge-warning') }}">
                                {{ $table->status === 'available' ? 'Tersedia' : ($table->status === 'occupied' ? 'Terpakai' : 'Dipesan') }}
                            </span>

                            <div style="margin-top:16px;padding:12px;background:var(--cream);border-radius:var(--radius-md);">
                                <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:4px;">QR Code ID</div>
                                <code style="font-size:0.72rem;word-break:break-all;">{{ $table->qr_code }}</code>
                            </div>

                            <div style="display:flex;gap:6px;margin-top:16px;justify-content:center;">
                                <button class="btn btn-xs btn-info" onclick='openEditTable(@json($table))'><i class="fas fa-edit"></i></button>
                                <button class="btn btn-xs btn-danger" onclick="deleteTable({{ $table->id }})"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Create Table --}}
<div class="modal-overlay" id="createTableModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-plus-circle"></i> Tambah Meja</h3>
            <button class="modal-close" onclick="closeModal('createTableModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="form-group"><label>Nomor Meja</label><input type="text" class="form-control" id="createTableNumber" placeholder="Contoh: T13"></div>
            <div class="form-group"><label>Kapasitas</label><input type="number" class="form-control" id="createTableCapacity" min="1" value="4"></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-secondary" onclick="closeModal('createTableModal')">Batal</button>
            <button class="btn btn-sm btn-primary" onclick="createTable()">Simpan</button>
        </div>
    </div>
</div>

{{-- Edit Table --}}
<div class="modal-overlay" id="editTableModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Edit Meja</h3>
            <button class="modal-close" onclick="closeModal('editTableModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="editTableId">
            <div class="form-group"><label>Nomor Meja</label><input type="text" class="form-control" id="editTableNumber"></div>
            <div class="form-group"><label>Kapasitas</label><input type="number" class="form-control" id="editTableCapacity" min="1"></div>
            <div class="form-group">
                <label>Status</label>
                <select class="form-control" id="editTableStatus">
                    <option value="available">Tersedia</option>
                    <option value="occupied">Terpakai</option>
                    <option value="reserved">Dipesan</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-secondary" onclick="closeModal('editTableModal')">Batal</button>
            <button class="btn btn-sm btn-primary" onclick="updateTable()">Simpan</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function createTable() {
        try {
            await apiCall('/superadmin/tables', 'POST', {
                number: document.getElementById('createTableNumber').value,
                capacity: parseInt(document.getElementById('createTableCapacity').value),
            });
            showToast('Meja berhasil ditambahkan');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }

    function openEditTable(table) {
        document.getElementById('editTableId').value = table.id;
        document.getElementById('editTableNumber').value = table.number;
        document.getElementById('editTableCapacity').value = table.capacity;
        document.getElementById('editTableStatus').value = table.status;
        openModal('editTableModal');
    }

    async function updateTable() {
        const id = document.getElementById('editTableId').value;
        try {
            await apiCall(`/superadmin/tables/${id}`, 'PUT', {
                number: document.getElementById('editTableNumber').value,
                capacity: parseInt(document.getElementById('editTableCapacity').value),
                status: document.getElementById('editTableStatus').value,
            });
            showToast('Meja diperbarui');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }

    async function deleteTable(id) {
        if (!confirm('Hapus meja ini?')) return;
        try {
            await apiCall(`/superadmin/tables/${id}`, 'DELETE');
            document.getElementById(`table-card-${id}`).remove();
            showToast('Meja dihapus');
        } catch (e) { showToast(e.message, 'error'); }
    }
</script>
@endsection
