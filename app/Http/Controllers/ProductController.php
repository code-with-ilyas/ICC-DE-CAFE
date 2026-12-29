<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $availability = $request->input('availability', '');

        $categoriesQuery = Category::with(['products' => function ($q) use ($search, $availability) {
            if ($availability === 'available') {
                $q->where('is_available', 1);
            } elseif ($availability === 'unavailable') {
                $q->where('is_available', 0);
            }
            if ($search !== '') {
                $q->where('name', 'like', "%{$search}%");
            }
            $q->orderBy('name');
        }])->orderBy('name');

        if ($search !== '') {
            $categoriesQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('products', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $categories = $categoriesQuery->get();

        $matchedProducts = collect();
        if ($search !== '' || $availability !== '') {
            $pQuery = Product::with('category')->orderBy('name');
            if ($search !== '') {
                $pQuery->where('name', 'like', "%{$search}%");
            }
            if ($availability === 'available') {
                $pQuery->where('is_available', 1);
            } elseif ($availability === 'unavailable') {
                $pQuery->where('is_available', 0);
            }
            $matchedProducts = $pQuery->limit(60)->get();
        }

        return view('products.index', compact('categories', 'matchedProducts', 'search', 'availability'));
    }

    public function byCategory($categoryId)
    {
        // Show products for a specific category
        $category = Category::with('products')->findOrFail($categoryId);
        return view('products.by-category', compact('category'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,category_id',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/products');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($dir, $filename);
            $validated['image'] = 'uploads/products/' . $filename;
        }

        $validated['is_available'] = $request->has('is_available') ? 1 : 0;

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,category_id',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/products');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            if (!empty($product->image) && str_starts_with($product->image, 'uploads/products/') && file_exists(public_path($product->image))) {
                @unlink(public_path($product->image));
            }
            $filename = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($dir, $filename);
            $validated['image'] = 'uploads/products/' . $filename;
        }

        $validated['is_available'] = $request->has('is_available') ? 1 : 0;

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
