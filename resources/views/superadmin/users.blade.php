@extends('layouts.app')
@section('title', 'Kelola Pengguna - Super Admin')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Kelola Pengguna</h2>
                <p>Buat, edit, dan hapus pengguna sistem</p>
            </div>
            <div class="top-bar-right">
                <button class="btn btn-sm btn-primary" onclick="openModal('createUserModal')"><i class="fas fa-plus"></i> Tambah Pengguna</button>
            </div>
        </div>

        <div class="page-content">
            {{-- Filter --}}
            <div class="search-section" style="margin-bottom:20px;">
                <form method="GET" class="search-bar" style="gap:12px;">
                    <div class="search-input-wrapper" style="flex:1;">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Cari nama atau email... (Tekan Enter)" value="{{ request('search') }}">
                    </div>
                    <select name="role" class="form-control" style="max-width:180px;" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        <option value="superadmin" {{ request('role') == 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="karyawan" {{ request('role') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                        <option value="pelanggan" {{ request('role') == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    </select>
                </form>
            </div>

            <div class="card">
                <div class="card-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Telepon</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Terdaftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr id="user-row-{{ $user->id }}">
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <div class="user-avatar" style="width:38px;height:38px;font-size:0.85rem;">@if($user->avatar) <img src="{{ asset('storage/' . $user->avatar) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"> @else {{ strtoupper(substr($user->name, 0, 1)) }} @endif</div>
                                            <div>
                                                <strong>{{ $user->name }}</strong>
                                                <div style="font-size:0.78rem;color:var(--text-muted);">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td><span class="badge badge-terracotta">{{ ucfirst($user->role) }}</span></td>
                                    <td>
                                        @if(!$user->is_active)
                                            <span class="badge badge-danger">Nonaktif (Banned)</span>
                                        @elseif($user->isOnline())
                                            <span class="badge badge-success">Sedang Digunakan</span>
                                        @else
                                            <span class="badge badge-secondary" style="background:#e5e7eb;color:#4b5563;">Tidak Digunakan</span>
                                        @endif
                                    </td>
                                    <td style="font-size:0.82rem;color:var(--text-muted);">{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div style="display:flex;gap:4px;">
                                            <button class="btn btn-xs btn-info" onclick='openEditUser(@json($user))'><i class="fas fa-edit"></i></button>
                                            @if($user->id !== auth()->id())
                                                <button class="btn btn-xs btn-danger" onclick="deleteUser({{ $user->id }})"><i class="fas fa-trash"></i></button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="pagination">{{ $users->links() }}</div>
        </div>
    </div>
</div>

{{-- Create User Modal --}}
<div class="modal-overlay" id="createUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus"></i> Tambah Pengguna Baru</h3>
            <button class="modal-close" onclick="closeModal('createUserModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="form-group"><label>Nama</label><input type="text" class="form-control" id="createName" placeholder="Nama lengkap"></div>
            <div class="form-group"><label>Email</label><input type="email" class="form-control" id="createEmail" placeholder="Email"></div>
            <div class="form-group"><label>Telepon</label><input type="text" class="form-control" id="createPhone" placeholder="08xxx"></div>
            <div class="form-group"><label>Password</label><input type="password" class="form-control" id="createPassword" placeholder="Minimal 8 karakter"></div>
            <div class="form-group">
                <label>Role</label>
                <select class="form-control" id="createRole">
                    <option value="pelanggan">Pelanggan</option>
                    <option value="karyawan">Karyawan</option>
                    <option value="admin">Admin</option>
                    <option value="superadmin">Super Admin</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-secondary" onclick="closeModal('createUserModal')">Batal</button>
            <button class="btn btn-sm btn-primary" onclick="createUser()">Buat Pengguna</button>
        </div>
    </div>
</div>

{{-- Edit User Modal --}}
<div class="modal-overlay" id="editUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-edit"></i> Edit Pengguna</h3>
            <button class="modal-close" onclick="closeModal('editUserModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="editUserId">
            <div class="form-group"><label>Nama</label><input type="text" class="form-control" id="editName"></div>
            <div class="form-group"><label>Email</label><input type="email" class="form-control" id="editEmail"></div>
            <div class="form-group"><label>Telepon</label><input type="text" class="form-control" id="editPhone"></div>
            <div class="form-group">
                <label>Role</label>
                <select class="form-control" id="editRole">
                    <option value="pelanggan">Pelanggan</option>
                    <option value="karyawan">Karyawan</option>
                    <option value="admin">Admin</option>
                    <option value="superadmin">Super Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select class="form-control" id="editActive">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div class="form-group">
                <label>Password Baru (kosongkan jika tidak diubah)</label>
                <input type="password" class="form-control" id="editPassword" placeholder="Password baru...">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-secondary" onclick="closeModal('editUserModal')">Batal</button>
            <button class="btn btn-sm btn-primary" onclick="updateUser()">Simpan</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function createUser() {
        try {
            await apiCall('/superadmin/users', 'POST', {
                name: document.getElementById('createName').value,
                email: document.getElementById('createEmail').value,
                phone: document.getElementById('createPhone').value,
                password: document.getElementById('createPassword').value,
                role: document.getElementById('createRole').value,
            });
            showToast('Pengguna berhasil dibuat');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }

    function openEditUser(user) {
        document.getElementById('editUserId').value = user.id;
        document.getElementById('editName').value = user.name;
        document.getElementById('editEmail').value = user.email;
        document.getElementById('editPhone').value = user.phone || '';
        document.getElementById('editRole').value = user.role;
        document.getElementById('editActive').value = user.is_active ? '1' : '0';
        document.getElementById('editPassword').value = '';
        openModal('editUserModal');
    }

    async function updateUser() {
        const id = document.getElementById('editUserId').value;
        const data = {
            name: document.getElementById('editName').value,
            email: document.getElementById('editEmail').value,
            phone: document.getElementById('editPhone').value,
            role: document.getElementById('editRole').value,
            is_active: document.getElementById('editActive').value == '1',
        };
        const pw = document.getElementById('editPassword').value;
        if (pw) data.password = pw;

        try {
            await apiCall(`/superadmin/users/${id}`, 'PUT', data);
            showToast('Pengguna diperbarui');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }

    async function deleteUser(id) {
        if (!confirm('Hapus pengguna ini? Tindakan ini tidak dapat dikembalikan.')) return;
        try {
            await apiCall(`/superadmin/users/${id}`, 'DELETE');
            document.getElementById(`user-row-${id}`).remove();
            showToast('Pengguna dihapus');
        } catch (e) { showToast(e.message, 'error'); }
    }
</script>
@endsection
