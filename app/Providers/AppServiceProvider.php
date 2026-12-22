<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.site', function ($view): void {
            $view->with([
                'companyProfile' => CompanyProfile::query()->first(),
                'navCategories' => Category::query()
                    ->whereNull('parent_id')
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get(),
            ]);
        });
    }
}
