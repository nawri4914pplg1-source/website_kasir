<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Struk - {{ $sale->invoice_number }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; padding: 20px; }
        .text-center { text-align: center; }
        .divider { border-bottom: 1px dashed #000; margin: 10px 0; }
        .flex { display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 4px 0; }
        .total { font-weight: bold; font-size: 16px; margin-top: 10px; }
        @media print {
            body { padding: 0; margin: 0; width: 58mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <h2 style="margin: 0;">KASIR NARWI</h2>
        <p style="font-size: 12px;">Jl. Raya No. 123, Kota Narwi<br>Telp: 0812-3456-7890</p>
    </div>

    <div class="divider"></div>

    <div style="font-size: 12px;">
        <p>No: {{ $sale->invoice_number }}</p>
        <p>Tgl: {{ $sale->created_at->format('d/m/Y H:i') }}</p>
        <p>Kasir: {{ $sale->user->name }}</p>
    </div>

    <div class="divider"></div>

    <table>
        @foreach($sale->details as $detail)
        <tr>
            <td colspan="2">{{ $detail->product->name }}</td>
        </tr>
        <tr>
            <td>{{ $detail->quantity }} x {{ number_format($detail->price, 0, ',', '.') }}</td>
            <td style="text-align: right;">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    <div class="flex">
        <span>Subtotal:</span>
        <span>{{ number_format($sale->total_price - $sale->tax + $sale->discount, 0, ',', '.') }}</span>
    </div>
    <div class="flex">
        <span>Diskon:</span>
        <span>-{{ number_format($sale->discount, 0, ',', '.') }}</span>
    </div>
    <div class="flex">
        <span>Pajak (10%):</span>
        <span>{{ number_format($sale->tax, 0, ',', '.') }}</span>
    </div>
    
    <div class="divider"></div>
    
    <div class="flex total">
        <span>TOTAL:</span>
        <span>{{ number_format($sale->total_price, 0, ',', '.') }}</span>
    </div>
    
    <div class="flex" style="font-size: 12px; margin-top: 5px;">
        <span>Bayar ({{ strtoupper($sale->payment_method) }}):</span>
        <span>{{ number_format($sale->pay_amount, 0, ',', '.') }}</span>
    </div>
    <div class="flex" style="font-size: 12px;">
        <span>Kembalian:</span>
        <span>{{ number_format($sale->change_amount, 0, ',', '.') }}</span>
    </div>

    <div class="divider"></div>

    <div class="text-center" style="font-size: 10px; margin-top: 20px;">
        <p>TERIMA KASIH ATAS KUNJUNGAN ANDA</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan.</p>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer;">Tutup Halaman</button>
    </div>
</body>
</html>
