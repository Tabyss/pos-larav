@extends('layouts.app')

@section('content')
<div x-data="posApp()" class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Kolom Kiri: Scanner & Produk -->
    <div class="md:col-span-2 space-y-4">
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="flex justify-between items-center mb-3">
                <h2 class="font-bold text-lg">Scan Barcode Produk</h2>
                <button @click="toggleScanner()" class="px-3 py-1.5 rounded text-sm font-medium text-white"
                    :class="scanning ? 'bg-red-600' : 'bg-indigo-600'">
                    <span x-text="scanning ? 'Tutup Kamera' : 'Buka Kamera Scanner'"></span>
                </button>
            </div>
            <div id="reader" class="w-full max-w-sm mx-auto" x-show="scanning"></div>

            <!-- Input Manual / USB Scanner -->
            <div class="mt-3 flex gap-2">
                <input type="text" x-model="manualBarcode" @keydown.enter="searchBarcode(manualBarcode)"
                    placeholder="Ketik/scan barcode lalu tekan Enter..."
                    class="w-full border rounded px-3 py-2 text-sm">
                <button @click="searchBarcode(manualBarcode)" class="bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
            </div>
        </div>

        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="font-bold text-lg mb-3">Pilih Produk Cepat</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-96 overflow-y-auto">
                @foreach($products as $product)
                <button @click="addToCart({{ json_encode($product) }})"
                    class="border p-3 rounded text-left hover:bg-indigo-50 transition">
                    <div class="font-semibold text-sm truncate">{{ $product->name }}</div>
                    <div class="text-indigo-600 font-bold text-sm">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</div>
                    <div class="text-xs text-gray-500">Stok: {{ $product->stock }}</div>
                </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Keranjang & Pembayaran -->
    <div class="bg-white p-4 rounded-lg shadow h-fit">
        <h2 class="font-bold text-lg border-b pb-2 mb-3">Keranjang</h2>
        <div class="space-y-3 max-h-64 overflow-y-auto mb-4">
            <template x-for="(item, index) in cart" :key="item.id">
                <div class="flex justify-between items-center text-sm border-b pb-2">
                    <div>
                        <div class="font-medium" x-text="item.name"></div>
                        <div class="text-gray-500" x-text="'Rp ' + formatRupiah(item.selling_price)"></div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button @click="updateQty(index, -1)" class="w-6 h-6 bg-gray-200 rounded">-</button>
                        <span x-text="item.qty" class="w-4 text-center"></span>
                        <button @click="updateQty(index, 1)" class="w-6 h-6 bg-gray-200 rounded">+</button>
                    </div>
                </div>
            </template>
            <div x-show="cart.length === 0" class="text-center text-gray-400 text-sm py-4">Keranjang kosong</div>
        </div>

        <div class="border-t pt-3 space-y-2 text-sm">
            <div class="flex justify-between font-bold text-lg">
                <span>Total:</span>
                <span x-text="'Rp ' + formatRupiah(totalAmount())"></span>
            </div>
            <div>
                <label class="block text-gray-600 mb-1">Uang Bayar (Rp)</label>
                <input type="number" x-model.number="paidAmount" class="w-full border rounded px-3 py-2 font-bold text-lg">
            </div>
            <div class="flex justify-between text-gray-600">
                <span>Kembalian:</span>
                <span x-text="'Rp ' + formatRupiah(Math.max(0, paidAmount - totalAmount()))"></span>
            </div>
            <button @click="checkout()" :disabled="cart.length === 0 || loading"
                class="w-full bg-green-600 text-white py-3 rounded-lg font-bold mt-2 hover:bg-green-700 disabled:opacity-50">
                <span x-text="loading ? 'Memproses...' : 'Bayar & Simpan Transaksi'"></span>
            </button>
        </div>
    </div>
</div>

<!-- Riwayat Kasir Hari Ini -->
<div class="bg-white p-4 rounded-lg shadow mt-6">
    <h2 class="font-bold text-lg mb-3">Transaksi Hari Ini ({{ date('d M Y') }})</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-2">Invoice</th>
                    <th class="p-2">Waktu</th>
                    <th class="p-2">Total</th>
                    <th class="p-2">Laba Kotor</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($todayTransactions as $trx)
                <tr class="border-b">
                    <td class="p-2 font-mono">{{ $trx->invoice_code }}</td>
                    <td class="p-2">{{ $trx->created_at->format('H:i') }}</td>
                    <td class="p-2 font-semibold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    <td class="p-2 text-green-600">Rp {{ number_format($trx->total_profit, 0, ',', '.') }}</td>
                    <td class="p-2">
                        <a href="{{ route('pos.receipt', $trx->invoice_code) }}" target="_blank" class="text-indigo-600 hover:underline text-xs">Cetak Struk</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-400">Belum ada transaksi hari ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function posApp() {
        return {
            cart: [],
            paidAmount: 0,
            manualBarcode: '',
            scanning: false,
            loading: false,
            html5QrCode: null,

            formatRupiah(num) {
                return new Intl.NumberFormat('id-ID').format(num);
            },
            totalAmount() {
                return this.cart.reduce((sum, item) => sum + (item.selling_price * item.qty), 0);
            },
            addToCart(product) {
                let existing = this.cart.find(i => i.id === product.id);
                if (existing) {
                    if (existing.qty < product.stock) existing.qty++;
                    else alert('Stok maksimal tercapai!');
                } else {
                    this.cart.push({
                        ...product,
                        qty: 1
                    });
                }
            },
            updateQty(index, delta) {
                let item = this.cart[index];
                item.qty += delta;
                if (item.qty <= 0) this.cart.splice(index, 1);
                else if (item.qty > item.stock) {
                    item.qty = item.stock;
                    alert('Stok tidak mencukupi!');
                }
            },
            async searchBarcode(code) {
                if (!code) return;
                this.manualBarcode = code;
                try {
                    let res = await fetch(`/api/products/barcode/${encodeURIComponent(code)}`);
                    if (!res.ok) throw new Error(`Produk dengan barcode ${code} tidak ditemukan!`);
                    let product = await res.json();
                    this.addToCart(product);
                    this.manualBarcode = '';
                } catch (e) {
                    alert(e.message);
                }
            },
            toggleScanner() {
                if (this.scanning) {
                    this.html5QrCode.stop().then(() => {
                        this.scanning = false;
                    }).catch(() => {
                        this.scanning = false;
                    });
                    return;
                }
                this.scanning = true;
                this.$nextTick(() => {
                    this.html5QrCode = new Html5Qrcode("reader", {
                        experimentalFeatures: {
                            useBarCodeDetectorIfSupported: true
                        },
                        formatsToSupport: [
                            Html5QrcodeSupportedFormats.EAN_13,
                            Html5QrcodeSupportedFormats.EAN_8,
                            Html5QrcodeSupportedFormats.UPC_A,
                            Html5QrcodeSupportedFormats.CODE_128,
                            Html5QrcodeSupportedFormats.QR_CODE
                        ]
                    });

                    this.html5QrCode.start({
                            facingMode: "environment"
                        }, {
                            fps: 20,
                            qrbox: (viewfinderWidth, viewfinderHeight) => {
                                return {
                                    width: Math.floor(viewfinderWidth * 0.8),
                                    height: Math.floor(viewfinderHeight * 0.45)
                                };
                            }
                        },
                        (decodedText) => {
                            this.manualBarcode = decodedText;
                            this.searchBarcode(decodedText);
                            this.html5QrCode.pause();
                            setTimeout(() => {
                                if (this.scanning) this.html5QrCode.resume();
                            }, 1500);
                        },
                        (errorMessage) => {}
                    ).catch(err => {
                        alert("Gagal mengakses kamera (pastikan pakai HTTPS atau localhost).");
                        this.scanning = false;
                    });
                });
            },
            async checkout() {
                if (this.paidAmount < this.totalAmount()) {
                    alert('Uang bayar kurang!');
                    return;
                }
                this.loading = true;
                try {
                    let res = await fetch('{{ route("pos.checkout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            cart: this.cart,
                            paid_amount: this.paidAmount
                        })
                    });
                    let data = await res.json();
                    if (!res.ok) throw new Error(data.message);
                    alert(data.message);
                    window.open(`/pos/receipt/${data.invoice}`, '_blank');
                    window.location.reload();
                } catch (e) {
                    alert(e.message);
                } finally {
                    this.loading = false;
                }
            }
        }
    }
</script>
@endsection