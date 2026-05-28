<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ProductBrowseController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $products = Product::with('category')
                ->where('status', true)
                ->when(
                    $request->filled('category'),
                    fn ($query) => $query->whereHas(
                        'category',
                        fn ($category) => $category->where('slug', $request->category)
                    )
                )
                ->latest()
                ->paginate(12)
                ->withQueryString();

            $categories = Category::where('status', true)
                ->orderBy('name')
                ->get();

            return view('frontend.products.index', [
                'products' => $products,
                'categories' => $categories,
                'selectedCategory' => $request->category,
            ]);
        } catch (Throwable $e) {
            return view('frontend.products.index', [
                'products' => Product::whereRaw('1 = 0')->paginate(12),
                'categories' => collect(),
                'selectedCategory' => $request->category,
            ])->with('alertMessage', 'Oops! Something went wrong: '.$e->getMessage());
        }
    }

    public function show(Product $product): View
    {
        abort_unless($product->status, 404);

        return view('frontend.products.show', [
            'product' => $product->load('category'),
            'relatedProducts' => Product::where('status', true)
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->latest()
                ->take(4)
                ->get(),
        ]);
    }
}