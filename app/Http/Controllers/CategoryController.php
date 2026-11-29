<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $kategori = CategoryProduct::paginate(5);

        return view('pages.category.show', [
            'kategori' => $kategori,
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $updated_kategori = CategoryProduct::findOrFail($id);

        return view('pages.category.editCategory', [
            'updated_kategori' => $updated_kategori,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required',
            'description' => 'required',
        ], [
            'category_name.required' => 'Nama kategori wajib diisi',
            'description.required' => 'Deskripsi kategori wajib diisi',
        ]);

        CategoryProduct::where('id_category', $id)->update([
            'category_name' => $request->category_name,
            'description' => $request->description,
        ]);

        return redirect('/category')->with('message', 'Data kategori berhasil diubah');
    }

    public function destroy($id)
    {
        CategoryProduct::findOrFail($id)->delete();

        return redirect('/category')->with('message', 'Data kategori berhasil dihapus');
    }
}