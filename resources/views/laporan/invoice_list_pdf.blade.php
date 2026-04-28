<!DOCTYPE html>
<html>
<head>
    <title>Laporan Faktur / Invoice</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .status-paid { color: green; font-weight: bold; }
        .status-unpaid { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DAFTAR FAKTUR / INVOICE</h2>
        <p>InventoCore ERP - {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Faktur</th>
                <th>Tipe</th>
                <th>Subtotal</th>
                <th>PPN (11%)</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal Buat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
            <tr>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->type === 'sales' ? 'Penjualan' : 'Pembelian' }}</td>
                <td>Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($invoice->tax, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                <td class="status-{{ $invoice->payment_status }}">
                    {{ ucfirst($invoice->payment_status) }}
                </td>
                <td>{{ $invoice->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
