@extends('layouts.app')

@section('content')
<div x-data="{
        editModal: false,
        editItem: { id: '', barcode: '', name: '', purchase_price: 0, selling_price: 0, stock: 0 },
        openEdit(product) {
            this.editItem = { ...product };
            this.editModal = true;
        }
    }" class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Form Tambah Barang -->
    <div class="bg-white p-4 rounded-lg shadow h-fit">
        <h2 class="font-bold text-lg mb-3">Tambah Barang Baru</h2>
        <form action="{{ route('products.store') }}" method="POST" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block mb-1">Barcode (Opsional)</label>
                <input type="text" name="barcode" class="w-full border rounded px-3 py-2" placeholder="Contoh: 899123456">
            </div>
            <div>
                <label class="block mb-1">Nama Barang</label>
                <input type="text" name="name" required class="w-full border rounded px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block mb-1">Harga Beli (HPP)</label>
                    <input type="number" name="purchase_price" required class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1">Harga Jual</label>
                    <input type="number" name="selling_price" required class="w-full border rounded px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block mb-1">Stok Awal</label>
                <input type="number" name="stock" required class="w-full border rounded px-3 py-2">
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded font-bold hover:bg-indigo-700">Simpan Barang</button>
        </form>
    </div>

    <!-- Tabel Stok -->
    <div class="md:col-span-2 bg-white p-4 rounded-lg shadow">
        <h2 class="font-bold text-lg mb-3">Daftar Stok Barang</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-2">Barcode / Nama</th>
                        <th class="p-2">Harga Beli</th>
                        <th class="p-2">Harga Jual</th>
                        <th class="p-2">Stok</th>
                        <th class="p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr class="border-b">
                        <td class="p-2">
                            <div class="font-semibold">{{ $product->name }}</div>
                            <div class="text-xs text-gray-500 font-mono">{{ $product->barcode ?? '-' }}</div>
                        </td>
                        <td class="p-2">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                        <td class="p-2 font-semibold">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                        <td class="p-2">
                            <span class="px-2 py-0.5 rounded text-xs font-bold {{ $product->stock <= 5 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="p-2 flex items-center gap-3">
                            <button type="button" @click="openEdit({{ json_encode($product) }})"
                                class="text-indigo-600 hover:underline text-xs font-medium">Edit</button>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit Barang -->
    <div x-show="editModal" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
        <div @click.outside="editModal = false" class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <div class="flex justify-between items-center border-b pb-2 mb-4">
                <h3 class="font-bold text-lg">Edit Data Barang</h3>
                <button type="button" @click="editModal = false" class="text-gray-500 hover:text-gray-800 text-xl">&times;</button>
            </div>

            <form :action="`/products/${editItem.id}`" method="POST" class="space-y-3 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block mb-1">Barcode (Opsional)</label>
                    <input type="text" name="barcode" x-model="editItem.barcode" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1">Nama Barang</label>
                    <input type="text" name="name" x-model="editItem.name" required class="w-full border rounded px-3 py-2">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block mb-1">Harga Beli (HPP)</label>
                        <input type="number" name="purchase_price" x-model="editItem.purchase_price" required class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block mb-1">Harga Jual</label>
                        <input type="number" name="selling_price" x-model="editItem.selling_price" required class="w-full border rounded px-3 py-2">
                    </div>
                </div>
                <div>
                    <label class="block mb-1">Stok</label>
                    <input type="number" name="stock" x-model="editItem.stock" required class="w-full border rounded px-3 py-2">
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
    [x-cloak] { display: none !important; }
</style>
@endsection
