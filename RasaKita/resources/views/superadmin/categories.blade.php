@extends('layouts.app')
@section('title', 'Kelola Kategori - Super Admin')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Kelola Kategori</h2>
                <p>Atur kategori menu makanan & minuman</p>
            </div>
            <div class="top-bar-right">
                <button class="btn btn-sm btn-primary" onclick="openModal('createCatModal')"><i class="fas fa-plus"></i> Tambah Kategori</button>
            </div>
        </div>

        <div class="page-content">
            <div class="card">
                <div class="card-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Tipe</th>
                                <th>Jumlah Menu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $cat)
                                <tr id="cat-row-{{ $cat->id }}">
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <span style="font-size:1.5rem;">{{ $cat->icon }}</span>
                                            <strong>{{ $cat->name }}</strong>
                                        </div>
                                    </td>
                                    <td><span class="badge {{ $cat->type === 'makanan' ? 'badge-terracotta' : 'badge-info' }}">{{ ucfirst($cat->type) }}</span></td>
                                    <td>{{ $cat->menus_count }} menu</td>
                                    <td>
                                        <div style="display:flex;gap:4px;">
                                            <button class="btn btn-xs btn-info" onclick='openEditCat(@json($cat))'><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-xs btn-danger" onclick="deleteCat({{ $cat->id }})"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Create Cat --}}
<div class="modal-overlay" id="createCatModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-plus-circle"></i> Tambah Kategori</h3>
            <button class="modal-close" onclick="closeModal('createCatModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="form-group"><label>Nama</label><input type="text" class="form-control" id="createCatName" placeholder="Nama kategori"></div>
            <div class="form-group">
                <label>Tipe</label>
                <select class="form-control" id="createCatType">
                    <option value="makanan">Makanan</option>
                    <option value="minuman">Minuman</option>
                </select>
            </div>
            <div class="form-group"><label>Icon (emoji)</label><input type="text" class="form-control" id="createCatIcon" placeholder="🍽️"></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-secondary" onclick="closeModal('createCatModal')">Batal</button>
            <button class="btn btn-sm btn-primary" onclick="createCat()">Simpan</button>
        </div>
    </div>
</div>

{{-- Edit Cat --}}
<div class="modal-overlay" id="editCatModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Edit Kategori</h3>
            <button class="modal-close" onclick="closeModal('editCatModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="editCatId">
            <div class="form-group"><label>Nama</label><input type="text" class="form-control" id="editCatName"></div>
            <div class="form-group">
                <label>Tipe</label>
                <select class="form-control" id="editCatType">
                    <option value="makanan">Makanan</option>
                    <option value="minuman">Minuman</option>
                </select>
            </div>
            <div class="form-group"><label>Icon (emoji)</label><input type="text" class="form-control" id="editCatIcon"></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-secondary" onclick="closeModal('editCatModal')">Batal</button>
            <button class="btn btn-sm btn-primary" onclick="updateCat()">Simpan</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function createCat() {
        try {
            await apiCall('/superadmin/categories', 'POST', {
                name: document.getElementById('createCatName').value,
                type: document.getElementById('createCatType').value,
                icon: document.getElementById('createCatIcon').value,
            });
            showToast('Kategori berhasil ditambahkan');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }

    function openEditCat(cat) {
        document.getElementById('editCatId').value = cat.id;
        document.getElementById('editCatName').value = cat.name;
        document.getElementById('editCatType').value = cat.type;
        document.getElementById('editCatIcon').value = cat.icon || '';
        openModal('editCatModal');
    }

    async function updateCat() {
        const id = document.getElementById('editCatId').value;
        try {
            await apiCall(`/superadmin/categories/${id}`, 'PUT', {
                name: document.getElementById('editCatName').value,
                type: document.getElementById('editCatType').value,
                icon: document.getElementById('editCatIcon').value,
            });
            showToast('Kategori diperbarui');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }

    async function deleteCat(id) {
        if (!confirm('Hapus kategori ini?')) return;
        try {
            await apiCall(`/superadmin/categories/${id}`, 'DELETE');
            document.getElementById(`cat-row-${id}`).remove();
            showToast('Kategori dihapus');
        } catch (e) { showToast(e.message, 'error'); }
    }
</script>
@endsection
