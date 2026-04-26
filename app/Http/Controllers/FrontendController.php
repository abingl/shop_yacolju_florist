<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Category;

class FrontendController extends Controller
{
    public function index(Request $request)
    {
        $categories = \App\Models\Category::all();

        // Filter berdasarkan kategori jika ada request
        $query = \App\Models\Product::with('category');
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        return Inertia::render('Frontend/Home', [
            'products' => $query->latest()->get(),
            'categories' => $categories,
            'currentCategory' => (int) $request->category
        ]);
    }
}
