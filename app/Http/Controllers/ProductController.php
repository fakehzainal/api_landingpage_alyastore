<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with('category');

        if (!$request->all) {
            $query->where('is_active', true);
        }

        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->search) {
            $q = $request->search;
            $query->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('type', 'like', "%{$q}%")
                    ->orWhere('duration', 'like', "%{$q}%");
            });
        }

        $sort = $request->sort;
        if ($sort === 'price-asc') $query->orderBy('price');
        elseif ($sort === 'price-desc') $query->orderByDesc('price');
        elseif ($sort === 'name-asc') $query->orderBy('name');
        else $query->latest();

        $products = $query->paginate(10);

        return response()->json($products);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'duration' => 'required|string|max:50',
            'price' => 'required|integer|min:0',
            'icon' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $product = Product::create($data);

        return response()->json(['message' => 'Produk berhasil dibuat', 'data' => $product->load('category')], 201);
    }

    public function show(Product $product): JsonResponse
    {
        $product->load('category');

        return response()->json(['data' => $product]);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|max:50',
            'duration' => 'sometimes|string|max:50',
            'price' => 'sometimes|integer|min:0',
            'icon' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $product->update($data);

        return response()->json(['message' => 'Produk berhasil diupdate', 'data' => $product->load('category')]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus']);
    }
}
