<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'companyProfile' => CompanyProfile::query()->firstOrFail(),
            'products' => Product::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(12),
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('products.show', [
            'companyProfile' => CompanyProfile::query()->firstOrFail(),
            'product' => $product,
        ]);
    }
}
