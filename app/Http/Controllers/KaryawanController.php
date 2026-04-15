<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function dashboard()
    {
        $pendingOrders = Order::with('items.menu', 'user', 'table')
            ->whereIn('status', ['confirmed', 'preparing', 'ready'])
            ->orderBy('created_at')
            ->get();

        $completedToday = Order::whereDate('created_at', today())
            ->whereIn('status', ['delivered', 'completed'])
            ->count();

        $totalPendingCount = Order::whereIn('status', ['confirmed', 'preparing'])->count();
        $readyCount = Order::where('status', 'ready')->count();

        return view('karyawan.dashboard', compact('pendingOrders', 'completedToday', 'totalPendingCount', 'readyCount'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:preparing,ready,delivered,completed',
        ]);

        $order->update(['status' => $request->status]);

        // If delivered and dine_in, set table available
        if ($request->status === 'completed' && $order->table_id) {
            $order->table->update(['status' => 'available']);
        }

        return response()->json([
            'message' => 'Status pesanan diperbarui ke: ' . $this->getStatusLabel($request->status),
        ]);
    }

    public function orderHistory(Request $request)
    {
        $orders = Order::with('items.menu', 'user', 'table')
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->date, fn($q, $d) => $q->whereDate('created_at', $d))
            ->orderByDesc('created_at')
            ->simplePaginate(15);

        return view('karyawan.order-history', compact('orders'));
    }

    private function getStatusLabel(string $status): string
    {
        return match ($status) {
            'pending' => 'Menunggu',
            'confirmed' => 'Dikonfirmasi',
            'preparing' => 'Sedang Disiapkan',
            'ready' => 'Siap',
            'delivered' => 'Diantar',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => $status,
        };
    }
}
