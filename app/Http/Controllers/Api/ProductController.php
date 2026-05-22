<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $comingSoonProducts = Product::where('is_coming_soon', true)
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $mainProduct = Product::where('is_main_product', true)
            ->where('is_active', true)
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'coming_soon' => $comingSoonProducts,
                'main_product' => $mainProduct
            ]
        ]);
    }
}
