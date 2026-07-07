<?php

namespace App\Http\Controllers;

// Import model dan class yang digunakan
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        // Memastikan pengguna sudah login
        if(Auth::check()) {

            $user = Auth::user();

            // Mengambil data keranjang pengguna
            $cartItems = Cart::where('user_id', $user->id)
                            ->with('product')
                            ->get();

            return view('checkout', compact('cartItems'));

        } else {

            return redirect()->route('login')->with('error', 'Please login to proceed to checkout');
        }
    }
}