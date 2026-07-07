<?php

namespace App\Http\Controllers;

// Import model dan class yang digunakan
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Menampilkan halaman keranjang belanja
    public function index()
    {
        // Memastikan pengguna sudah login
        if(Auth::check()) {

            // Mengambil data keranjang pengguna
            $cartItems = Cart::with('product')
                ->where('user_id', Auth::id())
                ->get();

            return view('cart', compact('cartItems'));

        } else {

            return redirect()->route('login')->with('error', 'Please login to view your cart');
        }
    }

    // Menampilkan form tambah data (belum digunakan)
    public function create()
    {
        //
    }

    // Menambahkan produk ke dalam keranjang
    public function store(Request $request)
    {
        // Memastikan pengguna sudah login
        if(Auth::check()) {

            $user = Auth::user();

            // Mengecek apakah produk tersedia
            $product = Product::find($request->product_id);

            if(!$product) {
                return redirect()->back()->with('error', 'Product not found');
            }

            // Mengecek apakah produk sudah ada di keranjang
            $cartItem = Cart::where('user_id', $user->id)
                ->where('product_id', $request->product_id)
                ->first();

            // Menambah jumlah produk atau membuat data baru
            if ($cartItem) {

                $cartItem->quantity += 1;
                $cartItem->save();

            } else {

                Cart::create([
                    'user_id' => $user->id,
                    'product_id' => $request->product_id,
                    'quantity' => 1,
                ]);
            }

            return redirect()->back()->with('success', 'Product added to cart successfully');

        } else {

            return redirect()->route('login')->with('error', 'Please login to add products to cart');
        }
    }

    // Menampilkan detail data (belum digunakan)
    public function show(string $id)
    {
        //
    }

    // Menampilkan form edit data (belum digunakan)
    public function edit(string $id)
    {
        //
    }

    // Memperbarui jumlah produk pada keranjang
    public function update(Request $request, string $id)
    {
        // Validasi input
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Mencari data keranjang
        $cartItem = Cart::find($id);

        if(!$cartItem) {

            return redirect()->back()->with('error', 'Cart item not found');

        } else {

            // Menyimpan perubahan jumlah produk
            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            return redirect()->back()->with('success', 'Cart item updated successfully');
        }
    }

    // Menghapus produk dari keranjang
    public function destroy(string $id)
    {
        // Mencari data keranjang
        $cartItem = Cart::find($id);

        if(!$cartItem) {

            return redirect()->back()->with('error', 'Cart item not found');

        } else {

            // Menghapus data keranjang
            $cartItem->delete();

            return redirect()->back()->with('success', 'Cart item removed successfully');
        }
    }
}