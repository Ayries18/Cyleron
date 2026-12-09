<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $heroBanner = Banner::active()->where('position', 'hero')->first();
        $promoBanner = Banner::active()->where('position', 'promo')->first();

        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->get();

        $bestSellers = Product::active()
            ->with(['category', 'images', 'variants'])
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        $latestProducts = Product::active()
            ->with(['category', 'images', 'variants'])
            ->latest()
            ->take(8)
            ->get();

        $testimonials = Review::query()
            ->where('is_hidden', false)
            ->where('rating', '>=', 4)
            ->with(['user', 'product'])
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact(
            'heroBanner',
            'promoBanner',
            'categories',
            'bestSellers',
            'latestProducts',
            'testimonials'
        ));
    }
}
