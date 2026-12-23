@extends('layouts.app')

@section('content')
<div x-data="{
        editModal: false,
        editUser: { id: '', name: '', email: '', role: 'kasir' },
        openEdit(user) {
            this.editUser = { id: user.id, name: user.name, email: user.email, role: user.role };
            this.editModal = true;
        }
    }" class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Form Tambah Akun -->
    <div class="bg-white p-4 rounded-lg shadow h-fit">
        <h2 class="font-bold text-lg mb-3">Tambah Akun Baru</h2>
        <form action="{{ route('users.store') }}" method="POST" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full border rounded px-3 py-2" placeholder="Contoh: Kasir Malam">
            </div>
            <div>
                <label class="block mb-1">Email Login</label>
                <input type="email" name="email" required class="w-full border rounded px-3 py-2" placeholder="kasir2@pos.test">
            </div>
            <div>
                <label class="block mb-1">Password</label>
                <input type="password" name="password" required minlength="6" class="w-full border rounded px-3 py-2" placeholder="Minimal 6 karakter">
            </div>
            <div>
                <label class="block mb-1">Role (Hak Akses)</label>
                <select name="role" class="w-full border rounded px-3 py-2">
                    <option value="kasir">Kasir (Hanya Transaksi)</option>
                    <option value="owner">Owner (Akses Penuh)</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded font-bold hover:bg-indigo-700">Simpan Akun</button>
        </form>
    </div>

    <!-- Tabel Daftar Akun -->
    <div class="md:col-span-2 bg-white p-4 rounded-lg shadow">
        <h2 class="font-bold text-lg mb-3">Daftar Akun Pengguna</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-2">Nama</th>
                        <th class="p-2">Email</th>
                        <th class="p-2">Role</th>
                        <th class="p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr class="border-b">
                        <td class="p-2 font-semibold">
                            {{ $user->name }}
                            @if($user->id === auth()->id())
                            <span class="text-xs text-gray-400 font-normal">(Anda)</span>
                            @endif
                        </td>
                        <td class="p-2 text-gray-600">{{ $user->email }}</td>
                        <td class="p-2">
                            <span class="px-2 py-0.5 rounded text-xs font-bold {{ $user->role === 'owner' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="p-2 flex items-center gap-3">
                            <button type="button" @click="openEdit({{ json_encode($user) }})"
                                class="text-indigo-600 hover:underline text-xs font-medium">Edit</button>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline text-xs">Hapus</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit Akun -->
    <div x-show="editModal" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
        <div @click.outside="editModal = false" class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <div class="flex justify-between items-center border-b pb-2 mb-4">
                <h3 class="font-bold text-lg">Edit Akun Pengguna</h3>
                <button type="button" @click="editModal = false" class="text-gray-500 hover:text-gray-800 text-xl">&times;</button>
            </div>

            <form :action="`/users/${editUser.id}`" method="POST" class="space-y-3 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block mb-1">Nama Lengkap</label>
                    <input type="text" name="name" x-model="editUser.name" required class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1">Email Login</label>
                    <input type="email" name="email" x-model="editUser.email" required class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1">Password Baru <span class="text-xs text-gray-400">(Kosongkan jika tidak diganti)</span></label>
                    <input type="password" name="password" minlength="6" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1">Role (Hak Akses)</label>
                    <select name="role" x-model="editUser.role" class="w-full border rounded px-3 py-2">
                        <option value="kasir">Kasir (Hanya Transaksi)</option>
                        <option value="owner">Owner (Akses Penuh)</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t">
                    <button type="button" @click="editModal = false"
                        class="px-4 py-2 rounded border text-gray-600 hover:bg-gray-100">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 rounded bg-indigo-600 text-white font-bold hover:bg-indigo-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    [x-cloak] {
        display: none !important;
    }
</style>
@endsection