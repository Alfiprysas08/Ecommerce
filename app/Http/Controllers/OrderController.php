<?php

namespace App\Http\Controllers;

// Import model dan class yang digunakan
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan
    public function index()
    {
        // Menampilkan semua pesanan untuk admin atau pesanan milik pengguna
        if (Auth::user()->role == 'admin') {
            $orders = Order::latest()->paginate(10);
        } else {
            $orders = Order::where('user_id', Auth::id())->latest()->paginate(10);
        }

        return view('order.index', compact('orders'));
    }

    // Menampilkan form pembuatan pesanan (belum digunakan)
    public function create()
    {
        //
    }

    // Menyimpan data pesanan
    public function store(Request $request)
    {
        // Validasi input alamat
        $request->validate([
            'address' => 'required|string|max:255',
        ]);

        // Membuat data pesanan baru
        $order = Order::create([
            'order_number' => 'ORD-'.strtoupper(uniqid()),
            'user_id' => Auth::id(),
            'status' => 'pending',
            'shipping_address' => $request->address,
            'total_amount' => Cart::where('user_id', Auth::id())->with('product')->get()->sum(function ($cartItem) {
                return $cartItem->quantity * $cartItem->product->price;
            }),
        ]);

        // Menyimpan item pesanan dari keranjang
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();

        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->product->price,
            ]);
        }

        // Mengosongkan keranjang setelah checkout
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('order.success', $order->order_number)
            ->with('success', 'Order placed successfully.');
    }

    // Menampilkan halaman transaksi berhasil
    public function success(string $order_number)
    {
        $order = Order::where('order_number', $order_number)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('order.success', compact('order'));
    }

    // Menampilkan detail pesanan
    public function show(string $order_number)
    {
        // Mengambil data pesanan beserta item produk
        $order = Order::where('order_number', $order_number)
            ->when(Auth::user()->role !== 'admin', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['user', 'items.product'])
            ->firstOrFail();

        return view('order.show', compact('order'));
    }

    // Menampilkan form edit pesanan (belum digunakan)
    public function edit(Order $order)
    {
        //
    }

    // Memperbarui status pesanan
    public function update(Request $request, Order $order)
    {
        // Validasi status pesanan
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        // Menyimpan perubahan status
        $order->status = $request->status;
        $order->save();

        return redirect()->route('orders.index')
            ->with('success', 'Order status updated successfully.');
    }

    // Menghapus data pesanan (belum digunakan)
    public function destroy(Order $order)
    {
        //
    }
}
