<?php

namespace App\Http\Controllers;

use App\Models\BaseProduct;
use App\Support\ProductSvg;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $categories = ['all' => 'All Drops'] + ProductSvg::categories();

        $activeCategory = $request->query('category', 'all');
        if (! array_key_exists($activeCategory, $categories)) {
            $activeCategory = 'all';
        }

        $products = BaseProduct::query()
            ->where('is_active', true)
            ->when($activeCategory !== 'all', fn ($query) => $query->where('category', $activeCategory))
            ->with('availableVariants')
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        return view('shop.index', compact('products', 'categories', 'activeCategory'));
    }
}
