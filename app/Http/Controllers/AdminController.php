<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $period = $request->input('period', 'monthly');
        $year = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));

        // Revenue data
        $revenueQuery = Payment::where('status', 'approved')
            ->whereYear('paid_at', $year);

        if ($period === 'monthly') {
            $revenueQuery->whereMonth('paid_at', $month);
        }

        $totalRevenue = $revenueQuery->sum('amount');
        $totalOrders = Order::whereYear('created_at', $year);
        if ($period === 'monthly') {
            $totalOrders->whereMonth('created_at', $month);
        }
        $totalOrdersCount = $totalOrders->count();

        // Chart data
        if ($period === 'monthly') {
            $chartData = Payment::where('status', 'approved')
                ->whereYear('paid_at', $year)
                ->whereMonth('paid_at', $month)
                ->selectRaw('DAY(paid_at) as day, SUM(amount) as total')
                ->groupByRaw('DAY(paid_at)')
                ->orderBy('day')
                ->get();
        } else {
            $chartData = Payment::where('status', 'approved')
                ->whereYear('paid_at', $year)
                ->selectRaw('MONTH(paid_at) as month, SUM(amount) as total')
                ->groupByRaw('MONTH(paid_at)')
                ->orderBy('month')
                ->get();
        }

        // Pending payments
        $pendingPayments = Payment::with('order.user')
            ->where('status', 'waiting_approval')
            ->orderByDesc('created_at')
            ->get();

        $recentOrders = Order::with('user', 'payment')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'period', 'year', 'month', 'totalRevenue', 'totalOrdersCount',
            'chartData', 'pendingPayments', 'recentOrders'
        ));
    }

    public function approvePayment(Payment $payment)
    {
        $payment->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        return response()->json(['message' => 'Pembayaran disetujui']);
    }

    public function rejectPayment(Payment $payment)
    {
        $payment->update([
            'status' => 'failed',
        ]);

        $payment->order->update(['status' => 'cancelled']);

        return response()->json(['message' => 'Pembayaran ditolak']);
    }

    public function users()
    {
        $users = User::where('role', '!=', 'superadmin')
            ->orderByDesc('created_at')
            ->simplePaginate(15);
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,karyawan,pelanggan',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json(['message' => 'Pengguna berhasil dibuat']);
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,karyawan,pelanggan',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
        ]);

        return response()->json(['message' => 'Data pengguna diperbarui']);
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Tidak dapat menghapus akun sendiri'], 422);
        }
        if ($user->role === 'superadmin') {
            return response()->json(['message' => 'Tidak memiliki akses untuk menghapus superadmin'], 403);
        }
        $user->delete();
        return response()->json(['message' => 'Pengguna berhasil dihapus']);
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user->update(['password' => Hash::make($request->password)]);

        return response()->json(['message' => 'Password berhasil direset']);
    }

    public function payments()
    {
        $payments = Payment::with('order.user')
            ->orderByDesc('created_at')
            ->simplePaginate(15);
        return view('admin.payments', compact('payments'));
    }

    public function reports(Request $request)
    {
        $period = $request->input('period', 'monthly');
        $year = $request->input('year', date('Y'));

        if ($period === 'monthly') {
            $data = Payment::where('status', 'approved')
                ->whereYear('paid_at', $year)
                ->selectRaw('MONTH(paid_at) as period_num, MONTHNAME(paid_at) as period_name, SUM(amount) as total, COUNT(*) as count')
                ->groupByRaw('MONTH(paid_at), MONTHNAME(paid_at)')
                ->orderBy('period_num')
                ->get();
        } else {
            $data = Payment::where('status', 'approved')
                ->selectRaw('YEAR(paid_at) as period_num, YEAR(paid_at) as period_name, SUM(amount) as total, COUNT(*) as count')
                ->groupByRaw('YEAR(paid_at)')
                ->orderBy('period_num')
                ->get();
        }

        return view('admin.reports', compact('data', 'period', 'year'));
    }

    public function exportReport(Request $request)
    {
        $period = $request->input('period', 'monthly');
        $year = $request->input('year', date('Y'));
        $format = $request->input('format', 'csv');

        if ($period === 'monthly') {
            $data = Payment::where('status', 'approved')
                ->whereYear('paid_at', $year)
                ->selectRaw('MONTH(paid_at) as period_num, MONTHNAME(paid_at) as period_name, SUM(amount) as total, COUNT(*) as count')
                ->groupByRaw('MONTH(paid_at), MONTHNAME(paid_at)')
                ->orderBy('period_num')
                ->get();
        } else {
            $data = Payment::where('status', 'approved')
                ->selectRaw('YEAR(paid_at) as period_num, YEAR(paid_at) as period_name, SUM(amount) as total, COUNT(*) as count')
                ->groupByRaw('YEAR(paid_at)')
                ->orderBy('period_num')
                ->get();
        }

        if ($format === 'csv') {
            return $this->exportCsv($data, $period, $year);
        } elseif ($format === 'pdf') {
            return $this->exportPdf($data, $period, $year);
        }
    }

    private function exportCsv($data, $period, $year)
    {
        $fileName = "Laporan_Keuangan_{$period}_{$year}.csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Periode', 'Jumlah Transaksi', 'Total Pendapatan', 'Rata-rata'];

        $callback = function() use($data, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $grandTotal = 0;
            $grandCount = 0;

            foreach ($data as $row) {
                $avg = $row->total / max($row->count, 1);
                fputcsv($file, [$row->period_name, $row->count, $row->total, $avg]);
                $grandTotal += $row->total;
                $grandCount += $row->count;
            }

            fputcsv($file, ['TOTAL', $grandCount, $grandTotal, $grandTotal / max($grandCount, 1)]);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportPdf($data, $period, $year)
    {
        $pdf = Pdf::loadView('admin.reports-pdf', compact('data', 'period', 'year'));
        return $pdf->download("Laporan_Keuangan_{$period}_{$year}.pdf");
    }
}
