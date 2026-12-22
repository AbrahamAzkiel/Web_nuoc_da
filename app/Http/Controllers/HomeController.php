<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Product;
use App\Repositories\FavoriteProductsRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request, FavoriteProductsRepository $favorites): View
    {
        return view('pages.home', [
            'companyProfile' => CompanyProfile::query()->firstOrFail(),
            'categories' => Category::query()
                ->whereNull('parent_id')
                ->with('children')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'featuredProducts' => Product::query()
                ->where('is_active', true)
                ->where('is_featured', true)
                ->with(['categories', 'brand', 'variants' => fn ($variants) => $variants->where('is_active', true)])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'favoriteIds' => $favorites->readIds($request),
        ]);
    }
}
