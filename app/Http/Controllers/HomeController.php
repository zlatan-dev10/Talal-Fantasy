<?php

namespace App\Http\Controllers;

use App\Models\BaseProduct;
use App\Models\Design;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = BaseProduct::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with(['availableVariants'])
            ->latest()
            ->take(4)
            ->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = BaseProduct::query()
                ->where('is_active', true)
                ->with(['availableVariants'])
                ->take(4)
                ->get();
        }

        $sampleDesigns = Design::query()
            ->where('is_public', true)
            ->where('approved', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('featuredProducts', 'sampleDesigns'));
    }
}
