<?php

namespace App\Http\Controllers;

// Import model dan class yang digunakan
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    // Menampilkan daftar kategori produk
    public function index()
    {
        // Mengambil data kategori beserta jumlah produk dan total stok
        $productCategories = ProductCategory::withCount('products')
            ->withSum('products as total_stock', 'stock')
            ->get();

        return view('admin.product-category.index', compact('productCategories'));
    }

    // Menampilkan form tambah kategori (belum digunakan)
    public function create()
    {
        //
    }

    // Menyimpan kategori produk
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:100|unique:product_categories,name',
            // 'slug' => 'required|string|max:100|unique:product_categories,slug',
        ]);

        // Membuat slug dari nama kategori
        $slug = strtolower(str_replace(' ', '-', $request->name));

        // Menyimpan data kategori
        ProductCategory::create([
            'name' => $request->name,
            'slug' => $slug,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Product category created successfully.');
    }

    // Menampilkan detail kategori (belum digunakan)
    public function show(ProductCategory $productCategory)
    {
        //
    }

    // Menampilkan form edit kategori (belum digunakan)
    public function edit(ProductCategory $productCategory)
    {
        //
    }

    // Memperbarui data kategori
    public function update(Request $request, ProductCategory $productCategory)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:100|unique:product_categories,name,'.$productCategory->id,
            'slug' => 'required|string|max:100|unique:product_categories,slug,'.$productCategory->id,
        ]);

        // Menyimpan perubahan data kategori
        $productCategory->update([
            'name' => $request->name,
            'slug' => $request->slug,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Product category updated successfully.');
    }

    // Menghapus kategori produk
    public function destroy(ProductCategory $productCategory)
    {
        $id = $productCategory->id;
        $product_count = $productCategory->products()->count();

        // Memastikan kategori tidak memiliki produk
        if ($product_count > 0) {
            return redirect()
                ->back()
                ->withErrors([
                    'error' => 'Product category with ID ' . $id . ' cannot be deleted because it has associated products.'
                ]);
        }

        // Menghapus kategori
        $productCategory->delete();

        return redirect()
            ->back()
            ->with('success', 'Product category with ID ' . $id . ' deleted successfully.');
    }
}