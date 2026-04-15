<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Table;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'menus' => Menu::count(),
            'orders' => Order::count(),
            'revenue' => Payment::where('status', 'approved')->sum('amount'),
            'tables' => Table::count(),
            'categories' => Category::count(),
        ];

        $recentUsers = User::orderByDesc('created_at')->take(5)->get();
        $recentOrders = Order::with('user')->orderByDesc('created_at')->take(5)->get();

        return view('superadmin.dashboard', compact('stats', 'recentUsers', 'recentOrders'));
    }

    // ---- USER MANAGEMENT ----
    public function users(Request $request)
    {
        $users = User::when($request->search, function ($q, $s) {
                $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%");
            })
            ->when($request->role, fn($q, $r) => $q->where('role', $r))
            ->orderByDesc('created_at')
            ->simplePaginate(15);

        return view('superadmin.users', compact('users'));
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:8',
            'role' => 'required|in:superadmin,admin,karyawan,pelanggan',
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
            'role' => 'required|in:superadmin,admin,karyawan,pelanggan',
            'is_active' => 'boolean',
        ]);

        $user->update($request->only('name', 'email', 'phone', 'role', 'is_active'));

        if ($request->password) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return response()->json(['message' => 'Pengguna berhasil diperbarui']);
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Tidak dapat menghapus akun sendiri'], 422);
        }
        $user->delete();
        return response()->json(['message' => 'Pengguna berhasil dihapus']);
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
        return view('superadmin.menus', compact('menus', 'categories'));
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

    public function toggleMenuAvailability(Menu $menu)
    {
        $menu->update(['is_available' => !$menu->is_available]);
        $status = $menu->is_available ? 'Tersedia' : 'Habis';
        return response()->json(['message' => 'Status menu diubah menjadi ' . $status, 'is_available' => $menu->is_available]);
    }

    // ---- CATEGORY MANAGEMENT ----
    public function categories()
    {
        $categories = Category::withCount('menus')->orderBy('sort_order')->get();
        return view('superadmin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:makanan,minuman',
            'icon' => 'nullable|string',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'type' => $request->type,
            'icon' => $request->icon,
            'sort_order' => Category::max('sort_order') + 1,
        ]);

        return response()->json(['message' => 'Kategori berhasil ditambahkan']);
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:makanan,minuman',
        ]);

        $category->update($request->only('name', 'type', 'icon'));
        return response()->json(['message' => 'Kategori berhasil diperbarui']);
    }

    public function deleteCategory(Category $category)
    {
        if ($category->menus()->count() > 0) {
            return response()->json(['message' => 'Kategori memiliki menu, tidak dapat dihapus'], 422);
        }
        $category->delete();
        return response()->json(['message' => 'Kategori berhasil dihapus']);
    }

    // ---- TABLE MANAGEMENT ----
    public function tables()
    {
        $tables = Table::orderBy('number')->get();
        return view('superadmin.tables', compact('tables'));
    }

    public function storeTable(Request $request)
    {
        $request->validate([
            'number' => 'required|unique:tables',
            'capacity' => 'required|integer|min:1',
        ]);

        $table = Table::create([
            'number' => $request->number,
            'capacity' => $request->capacity,
            'qr_code' => 'qr_table_' . $request->number . '_' . Str::random(8),
        ]);

        return response()->json(['message' => 'Meja berhasil ditambahkan']);
    }

    public function updateTable(Request $request, Table $table)
    {
        $request->validate([
            'number' => 'required|unique:tables,number,' . $table->id,
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,reserved',
        ]);

        $table->update($request->only('number', 'capacity', 'status'));
        return response()->json(['message' => 'Meja berhasil diperbarui']);
    }

    public function deleteTable(Table $table)
    {
        $table->delete();
        return response()->json(['message' => 'Meja berhasil dihapus']);
    }

    // ---- SETTINGS ----
    public function settings()
    {
        $settings = Setting::all()->keyBy('key');
        return view('superadmin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        foreach ($request->settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        return response()->json(['message' => 'Pengaturan berhasil disimpan']);
    }
}
