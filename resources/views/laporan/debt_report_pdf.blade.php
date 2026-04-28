<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hutang & Piutang</title>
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
        <h2>LAPORAN DAFTAR HUTANG & PIUTANG</h2>
        <p>InventoCore ERP - {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tipe</th>
                <th>Subjek</th>
                <th>Total Hutang/Piutang</th>
                <th>Telah Dibayar</th>
                <th>Sisa</th>
                <th>Status</th>
                <th>Jatuh Tempo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($debts as $debt)
            <tr>
                <td>{{ ucfirst($debt->type) }}</td>
                <td>{{ $debt->subject_name }}</td>
                <td>Rp {{ number_format($debt->amount, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($debt->paid_amount, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($debt->amount - $debt->paid_amount, 0, ',', '.') }}</td>
                <td>{{ ucfirst($debt->status) }}</td>
                <td>{{ $debt->due_date ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
