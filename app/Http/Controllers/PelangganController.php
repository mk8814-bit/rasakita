<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    public function dashboard(Request $request)
    {
        $search = $request->input('search');
        $categoryFilter = $request->input('category');

        $categories = Category::orderBy('sort_order')->get();

        $menusQuery = Menu::with('category')->where('is_available', true);

        if ($search) {
            $menusQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryFilter) {
            $menusQuery->where('category_id', $categoryFilter);
        }

        $menus = $menusQuery->orderByDesc('is_featured')->orderByDesc('avg_rating')->simplePaginate(12);

        $favoriteIds = Auth::user()->favorites()->pluck('menu_id')->toArray();

        return view('pelanggan.dashboard', compact('menus', 'categories', 'search', 'categoryFilter', 'favoriteIds'));
    }

    public function toggleFavorite(Request $request, Menu $menu)
    {
        $user = Auth::user();
        $favorite = Favorite::where('user_id', $user->id)->where('menu_id', $menu->id)->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['status' => 'removed', 'message' => 'Dihapus dari favorit']);
        }

        Favorite::create(['user_id' => $user->id, 'menu_id' => $menu->id]);
        return response()->json(['status' => 'added', 'message' => 'Ditambahkan ke favorit']);
    }

    public function favorites()
    {
        $favorites = Auth::user()->favorites()->with('menu.category')->get();
        return view('pelanggan.favorites', compact('favorites'));
    }

    public function cart()
    {
        return view('pelanggan.cart');
    }

    public function addToCart(Request $request, Menu $menu)
    {
        $cart = session()->get('cart', []);
        $id = $menu->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $menu->name,
                'price' => $menu->price,
                'image' => $menu->image,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $taxPercent = \App\Models\Setting::getValue('tax_percentage', 10);
        $tax = $subtotal * ($taxPercent / 100);
        $total = $subtotal + $tax;
        
        return response()->json([
            'message' => 'Ditambahkan ke keranjang', 
            'count' => count($cart),
            'cart' => $cart,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total
        ]);
    }

    public function updateCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, $request->input('quantity', 1));
            session()->put('cart', $cart);
        }
        return response()->json(['message' => 'Keranjang diperbarui']);
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return response()->json(['message' => 'Item dihapus', 'count' => count($cart)]);
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('pelanggan.dashboard')->with('error', 'Keranjang kosong!');
        }

        $tables = Table::where('status', 'available')->get();
        return view('pelanggan.checkout', compact('cart', 'tables'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'type' => 'required|in:dine_in,takeaway',
            'table_id' => 'nullable|exists:tables,id',
            'notes' => 'nullable|string',
            'delivery_service' => 'nullable|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('pelanggan.dashboard')->with('error', 'Keranjang kosong!');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $taxPercent = \App\Models\Setting::getValue('tax_percentage', 10);
        $tax = $subtotal * ($taxPercent / 100);
        $total = $subtotal + $tax;

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => Auth::id(),
            'table_id' => $request->type === 'dine_in' ? $request->table_id : null,
            'type' => $request->type,
            'status' => 'pending',
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'notes' => $request->notes,
            'delivery_service' => $request->delivery_service,
        ]);

        foreach ($cart as $menuId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $menuId,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        // Create payment record
        Payment::create([
            'order_id' => $order->id,
            'amount' => $total,
            'status' => 'pending',
        ]);

        session()->forget('cart');

        return redirect()->route('pelanggan.payment', $order->id);
    }

    public function payment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.menu', 'payment');

        return view('pelanggan.payment', compact('order'));
    }

    public function paymentCallback(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->payment->update([
            'status' => 'waiting_approval',
            'paid_at' => now(),
        ]);

        $order->update(['status' => 'confirmed']);

        return response()->json([
            'message' => 'Pembayaran berhasil, menunggu konfirmasi',
            'redirect_url' => route('pelanggan.payment.success', $order->id)
        ]);
    }

    public function paymentSuccess(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        return view('pelanggan.payment-success', compact('order'));
    }

    public function paymentThankyou(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        return view('pelanggan.payment-thankyou', compact('order'));
    }

    public function uploadPaymentProof(Request $request, Order $order)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payments', 'public');
            
            $order->payment->update([
                'payment_proof' => $path,
                'status' => 'waiting_approval',
                'paid_at' => now(),
            ]);

            $order->update(['status' => 'confirmed']);
        }

        return redirect()->route('pelanggan.payment.thankyou', $order->id);
    }

    public function orders()
    {
        $orders = Auth::user()->orders()->with('items.menu', 'payment')->orderByDesc('created_at')->simplePaginate(10);
        return view('pelanggan.orders', compact('orders'));
    }

    public function orderDetail(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        $order->load('items.menu', 'payment', 'table');
        return view('pelanggan.order-detail', compact('order'));
    }

    public function submitReview(Request $request, Order $order)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'menu_id' => $request->menu_id,
                'order_id' => $order->id,
            ],
            [
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );

        Menu::find($request->menu_id)->updateRating();

        return response()->json(['message' => 'Review berhasil disimpan']);
    }
}
