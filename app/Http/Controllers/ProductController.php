<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        // Pake with('category') biar nama kategorinya bisa dipanggil di Vue
        $products = Product::with('category')->latest()->get();
        return inertia('Backend/Product/Index', [
            'products' => $products,
        ]);
    }

    public function create()
    {
        // Kirim data category buat pilihan di <select>
        $categories = Category::all();
        return inertia('Backend/Product/Create', [
            'categories' => $categories,
        ]);
    }



    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'stock' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Simpan ke storage/app/public/products
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        // Pastikan nama route ini sesuai dengan di web.php (cek php artisan route:list)
        return redirect()->route('Backend.Product.index')->with('success', 'Produk berhasil ditambah');
    }

    public function show(string $id)
    {
        $productbyid = Product::with('category')->findOrFail($id);
        return inertia('Backend/Product/Show', [
            'productbyid' => $productbyid,
        ]);
    }

    public function edit(string $id)
    {
        $productbyid = Product::findOrFail($id);
        $categories = Category::all();
        return inertia('Backend/Product/Edit', [
            'productbyid' => $productbyid,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $productData = $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'stock' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048', // Tambah validasi image
        ]);

        $productbyid = Product::findOrFail($id);

        // Cek kalau ada file gambar baru yang diupload
        if ($request->hasFile('image')) {
            // Hapus foto lama kalau ada biar storage nggak penuh
            if ($productbyid->image) {
                Storage::disk('public')->delete($productbyid->image);
            }
            // Simpan foto baru
            $productData['image'] = $request->file('image')->store('products', 'public');
        }

        $productbyid->update($productData);

        return redirect()->route('Backend.Product.index')->with('success', 'Produk bunga berhasil di edit');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        // Hapus file foto dari storage sebelum datanya dihapus dari DB
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('Backend.Product.index')->with('success', 'Produk berhasil dihapus');
    }
}
