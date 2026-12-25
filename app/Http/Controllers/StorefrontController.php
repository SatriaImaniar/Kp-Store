<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function home()
    {
        $featured = Product::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

        $categories = Category::withCount([
            'products' => fn ($q) => $q->where('is_active', true)
        ])->orderBy('sort_order')->get();

        $testimonials = Testimonial::where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('featured', 'categories', 'testimonials'));
    }

    public function catalog(Request $request)
    {
        $categories = Category::orderBy('sort_order')->get();

        $query = Product::with('category')->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('short_description', 'ilike', "%{$search}%");
            });
        }

        $sort = $request->get('sort', 'featured');
        match ($sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'popular'    => $query->orderByDesc('sales_count'),
            default      => $query->orderByDesc('is_featured')->latest(),
        };

        $products = $query->paginate(9)->withQueryString();

        return view('catalog', compact('products', 'categories', 'sort'));
    }

    public function show(Product $product)
    {
        abort_if(!$product->is_active, 404);

        $product->load(['category', 'images']);

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('product', compact('product', 'related'));
    }
}