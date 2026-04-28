<!DOCTYPE html>
<html>
<head>
    <title>Kartu Stok - {{ $item->name }}</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>KARTU STOK BARANG</h2>
        <p>Nama Barang: <b>{{ $item->name }}</b></p>
        <p>SKU: {{ $item->sku }}</p>
        <p>Stok Akhir: <b>{{ $item->stock }}</b></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tipe</th>
                <th>Masuk/Keluar</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($history as $trx)
            <tr>
                <td>{{ date('d/m/Y H:i', strtotime($trx->transaction_date)) }}</td>
                <td>{{ $trx->type === 'income' ? 'Masuk' : 'Keluar' }}</td>
                <td>{{ $trx->quantity }}</td>
                <td>{{ $trx->note ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
