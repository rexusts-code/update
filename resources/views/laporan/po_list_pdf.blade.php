<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pesanan Pembelian</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .status-received { color: green; font-weight: bold; }
        .status-pending { color: orange; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PESANAN PEMBELIAN (PO)</h2>
        <p>InventoCore ERP - {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No. PO</th>
                <th>Pemasok</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Total Nilai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pos as $po)
            <tr>
                <td>{{ $po->po_number }}</td>
                <td>{{ $po->supplier->name ?? '-' }}</td>
                <td>{{ $po->item->name ?? '-' }}</td>
                <td>{{ $po->quantity }}</td>
                <td>{{ date('d/m/Y', strtotime($po->order_date)) }}</td>
                <td>Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                <td class="status-{{ $po->status }}">
                    {{ ucfirst($po->status) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
