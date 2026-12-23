<?php

namespace App\Providers;

use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Label;
use App\Models\Permission;
use App\Models\Product;
use App\Models\QuickOrder;
use App\Models\Role;
use App\Models\Slider;
use App\Models\User;
use App\Policies\AttributePolicy;
use App\Policies\BrandPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\LabelPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\ProductPolicy;
use App\Policies\QuickOrderPolicy;
use App\Policies\RolePolicy;
use App\Policies\SliderPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support;
use Illuminate\Support\Facades\Gate;

/** Đăng ký chính sách phân quyền cho các model của cửa hàng. */
class AuthServiceProvider extends Support\Providers\AuthServiceProvider
{
    protected $policies = [
        Product::class => ProductPolicy::class,
        Category::class => CategoryPolicy::class,
        Brand::class => BrandPolicy::class,
        Attribute::class => AttributePolicy::class,
        Label::class => LabelPolicy::class,
        Slider::class => SliderPolicy::class,
        QuickOrder::class => QuickOrderPolicy::class,
        User::class => UserPolicy::class,
        Role::class => RolePolicy::class,
        Permission::class => PermissionPolicy::class,
    ];

    public function boot(): void
    {
        Gate::before(function ($user, $ability) {
            return $user->hasRole(['super admin', 'admin']) ? true : null;
        });
    }
}
