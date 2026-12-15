<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\News;
use App\Models\About;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * HOMEPAGE
     */
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->where('status', 'available');

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $query->where('name', 'like', '%' . $request->search . '%');
        }

        /*
        |--------------------------------------------------------------------------
        | CATEGORY FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('category')) {

            $query->where('category_id', $request->category);
        }

        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */

        $products = $query->latest()->get();

        /*
        |--------------------------------------------------------------------------
        | CATEGORIES
        |--------------------------------------------------------------------------
        */

        $categories = Category::latest()->get();

        /*
        |--------------------------------------------------------------------------
        | NEWS
        |--------------------------------------------------------------------------
        */

        $news = News::latest()
            ->take(3)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | ABOUT
        |--------------------------------------------------------------------------
        */

        $about = About::latest()->first();

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('customer.home', compact(
            'products',
            'categories',
            'news',
            'about'
        ));
    }

    /**
     * PRODUCT DETAIL
     */
    public function show($slug)
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | RELATED PRODUCTS
        |--------------------------------------------------------------------------
        */

        $relatedProducts = Product::with('category')
            ->where('id', '!=', $product->id)
            ->where('status', 'available')
            ->where(function ($q) use ($product) {

                $q->where('category_id', $product->category_id);

            })
            ->inRandomOrder()
            ->take(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | FALLBACK
        |--------------------------------------------------------------------------
        */

        if ($relatedProducts->isEmpty()) {

            $relatedProducts = Product::with('category')
                ->where('id', '!=', $product->id)
                ->where('status', 'available')
                ->inRandomOrder()
                ->take(4)
                ->get();
        }

        return view(
            'customer.product-detail',
            compact('product', 'relatedProducts')
        );
    }
}