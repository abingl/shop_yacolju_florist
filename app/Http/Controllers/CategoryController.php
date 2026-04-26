<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return inertia('Backend/Category/Index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Backend/Category/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $category = $request->validate([
            'name' => 'required',
        ]);
        Category::create($category);
        return redirect()->route('Backend.Category.index')->with('success', 'Category bunga berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categorybyid = Category::findOrfail($id);
        return inertia('Backend/Category/Show', [
            'categorybyid' => $categorybyid,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categorybyid = Category::findOrFail($id);
        return inertia('Backend/Category/Edit', [
            'categorybyid' => $categorybyid,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = $request->validate([
            'name' => 'required',
        ]);
        $categorybyid = Category::findOrFail($id);
        $categorybyid->update($category);
        return redirect()->route('Backend.Category.index')->with('success', 'Category bunga berhasil di edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categorybyid = Category::findOrFail($id);
        $categorybyid->delete();
        return redirect()->route('Backend.Category.index')->with('success', 'Category bunga berhasil di hapus');
    }
}
