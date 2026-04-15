<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan - RasaKita</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { margin-top: 30px; text-align: right; }
        .total-row { font-weight: bold; background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Keuangan RasaKita</h1>
        <p>Periode: {{ $period === 'monthly' ? 'Bulanan' : 'Tahunan' }} ({{ $year }})</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Periode</th>
                <th>Jumlah Transaksi</th>
                <th>Total Pendapatan</th>
                <th>Rata-rata</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; $grandCount = 0; @endphp
            @foreach($data as $row)
                @php $grandTotal += $row->total; $grandCount += $row->count; @endphp
                <tr>
                    <td>{{ $row->period_name }}</td>
                    <td>{{ $row->count }}</td>
                    <td>Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($row->total / max($row->count, 1), 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td>TOTAL</td>
                <td>{{ $grandCount }}</td>
                <td>Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($grandTotal / max($grandCount, 1), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
