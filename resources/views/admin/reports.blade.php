@extends('layouts.app')
@section('title', 'Laporan - Admin')

@section('content')
<style>
    @media print {
        .sidebar, .top-bar-left button, .top-bar-right, .card-header { display: none !important; }
        .main-content { margin-left: 0 !important; width: 100% !important; background: white !important; }
        body { background: white !important; }
        .card { box-shadow: none !important; border: 1px solid #ccc !important; }
        .page-content { padding: 0 !important; }
        #chart-card { display: none !important; }
        .period-selection { display: none !important; }
        .top-bar { display: none !important; }
        .print-title { display: block !important; text-align: center; margin-bottom: 20px; }
        .print-title h2 { margin: 0; font-size: 28px; }
        .print-title p { margin: 5px 0 0 0; font-size: 16px; color: #555; }
    }
    .print-title { display: none; }
</style>
<div class="dashboard-layout">
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Laporan Keuangan</h2>
                <p>Laporan pendapatan {{ $period === 'monthly' ? 'bulanan' : 'tahunan' }}</p>
            </div>
            <div class="top-bar-right">
                <div class="period-toggle">
                    <a href="{{ route('admin.reports', ['period' => 'monthly', 'year' => $year]) }}" class="{{ $period === 'monthly' ? 'active' : '' }}">📅 Bulanan</a>
                    <a href="{{ route('admin.reports', ['period' => 'yearly']) }}" class="{{ $period === 'yearly' ? 'active' : '' }}">📊 Tahunan</a>
                </div>
            </div>
        </div>

        <div class="page-content">
            @if($period === 'monthly')
                <div class="period-selection" style="margin-bottom:20px;display:flex;gap:8px;">
                    <select onchange="window.location.href='{{ route('admin.reports') }}?period=monthly&year='+this.value" class="form-control" style="max-width:150px;">
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            @endif

            <div id="chart-card" class="card" style="margin-bottom:24px;">
                <div class="card-header">
                    <h3><i class="fas fa-chart-bar" style="color:var(--terracotta);"></i> Grafik Pendapatan</h3>
                </div>
                <div class="card-body">
                    <canvas id="reportChart" height="300"></canvas>
                </div>
            </div>

            <div class="card">
                <div class="print-title">
                    <h2>RasaKita</h2>
                    <p>Laporan Pendapatan {{ $period === 'monthly' ? 'Bulanan' : 'Tahunan' }}</p>
                </div>
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin: 0;"><i class="fas fa-table" style="color:var(--terracotta);"></i> Detail Laporan</h3>
                    <div style="display: flex; gap: 10px;">
                        <button class="btn btn-sm" style="background: white; border: 1px solid #ccc;" onclick="window.print()"><i class="fas fa-file-pdf" style="color: red;"></i> Print PDF</button>
                        <button class="btn btn-sm btn-primary" style="background: #28a745; border: none; color: white;" onclick="exportExcel()"><i class="fas fa-file-excel"></i> Export Excel</button>
                    </div>
                </div>
                <div class="card-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Jumlah Transaksi</th>
                                <th>Total Pendapatan</th>
                                <th>Rata-rata per Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $grandTotal = 0; $grandCount = 0; @endphp
                            @foreach($data as $row)
                                @php $grandTotal += $row->total; $grandCount += $row->count; @endphp
                                <tr>
                                    <td><strong>{{ $row->period_name }}</strong></td>
                                    <td>{{ $row->count }} transaksi</td>
                                    <td><strong style="color:var(--terracotta);">Rp {{ number_format($row->total, 0, ',', '.') }}</strong></td>
                                    <td>Rp {{ number_format($row->total / max($row->count, 1), 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background:var(--cream);font-weight:700;">
                                <td>TOTAL</td>
                                <td>{{ $grandCount }} transaksi</td>
                                <td style="color:var(--terracotta);">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($grandTotal / max($grandCount, 1), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const data = @json($data);
    new Chart(document.getElementById('reportChart'), {
        type: 'bar',
        data: {
            labels: data.map(d => d.period_name),
            datasets: [{
                label: 'Pendapatan',
                data: data.map(d => d.total),
                backgroundColor: 'rgba(198, 123, 92, 0.6)',
                borderColor: 'rgba(198, 123, 92, 1)',
                borderWidth: 1,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + new Intl.NumberFormat('id-ID').format(v) } }
            }
        }
    });

    function exportExcel() {
        let csvContent = "data:text/csv;charset=utf-8,\uFEFF";
        csvContent += "Periode;Jumlah Transaksi;Total Pendapatan;Rata-rata per Transaksi\n";
        data.forEach(function(row) {
            let period = `"${row.period_name}"`;
            let count = row.count;
            let total = row.total;
            let avg = Math.floor(total / Math.max(count, 1));
            csvContent += period + ";" + count + ";" + total + ";" + avg + "\n";
        });
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "laporan_pendapatan.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
@endsection
