<!DOCTYPE html>
<html>
<head>
    <title>Laporan Laba Rugi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .stat-box { padding: 20px; border: 1px solid #ddd; margin-bottom: 10px; border-radius: 8px; }
        .income { color: green; }
        .expense { color: red; }
        .profit { font-weight: bold; font-size: 18px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN LABA RUGI</h1>
        <p>Periode: S/D {{ date('d F Y') }}</p>
    </div>

    <div class="stat-box">
        <p>Total Pendapatan (Income)</p>
        <h2 class="income">Rp {{ number_format($income, 0, ',', '.') }}</h2>
    </div>

    <div class="stat-box">
        <p>Total Pengeluaran (Expense)</p>
        <h2 class="expense">Rp {{ number_format($expense, 0, ',', '.') }}</h2>
    </div>

    <div class="stat-box" style="background-color: #f9f9f9;">
        <p>Laba Bersih (Net Profit)</p>
        <h2 class="profit {{ $profit >= 0 ? 'income' : 'expense' }}">
            Rp {{ number_format($profit, 0, ',', '.') }}
        </h2>
    </div>

    <div style="margin-top: 50px; text-align: right;">
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
