<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    // Bài tập 3: Hiển thị danh sách sản phẩm (dùng Eager Loading để tránh N+1 query)
    public function index(): View
    {
        // Lấy danh sách kèm category, phân trang 10 items/trang
        $products = Product::with('category')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('products.index', compact('products'));
    }

    // Bài tập 7: Hiển thị form thêm sản phẩm
    public function create(): View
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // Bài tập 7: Lưu sản phẩm mới (có validation)
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock'       => 'required|integer|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Sản phẩm đã được thêm thành công!');
    }

    // Bài tập 7: Hiển thị form sửa sản phẩm
    public function edit(Product $product): View
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // Bài tập 7: Cập nhật sản phẩm (có validation)
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock'       => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Sản phẩm đã được cập nhật thành công!');
    }

    // Bài tập 7: Xóa sản phẩm
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Sản phẩm đã được xóa thành công!');
    }
}

