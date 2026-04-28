<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok Opname</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .variance-up { color: green; font-weight: bold; }
        .variance-down { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENYESUAIAN STOK (OPNAME)</h2>
        <p>InventoCore ERP - {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Stok Sistem</th>
                <th>Stok Fisik</th>
                <th>Selisih</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($opnames as $opname)
            <tr>
                <td>{{ date('d/m/Y H:i', strtotime($opname->opname_date)) }}</td>
                <td>{{ $opname->item->name }}</td>
                <td>{{ $opname->system_qty }}</td>
                <td>{{ $opname->physical_qty }}</td>
                <td class="{{ $opname->variance > 0 ? 'variance-up' : ($opname->variance < 0 ? 'variance-down' : '') }}">
                    {{ $opname->variance > 0 ? '+' : '' }}{{ $opname->variance }}
                </td>
                <td>{{ $opname->note ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
