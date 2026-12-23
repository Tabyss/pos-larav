<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barcode' => 'nullable|unique:products,barcode',
            'name' => 'required|string|max:255',
            'purchase_price' => 'required|integer|min:0',
            'selling_price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Product::create($data);

        return back()->with('success', 'Barang berhasil ditambahkan!');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'barcode' => 'nullable|unique:products,barcode,' . $product->id,
            'name' => 'required|string|max:255',
            'purchase_price' => 'required|integer|min:0',
            'selling_price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product->update($data);

        return back()->with('success', 'Data barang diperbarui!');
    }


    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Barang dihapus!');
    }
}
