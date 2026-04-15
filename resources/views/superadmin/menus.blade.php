@extends('layouts.app')
@section('title', 'Kelola Menu - Super Admin')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Kelola Menu</h2>
                <p>Tambah, edit, dan hapus menu makanan & minuman</p>
            </div>
            <div class="top-bar-right">
                <button class="btn btn-sm btn-primary" onclick="openModal('createMenuModal')"><i class="fas fa-plus"></i> Tambah Menu</button>
            </div>
        </div>

        <div class="page-content">
            <div class="search-section" style="margin-bottom:20px;">
                <form method="GET" class="search-bar" style="gap:12px;">
                    <div class="search-input-wrapper" style="flex:1;">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Cari menu... (Tekan Enter)" value="{{ request('search') }}">
                    </div>
                    <select name="category_id" class="form-control" style="max-width:200px;" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->icon }} {{ $cat->name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="card">
                <div class="card-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menus as $menu)
                                <tr id="menu-row-{{ $menu->id }}">
                                    <td>
                                        <div style="display:flex;align-items:center;gap:12px;">
                                            <div style="width:50px;height:50px;border-radius:10px;background:var(--cream-dark);display:flex;align-items:center;justify-content:center;font-size:1.5rem;overflow:hidden;">
                                                @if($menu->image)
                                                    <img src="{{ \Illuminate\Support\Str::startsWith($menu->image, 'http') ? $menu->image : asset('storage/' . $menu->image) }}" style="width:100%;height:100%;object-fit:cover;">
                                                @else
                                                    {{ $menu->category->icon ?? '🍽️' }}
                                                @endif
                                            </div>
                                            <div>
                                                <strong>{{ $menu->name }}</strong>
                                                @if($menu->is_featured) <span class="badge badge-warning" style="font-size:0.65rem;">⭐ Populer</span> @endif
                                                <div style="font-size:0.78rem;color:var(--text-muted);">{{ \Illuminate\Support\Str::limit($menu->description, 40) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-terracotta">{{ $menu->category->name ?? '-' }}</span></td>
                                    <td><strong>Rp {{ number_format($menu->price, 0, ',', '.') }}</strong></td>
                                    <td>
                                        <span style="color:var(--warning);"><i class="fas fa-star"></i> {{ number_format($menu->avg_rating, 1) }}</span>
                                        <span style="font-size:0.75rem;color:var(--text-muted);">({{ $menu->total_reviews }})</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $menu->is_available ? 'badge-success' : 'badge-danger' }}">
                                            {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display:flex;gap:4px;">
                                            @if($menu->is_available)
                                                <button class="btn btn-xs btn-warning" title="Tandai Habis" onclick="toggleAvailability({{ $menu->id }})"><i class="fas fa-eye-slash"></i></button>
                                            @else
                                                <button class="btn btn-xs btn-success" title="Tandai Tersedia" onclick="toggleAvailability({{ $menu->id }})"><i class="fas fa-eye"></i></button>
                                            @endif
                                            <button class="btn btn-xs btn-info" title="Edit" onclick='openEditMenu(@json($menu))'><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-xs btn-danger" title="Hapus" onclick="deleteMenu({{ $menu->id }})"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="pagination">{{ $menus->links() }}</div>
        </div>
    </div>
</div>

{{-- Create Menu Modal --}}
<div class="modal-overlay" id="createMenuModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-plus-circle"></i> Tambah Menu</h3>
            <button class="modal-close" onclick="closeModal('createMenuModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="createMenuForm" enctype="multipart/form-data">
            <div class="modal-body">
                <div class="form-group"><label>Nama Menu</label><input type="text" class="form-control" name="name" required></div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select class="form-control" name="category_id" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label>Harga (Rp)</label><input type="number" class="form-control" name="price" min="0" required></div>
                <div class="form-group"><label>Deskripsi</label><textarea class="form-control" name="description" rows="3"></textarea></div>
                <div class="form-group"><label>Gambar</label><input type="file" class="form-control" name="image" accept="image/*"></div>
                <div style="display:flex;gap:20px;">
                    <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                        <input type="checkbox" name="is_available" value="1" checked style="accent-color:var(--terracotta);"> Tersedia
                    </label>
                    <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                        <input type="checkbox" name="is_featured" value="1" style="accent-color:var(--terracotta);"> Populer
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" onclick="closeModal('createMenuModal')">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Menu Modal --}}
<div class="modal-overlay" id="editMenuModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Edit Menu</h3>
            <button class="modal-close" onclick="closeModal('editMenuModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="editMenuForm" enctype="multipart/form-data">
            <input type="hidden" id="editMenuId">
            <div class="modal-body">
                <div class="form-group"><label>Nama Menu</label><input type="text" class="form-control" id="editMenuName" required></div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select class="form-control" id="editMenuCategory">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label>Harga (Rp)</label><input type="number" class="form-control" id="editMenuPrice" min="0"></div>
                <div class="form-group"><label>Deskripsi</label><textarea class="form-control" id="editMenuDesc" rows="3"></textarea></div>
                <div class="form-group"><label>Gambar Baru</label><input type="file" class="form-control" id="editMenuImage" accept="image/*"></div>
                <div style="display:flex;gap:20px;">
                    <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                        <input type="checkbox" id="editMenuAvailable" style="accent-color:var(--terracotta);"> Tersedia
                    </label>
                    <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                        <input type="checkbox" id="editMenuFeatured" style="accent-color:var(--terracotta);"> Populer
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" onclick="closeModal('editMenuModal')">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('createMenuForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        try {
            const resp = await fetch('/superadmin/menus', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: formData
            });
            const json = await resp.json();
            if (!resp.ok) throw new Error(json.message || 'Error');
            showToast(json.message);
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    });

    function openEditMenu(menu) {
        document.getElementById('editMenuId').value = menu.id;
        document.getElementById('editMenuName').value = menu.name;
        document.getElementById('editMenuCategory').value = menu.category_id;
        document.getElementById('editMenuPrice').value = menu.price;
        document.getElementById('editMenuDesc').value = menu.description || '';
        document.getElementById('editMenuAvailable').checked = menu.is_available;
        document.getElementById('editMenuFeatured').checked = menu.is_featured;
        openModal('editMenuModal');
    }

    document.getElementById('editMenuForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('editMenuId').value;
        const formData = new FormData();
        formData.append('_method', 'PUT');
        formData.append('name', document.getElementById('editMenuName').value);
        formData.append('category_id', document.getElementById('editMenuCategory').value);
        formData.append('price', document.getElementById('editMenuPrice').value);
        formData.append('description', document.getElementById('editMenuDesc').value);
        formData.append('is_available', document.getElementById('editMenuAvailable').checked ? '1' : '0');
        formData.append('is_featured', document.getElementById('editMenuFeatured').checked ? '1' : '0');
        const imageFile = document.getElementById('editMenuImage').files[0];
        if (imageFile) formData.append('image', imageFile);

        try {
            const resp = await fetch(`/superadmin/menus/${id}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: formData
            });
            const json = await resp.json();
            if (!resp.ok) throw new Error(json.message || 'Error');
            showToast(json.message);
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    });

    async function deleteMenu(id) {
        if (!confirm('Hapus menu ini?')) return;
        try {
            await apiCall(`/superadmin/menus/${id}`, 'DELETE');
            document.getElementById(`menu-row-${id}`).remove();
            showToast('Menu dihapus');
        } catch (e) { showToast(e.message, 'error'); }
    }

    async function toggleAvailability(id) {
        try {
            const resp = await apiCall(`/superadmin/menus/${id}/toggle`, 'PATCH');
            showToast(resp.message);
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }
</script>
@endsection
