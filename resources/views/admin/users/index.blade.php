@extends('layouts.app')

@section('page_title', 'Data Petugas')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h3 class="text-2xl font-bold text-white">Kelola Petugas</h3>
        <p class="text-slate-400">Tambah, edit, atau hapus akses kasir dan admin.</p>
    </div>
    @if(Auth::user()->role === 'admin')
    <button onclick="openModal('addUserModal')" class="bg-brand-primary hover:bg-blue-600 text-white px-6 py-3 rounded-xl flex items-center transition-all">
        <i data-lucide="user-plus" class="w-5 h-5 mr-2"></i>
        Tambah Petugas
    </button>
    @endif
</div>

<div class="card-glass rounded-3xl overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-white/5 bg-white/5 text-slate-400 text-sm uppercase tracking-wider">
                <th class="px-8 py-4 font-semibold">Petugas</th>
                <th class="px-8 py-4 font-semibold">Role</th>
                <th class="px-8 py-4 font-semibold">Kontak</th>
                <th class="px-8 py-4 font-semibold">Status</th>
                @if(Auth::user()->role === 'admin')
                <th class="px-8 py-4 font-semibold text-right">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($users as $user)
            <tr class="hover:bg-white/5 transition-all group">
                <td class="px-8 py-6">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center mr-3 overflow-hidden">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1e293b&color=fff" alt="">
                        </div>
                        <div>
                            <p class="text-white font-medium">{{ $user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $user->role === 'admin' ? 'bg-purple-500/10 text-purple-400' : 'bg-blue-500/10 text-blue-400' }}">
                        {{ strtoupper($user->role) }}
                    </span>
                </td>
                <td class="px-8 py-6 text-slate-300 text-sm">
                    {{ $user->phone ?? '-' }}
                </td>
                <td class="px-8 py-6">
                    <span class="flex items-center text-xs text-green-400">
                        <span class="w-2 h-2 rounded-full bg-green-400 mr-2 animate-pulse"></span>
                        Aktif
                    </span>
                </td>
                @if(Auth::user()->role === 'admin')
                <td class="px-8 py-6 text-right">
                    <div class="flex justify-end space-x-2">
                        <button onclick="editUser({{ $user }})" class="p-2 rounded-lg hover:bg-brand-primary/10 text-slate-400 hover:text-brand-primary transition-all">
                            <i data-lucide="edit-3" class="w-5 h-5"></i>
                        </button>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="p-2 rounded-lg hover:bg-red-500/10 text-slate-400 hover:text-red-500 transition-all">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Placeholder (Simplified) -->
<div id="addUserModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="card-glass w-full max-w-lg rounded-3xl p-8 shadow-2xl relative">
        <button onclick="closeModal('addUserModal')" class="absolute top-6 right-6 text-slate-400 hover:text-white">
            <i data-lucide="x"></i>
        </button>
        <h3 class="text-2xl font-bold text-white mb-6">Tambah Petugas Baru</h3>
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-slate-400 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Role</label>
                    <select name="role" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                        <option value="kasir" class="bg-slate-900">Kasir</option>
                        <option value="admin" class="bg-slate-900">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">No. HP</label>
                    <input type="text" name="phone" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
            </div>
            <button type="submit" class="w-full mt-6 bg-brand-primary py-4 rounded-xl text-white font-bold hover:bg-blue-600 transition-all">Simpan Petugas</button>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="card-glass w-full max-w-lg rounded-3xl p-8 shadow-2xl relative">
        <button onclick="closeModal('editUserModal')" class="absolute top-6 right-6 text-slate-400 hover:text-white">
            <i data-lucide="x"></i>
        </button>
        <h3 class="text-2xl font-bold text-white mb-6">Edit Petugas</h3>
        <form id="editUserForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm text-slate-400 mb-1">Nama Lengkap</label>
                <input type="text" name="name" id="edit_name" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Email</label>
                    <input type="email" name="email" id="edit_email" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Password (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Role</label>
                    <select name="role" id="edit_role" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                        <option value="kasir" class="bg-slate-900">Kasir</option>
                        <option value="admin" class="bg-slate-900">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">No. HP</label>
                    <input type="text" name="phone" id="edit_phone" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
            </div>
            <button type="submit" class="w-full mt-6 bg-brand-primary py-4 rounded-xl text-white font-bold hover:bg-blue-600 transition-all">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    function editUser(user) {
        document.getElementById('editUserForm').action = `/admin/users/${user.id}`;
        document.getElementById('edit_name').value = user.name;
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_role').value = user.role;
        document.getElementById('edit_phone').value = user.phone || '';
        openModal('editUserModal');
    }
</script>
@endsection
