<?php

namespace App\Http\Controllers;

// Import model dan class yang digunakan
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Menampilkan halaman utama beserta daftar produk
    public function index(Request $request)
    {
        $search     = $request->input('search');
        $products   = $this->productsQuery($search)->paginate(6);
        $categories = ProductCategory::orderBy('name')->get();
        $activeCategory = null;

        return view('home', compact('products', 'categories', 'activeCategory'));
    }

    // Menampilkan produk berdasarkan kategori
    public function category(Request $request, ProductCategory $productCategory)
    {
        $search     = $request->input('search');

        // Mengambil produk sesuai kategori
        $products   = $this->productsQuery($search)
                        ->where('product_category_id', $productCategory->id)
                        ->paginate(6);

        $categories = ProductCategory::orderBy('name')->get();
        $activeCategory = $productCategory;

        return view('home', compact('products', 'categories', 'activeCategory'));
    }

    // Menampilkan detail produk
    public function productDetails(string $slug)
    {
        // Mengambil data produk berdasarkan slug
        $product = Product::where('slug', $slug)->firstOrFail();

        // Mengambil rekomendasi produk sejenis
        $product_recommendations = Product::where('product_category_id', $product->product_category_id)
                                        ->where('id', '!=', $product->id)
                                        ->inRandomOrder()
                                        ->take(4)
                                        ->get();

        // Menambahkan jumlah klik produk
        $this->clickCounter($product);

        return view('product_detail', compact('product', 'product_recommendations'));
    }

    // Menghitung jumlah klik produk
    private function clickCounter(Product $product)
    {
        $sessionKey = 'product_click_' . $product->id;

        if (!session()->has($sessionKey)) {
            session()->put($sessionKey, true);
            $product->clicks += 1;
            $product->save();
        }
    }

    // Query untuk mengambil data produk
    private function productsQuery(?string $search)
    {
        return Product::with('product_category')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('price', 'asc');
    }
}