<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan POS</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENJUALAN KASIR (POS)</h2>
        <p>InventoCore ERP - {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Harga Satuan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($transactions as $trx)
            @php $grandTotal += $trx->total_price; @endphp
            <tr>
                <td>{{ date('d/m/Y H:i', strtotime($trx->transaction_date)) }}</td>
                <td>{{ $trx->item->name }}</td>
                <td>{{ $trx->quantity }}</td>
                <td style="text-transform: uppercase;">{{ $trx->payment_method ?? 'cash' }}</td>
                <td>Rp {{ number_format($trx->item->price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #eee; font-weight: bold;">
                <td colspan="5" style="text-align: right;">GRAND TOTAL</td>
                <td>Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
