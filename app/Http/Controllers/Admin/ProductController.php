<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    /**
     * Display the searchable product catalog.
     */
    public function index(Request $request): Response
    {
        $term = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->search($term)
            ->when($term === '', fn (Builder $query): Builder => $query->orderBy('name'))
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'description' => $product->description,
                'category' => $product->category,
                'price' => $product->price,
                'stock' => $product->stock,
                'is_active' => $product->is_active,
                'relevance' => $product->relevance === null
                    ? null
                    : round((float) $product->relevance, 3),
            ]);

        return Inertia::render('admin/Products', [
            'products' => $products,
            'filters' => ['q' => $term],
            'stats' => [
                'total' => Product::query()->count(),
                'active' => Product::query()->where('is_active', true)->count(),
                'lowStock' => Product::query()->where('stock', '<=', 5)->count(),
                'categories' => Product::query()->distinct()->count('category'),
            ],
        ]);
    }
}
