<?php

namespace App\Policies;

use App\Models\Brand;
use App\Models\User;

/** Quyền quản trị thương hiệu trong Filament. */
class BrandPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view any brands');
    }

    public function view(User $user, Brand $brand): bool
    {
        return $user->can('view brands');
    }

    public function create(User $user): bool
    {
        return $user->can('create brands');
    }

    public function update(User $user, Brand $brand): bool
    {
        return $user->can('edit brands');
    }

    public function delete(User $user, Brand $brand): bool
    {
        return $user->can('delete brands');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete brands');
    }
}
