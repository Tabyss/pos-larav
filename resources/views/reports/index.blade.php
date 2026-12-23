@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
    <h1 class="text-xl font-bold">Laporan Laba Rugi Bulanan</h1>
    <div class="flex flex-wrap gap-2 text-sm">
        <form method="GET" class="flex gap-2">
            <select name="month" class="border rounded px-2 py-1">
                @for($m=1; $m<=12; $m++)
                    <option value="{{ sprintf('%02d', $m) }}" {{ $month == sprintf('%02d', $m) ? 'selected' : '' }}>
                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                    @endfor
            </select>
            <input type="number" name="year" value="{{ $year }}" class="border rounded px-2 py-1 w-20">
            <button class="bg-indigo-600 text-white px-3 py-1 rounded">Filter</button>
        </form>
        <a href="{{ route('reports.export', ['month' => $month, 'year' => $year]) }}"
            class="bg-green-600 text-white px-3 py-1 rounded font-medium hover:bg-green-700 inline-flex items-center">
            Export CSV
        </a>
    </div>
</div>



<!-- Ringkasan Kartu -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-500">
        <div class="text-xs text-gray-500">Total Omzet</div>
        <div class="text-lg font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-500">
        <div class="text-xs text-gray-500">Laba Kotor (Margin)</div>
        <div class="text-lg font-bold text-green-600">Rp {{ number_format($grossProfit, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow border-l-4 border-red-500">
        <div class="text-xs text-gray-500">Total Pengeluaran</div>
        <div class="text-lg font-bold text-red-600">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow border-l-4 border-indigo-600">
        <div class="text-xs text-gray-500">Laba Bersih</div>
        <div class="text-lg font-bold {{ $netProfit >= 0 ? 'text-indigo-600' : 'text-red-600' }}">
            Rp {{ number_format($netProfit, 0, ',', '.') }}
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Catat Pengeluaran -->
    <div class="bg-white p-4 rounded-lg shadow">
        <h2 class="font-bold mb-3">Catat Pengeluaran Operasional</h2>
        <form action="{{ route('expenses.store') }}" method="POST" class="space-y-3 text-sm mb-4">
            @csrf
            <input type="text" name="description" required placeholder="Keterangan (misal: Listrik, Gaji, Plastik)" class="w-full border rounded px-3 py-2">
            <div class="grid grid-cols-2 gap-2">
                <input type="number" name="amount" required placeholder="Nominal (Rp)" class="w-full border rounded px-3 py-2">
                <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required class="w-full border rounded px-3 py-2">
            </div>
            <button class="bg-red-600 text-white px-4 py-2 rounded font-bold w-full">Simpan Pengeluaran</button>
        </form>
        <div class="max-h-48 overflow-y-auto text-sm">
            @forelse($expenses as $exp)
            <div class="flex justify-between items-center border-b py-2 gap-2">
                <div>
                    <div class="font-medium">{{ $exp->description }}</div>
                    <div class="text-xs text-gray-500">{{ $exp->expense_date }}</div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <div class="font-semibold text-red-600">- Rp {{ number_format($exp->amount, 0, ',', '.') }}</div>
                    <form action="{{ route('expenses.destroy', $exp) }}" method="POST" onsubmit="return confirm('Hapus pengeluaran ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-gray-400 hover:text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-400 py-4">Belum ada pengeluaran bulan ini.</div>
            @endforelse
        </div>
    </div>

    <!-- Ringkasan Transaksi Bulan Ini -->
    <div class="bg-white p-4 rounded-lg shadow">
        <h2 class="font-bold mb-3">Riwayat Penjualan Bulan Ini</h2>
        <div class="max-h-80 overflow-y-auto text-sm">
            @foreach($transactions as $trx)
            <div class="flex justify-between border-b py-2">
                <div>
                    <div class="font-mono text-xs">{{ $trx->invoice_code }}</div>
                    <div class="text-xs text-gray-500">{{ $trx->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="text-right">
                    <div class="font-semibold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</div>
                    <div class="text-xs text-green-600">Laba: Rp {{ number_format($trx->total_profit, 0, ',', '.') }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection