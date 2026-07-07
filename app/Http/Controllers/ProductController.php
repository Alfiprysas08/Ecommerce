<?php

namespace App\Http\Controllers;

// Import model dan class yang digunakan
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index(Request $request)
    {
        $products = Product::with('product_category')
            ->orderBy('id', 'desc');

        // Pencarian produk
        if ($request->has('search')) {
            $products->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $products->paginate(10);

        return view('admin.product.index', compact('products'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        // Mengambil data kategori produk
        $productCategories = ProductCategory::all();

        return view('admin.product.create', compact('productCategories'));
    }

    // Menyimpan data produk
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'required',
            'product_category_id' => 'required|exists:product_categories,id',
        ]);

        $imageName = null;

        // Menyimpan gambar produk
        if ($request->image) {
            $imageData = $request->image;

            [, $imageData] = explode(';', $imageData);
            [, $imageData] = explode(',', $imageData);

            $imageData = base64_decode($imageData);

            $imageName = 'products/' . uniqid() . '.webp';

            Storage::disk('public')->put($imageName, $imageData);
        }

        // Membuat slug dan menyimpan produk
        $slug = strtolower(str_replace(' ', '-', $request->name)) . '-' . uniqid();

        Product::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imageName,
            'product_category_id' => $request->product_category_id,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    // Menampilkan detail produk
    public function show($id)
    {
        $product = Product::with('product_category')->findOrFail($id);

        return view('admin.product.show', compact('product'));
    }

    // Menampilkan form edit produk
    public function edit(Product $product)
    {
        $productCategories = ProductCategory::all();

        return view('admin.product.edit', compact('product', 'productCategories'));
    }

    // Memperbarui data produk
    public function update(Request $request, Product $product)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string',
            'product_category_id' => 'required|exists:product_categories,id',
        ]);

        $imageName = $product->image;

        // Memperbarui gambar produk
        if ($request->filled('image') && str_contains((string) $request->image, 'base64')) {

            $imageData = $request->image;

            [, $imageData] = explode(';', $imageData);
            [, $imageData] = explode(',', $imageData);

            $imageData = base64_decode($imageData);

            $imageName = 'products/' . uniqid() . '.webp';

            Storage::disk('public')->put($imageName, $imageData);

            // Menghapus gambar lama
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
        }

        // Menyimpan perubahan data produk
        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imageName,
            'product_category_id' => $request->product_category_id,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    // Menghapus data produk
    public function destroy(Product $product)
    {
        // Memastikan produk belum pernah dipesan
        if ($product->order_items()->count() > 0) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Product cannot be deleted because it has existing order items.');
        }

        // Menghapus gambar produk
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        // Menghapus data produk
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}