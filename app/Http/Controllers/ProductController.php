<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * DISPLAY ALL PRODUCTS
     */
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * SHOW CREATE FORM
     */
    public function create()
    {
        $categories = Category::all();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * STORE PRODUCT
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'slug' => 'required|unique:products',
            'price' => 'required',
            'stock' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {

            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('images/products'),
                $imageName
            );
        }

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => $request->status ?? 'available',
            'main_image' => $imageName,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * SHOW EDIT FORM
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $categories = Category::all();

        return view(
            'admin.products.edit',
            compact('product', 'categories')
        );
    }

    /**
     * UPDATE PRODUCT
     */
    public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'category_id' => 'required',
        'name' => 'required',
        'slug' => 'required',
        'price' => 'required',
        'stock' => 'required',
        'status' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // update data biasa
    $product->category_id = $request->category_id;
    $product->name = $request->name;
    $product->slug = $request->slug;
    $product->price = $request->price;
    $product->stock = $request->stock;
    $product->status = $request->status;
    $product->description = $request->description;

    // upload gambar baru
    if ($request->hasFile('image')) {

        // hapus gambar lama
        if ($product->main_image && file_exists(public_path('images/products/' . $product->main_image))) {
            unlink(public_path('images/products/' . $product->main_image));
        }

        // simpan gambar baru
        $image = $request->file('image');

        $imageName = time() . '.' . $image->getClientOriginalExtension();

        $image->move(public_path('images/products'), $imageName);

        // simpan ke database
        $product->main_image = $imageName;
    }

    $product->save();

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Product updated successfully');
}

    /**
     * DELETE PRODUCT
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}