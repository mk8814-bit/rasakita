<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Support\Str;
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
                ->get()
                ->groupBy(function($item) {
                    return \Carbon\Carbon::parse($item->paid_at)->format('j');
                })->map(function($row, $key) {
                    return (object)[
                        'day' => (int)$key,
                        'total' => $row->sum('amount')
                    ];
                })->sortBy('day')->values();
        } else {
            $chartData = Payment::where('status', 'approved')
                ->whereYear('paid_at', $year)
                ->get()
                ->groupBy(function($item) {
                    return \Carbon\Carbon::parse($item->paid_at)->format('n');
                })->map(function($row, $key) {
                    return (object)[
                        'month' => (int)$key,
                        'total' => $row->sum('amount')
                    ];
                })->sortBy('month')->values();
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

    public function users(Request $request)
    {
        $users = User::where('role', '!=', 'superadmin')
            ->when($request->search, function($q, $s) {
                $q->where(function($query) use ($s) {
                    $query->where('name', 'like', "%{$s}%")
                          ->orWhere('email', 'like', "%{$s}%");
                });
            })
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
            'is_active' => 'boolean',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'is_active' => $request->has('is_active') ? $request->is_active : $user->is_active,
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
                ->get()
                ->groupBy(function($item) {
                    return \Carbon\Carbon::parse($item->paid_at)->format('n');
                })->map(function($row, $key) {
                    return (object)[
                        'period_num' => (int)$key,
                        'period_name' => \Carbon\Carbon::parse($row->first()->paid_at)->translatedFormat('F'),
                        'total' => $row->sum('amount'),
                        'count' => $row->count()
                    ];
                })->sortBy('period_num')->values();
        } else {
            $data = Payment::where('status', 'approved')
                ->get()
                ->groupBy(function($item) {
                    return \Carbon\Carbon::parse($item->paid_at)->format('Y');
                })->map(function($row, $key) {
                    return (object)[
                        'period_num' => (int)$key,
                        'period_name' => $key,
                        'total' => $row->sum('amount'),
                        'count' => $row->count()
                    ];
                })->sortBy('period_num')->values();
        }

        return view('admin.reports', compact('data', 'period', 'year'));
    }

    // ---- MENU MANAGEMENT ----
    public function menus(Request $request)
    {
        $menus = Menu::with('category')
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->category_id, fn($q, $c) => $q->where('category_id', $c))
            ->orderByDesc('created_at')
            ->simplePaginate(15);

        $categories = Category::all();
        return view('admin.menus', compact('menus', 'categories'));
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $data = $request->only('name', 'category_id', 'price', 'description', 'is_available', 'is_featured');
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(5);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($data);
        return response()->json(['message' => 'Menu berhasil ditambahkan']);
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'category_id', 'price', 'description', 'is_available', 'is_featured');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);
        return response()->json(['message' => 'Menu berhasil diperbarui']);
    }

    public function deleteMenu(Menu $menu)
    {
        $menu->delete();
        return response()->json(['message' => 'Menu berhasil dihapus']);
    }

    public function toggleMenuStatus(Menu $menu)
    {
        $menu->update(['is_available' => !$menu->is_available]);
        $msg = $menu->is_available ? 'Menu dipulihkan menjadi Tersedia' : 'Menu telah disembunyikan (Habis)';
        return response()->json(['message' => $msg]);
    }
}
