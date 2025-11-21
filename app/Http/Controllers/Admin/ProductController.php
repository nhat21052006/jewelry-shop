<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }
    public function create()
{
    $categories = Category::all();
    return view('admin.products.create', compact('categories'));
}

public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'image_url' => 'nullable|image',
        'description' => 'nullable|string',
        'status' => 'required|in:0,1',
    ]);

    if($request->hasFile('image_url')){
        $data['image_url'] = $request->file('image_url')->store('products', 'public');
    }

    Product::create($data);
    return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công.');
}

public function edit(Product $product)
{
    $categories = Category::all();
    return view('admin.products.edit', compact('product', 'categories'));
}

public function update(Request $request, Product $product)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'image_url' => 'nullable|image',
        'description' => 'nullable|string',
        'status' => 'required|in:0,1',
    ]);

    if($request->hasFile('image_url')){
        $data['image_url'] = $request->file('image_url')->store('products', 'public');
    }

    $product->update($data);
    return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công.');
}
}
