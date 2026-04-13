@extends('layouts.app')
@section('title', 'Kelola Pengguna - Admin')

@section('content')
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Kelola Pengguna</h2>
                <p>Ubah nama & reset password pengguna</p>
            </div>
        </div>

        <div class="page-content">
            <div class="search-section" style="margin-bottom:20px;">
                <form method="GET" class="search-bar" style="width: 100%; display: flex; gap:12px;">
                    <div class="search-input-wrapper" style="flex:1; width: 100%;">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Cari nama atau email (Tekan Enter)..." value="{{ request('search') }}" style="width: 100%;">
                    </div>
                </form>
            </div>
            <div class="card">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
                    <h3><i class="fas fa-users" style="color:var(--terracotta);"></i> Daftar Pengguna</h3>
                    <button class="btn btn-sm btn-primary" onclick="openAddUser()"><i class="fas fa-plus"></i> Tambah Pengguna</button>
                </div>
                <div class="card-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <div class="user-avatar" style="width:36px;height:36px;font-size:0.8rem;">@if($user->avatar) <img src="{{ asset('storage/' . $user->avatar) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"> @else {{ strtoupper(substr($user->name, 0, 1)) }} @endif</div>
                                            <strong>{{ $user->name }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td><span class="badge badge-terracotta">{{ ucfirst($user->role) }}</span></td>
                                    <td>
                                        <span class="badge {{ $user->isOnline() ? 'badge-success' : 'badge-danger' }}">
                                            {{ $user->isOnline() ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display:flex;gap:6px;">
                                            <button class="btn btn-xs btn-info" onclick="openEditUser({{ json_encode($user) }})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-xs btn-warning" onclick="openResetPw({{ $user->id }}, '{{ $user->name }}')">
                                                <i class="fas fa-key"></i>
                                            </button>
                                            <button class="btn btn-xs btn-danger" onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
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

{{-- Add User Modal --}}
<div class="modal-overlay" id="addUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus"></i> Tambah Pengguna</h3>
            <button class="modal-close" onclick="closeModal('addUserModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control" id="addUserName">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" id="addUserEmail">
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" class="form-control" id="addUserPhone">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control" id="addUserPassword" placeholder="Min. 8 karakter">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select class="form-control" id="addUserRole">
                    <option value="admin">Admin</option>
                    <option value="karyawan">Karyawan</option>
                    <option value="pelanggan">Pelanggan</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-secondary" onclick="closeModal('addUserModal')">Batal</button>
            <button class="btn btn-sm btn-primary" onclick="createUser()">Simpan</button>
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
            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control" id="editUserName">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" id="editUserEmail">
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" class="form-control" id="editUserPhone">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select class="form-control" id="editUserRole">
                    <option value="admin">Admin</option>
                    <option value="karyawan">Karyawan</option>
                    <option value="pelanggan">Pelanggan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select class="form-control" id="editUserStatus">
                    <option value="1">Aktif</option>
                    <option value="0">Tidak Aktif</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-secondary" onclick="closeModal('editUserModal')">Batal</button>
            <button class="btn btn-sm btn-primary" onclick="saveUser()">Simpan</button>
        </div>
    </div>
</div>

{{-- Reset Password Modal --}}
<div class="modal-overlay" id="resetPwModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-key"></i> Reset Password</h3>
            <button class="modal-close" onclick="closeModal('resetPwModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <p style="margin-bottom:16px;color:var(--text-muted);">Reset password untuk: <strong id="resetPwUserName"></strong></p>
            <input type="hidden" id="resetPwUserId">
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" class="form-control" id="newPassword" placeholder="Minimal 8 karakter">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" class="form-control" id="newPasswordConfirm" placeholder="Ulangi password">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-secondary" onclick="closeModal('resetPwModal')">Batal</button>
            <button class="btn btn-sm btn-warning" onclick="resetPassword()">Reset Password</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openAddUser() {
        document.getElementById('addUserName').value = '';
        document.getElementById('addUserEmail').value = '';
        document.getElementById('addUserPhone').value = '';
        document.getElementById('addUserPassword').value = '';
        document.getElementById('addUserRole').value = 'karyawan';
        openModal('addUserModal');
    }

    async function createUser() {
        try {
            await apiCall('/admin/users', 'POST', {
                name: document.getElementById('addUserName').value,
                email: document.getElementById('addUserEmail').value,
                phone: document.getElementById('addUserPhone').value,
                password: document.getElementById('addUserPassword').value,
                role: document.getElementById('addUserRole').value,
            });
            showToast('Pengguna berhasil ditambahkan');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }

    function openEditUser(user) {
        document.getElementById('editUserId').value = user.id;
        document.getElementById('editUserName').value = user.name;
        document.getElementById('editUserEmail').value = user.email;
        document.getElementById('editUserPhone').value = user.phone || '';
        document.getElementById('editUserRole').value = user.role;
        document.getElementById('editUserStatus').value = user.is_active ? '1' : '0';
        openModal('editUserModal');
    }

    async function saveUser() {
        const id = document.getElementById('editUserId').value;
        try {
            await apiCall(`/admin/users/${id}`, 'PUT', {
                name: document.getElementById('editUserName').value,
                email: document.getElementById('editUserEmail').value,
                phone: document.getElementById('editUserPhone').value,
                role: document.getElementById('editUserRole').value,
                is_active: document.getElementById('editUserStatus').value == '1',
            });
            showToast('Data pengguna diperbarui');
            setTimeout(() => location.reload(), 1000);
        } catch (e) { showToast(e.message, 'error'); }
    }

    async function deleteUser(id, name) {
        if(!confirm(`Hapus pengguna ${name}?`)) return;
        try {
            await apiCall(`/admin/users/${id}`, 'DELETE');
            showToast('Pengguna berhasil dihapus');
            setTimeout(() => location.reload(), 1000);
        } catch(e) { showToast(e.message, 'error'); }
    }

    function openResetPw(userId, userName) {
        document.getElementById('resetPwUserId').value = userId;
        document.getElementById('resetPwUserName').textContent = userName;
        openModal('resetPwModal');
    }

    async function resetPassword() {
        const id = document.getElementById('resetPwUserId').value;
        const pw = document.getElementById('newPassword').value;
        const pwc = document.getElementById('newPasswordConfirm').value;

        if (pw !== pwc) { showToast('Password tidak cocok!', 'error'); return; }
        if (pw.length < 8) { showToast('Password minimal 8 karakter', 'error'); return; }

        try {
            await apiCall(`/admin/users/${id}/reset-password`, 'POST', {
                password: pw,
                password_confirmation: pwc,
            });
            showToast('Password berhasil direset');
            closeModal('resetPwModal');
        } catch (e) { showToast(e.message, 'error'); }
    }
</script>
@endsection
