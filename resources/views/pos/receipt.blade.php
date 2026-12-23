<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $transaction->invoice_code }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            width: 58mm;
            margin: 0 auto;
            padding: 8px;
            font-size: 12px;
            color: #000;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; }
        @media print {
            .no-print { display: none; }
            @page { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="center">
        <strong>TOKO CONTOH</strong><br>
        Jl. Contoh No. 123, Yogyakarta<br>
        Telp: 0812-3456-7890
    </div>
    <div class="line"></div>
    <div>
        No: {{ $transaction->invoice_code }}<br>
        Tgl: {{ $transaction->created_at->format('d/m/Y H:i') }}
    </div>
    <div class="line"></div>
    <table>
        @foreach($transaction->items as $item)
        <tr>
            <td colspan="2">{{ $item->product->name }}</td>
        </tr>
        <tr>
            <td>{{ $item->qty }} x {{ number_format($item->selling_price, 0, ',', '.') }}</td>
            <td class="right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
    <div class="line"></div>
    <table>
        <tr>
            <td><strong>TOTAL</strong></td>
            <td class="right"><strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="right">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="right">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
        </tr>
    </table>
    <div class="line"></div>
    <div class="center">
        Terima kasih atas kunjungan Anda!<br>
        Barang yang dibeli tidak dapat ditukar.
    </div>

    <div class="no-print center" style="margin-top: 16px;">
        <button onclick="window.print()">Cetak Ulang</button>
        <a href="{{ route('pos.index') }}" style="margin-left: 8px;">Kembali</a>
    </div>
</body>
</html>
