<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Menampilkan data bunga
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    // Menambahkan data bunga
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable'
        ]);

        Product::create([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect('/products')
            ->with('success', 'Data bunga berhasil ditambahkan!');
    }

    // Memperbarui data bunga
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable'
        ]);

        $product->update([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect('/products')
            ->with('success', 'Data bunga berhasil diperbarui!');
    }

    // Menghapus data bunga
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/products')
            ->with('success', 'Data bunga berhasil dihapus!');
    }
}