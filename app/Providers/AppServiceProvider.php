<?php

namespace App\Providers;

use App\Models\User;
use App\Models\ShopSetting;
use App\Repositories\CartRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\DatabaseProductRepository;
use App\Repositories\FavoriteProductsRepository;
use App\Repositories\ProductRepository;
use Carbon\CarbonInterval;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/** Đăng ký các thiết lập và liên kết dịch vụ dùng chung trong ứng dụng. */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->isProduction() || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        RateLimiter::for('global', function (Request $request) {
            return Limit::perMinute(1000);
        });

        Gate::before(function (?User $user, string $ability) {
            return $user?->hasRole('super admin') ? true : null;
        });

        JsonResource::withoutWrapping();
        ResourceCollection::withoutWrapping();

        View::composer('TrangChu.layouts.BoCuc', function ($view) {
            $request = request();

            $view->with([
                'danhMucMenu' => app(CategoryRepository::class)->catalogRootCats(),
                'soLuongGioHang' => app(CartRepository::class)->getCount($request),
                'soYeuThich' => app(FavoriteProductsRepository::class)->getCount($request),
                'shopSettings' => ShopSetting::current(),
            ]);
        });

        $this->classesBinding();

        if (app()->isProduction()) {
            $this->logLongRequests();
        }
    }

    public function logLongRequests(): void
    {
        DB::listen(function ($query) {
            if ($query->time > 100) {
                logger()
                    ->channel('telegram')
                    ->debug("🛠 Need fix SQL 👨🏾‍🔧🔧 \n Query longer than 1ms: {$query->sql}", [
                        'bindings' => $query->bindings,
                        'time_ms' => $query->time,
                    ]);
            }
        });

        app(Kernel::class)->whenRequestLifecycleIsLongerThan(
            CarbonInterval::seconds(4),
            function () {
                logger()->channel('telegram')
                    ->debug('⚙️ Need fix Request 👨🏾‍🔧🔧 \n Long term query: ' . request()->url());
            }
        );
    }

    private function classesBinding(): void
    {
        /** Repo */
        $this->app->bind(ProductRepository::class, DatabaseProductRepository::class);
    }
}