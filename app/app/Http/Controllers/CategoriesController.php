<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Categories::withCount('products')->paginate(10); // Mengambil kategori beserta jumlah produk yang terkait, dengan pagination
        return view('admin.categories', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $validated = $request->validate([
        'name' => 'required|string|max:100|unique:categories,name',
    ]);

    Categories::create($validated);

    return redirect()->route('categories')
        ->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categories $categories)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = Categories::findOrFail($id);

    return view('admin.categories_edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       // Validasi data
    $validated = $request->validate([
        'name' => 'required|string|max:100|unique:categories,name,' . $id,
    ]);

    // Cari kategori berdasarkan ID
    $category = Categories::findOrFail($id);

    // Perbarui kategori
    $category->update($validated);

    // Kembali ke halaman kategori
    return redirect()->route('categories')
        ->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $category = Categories::findOrFail($id);

    $category->delete();

    return redirect()->route('categories')
        ->with('error', 'Kategori berhasil dihapus!');
    }
}
