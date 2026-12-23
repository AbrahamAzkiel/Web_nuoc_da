<?php

namespace App\Policies;

use App\Models\Attribute;
use App\Models\User;

/** Quyền quản trị thuộc tính sản phẩm trong Filament. */
class AttributePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view any attributes');
    }

    public function view(User $user, Attribute $attribute): bool
    {
        return $user->can('view attributes');
    }

    public function create(User $user): bool
    {
        return $user->can('create attributes');
    }

    public function update(User $user, Attribute $attribute): bool
    {
        return $user->can('edit attributes');
    }

    public function delete(User $user, Attribute $attribute): bool
    {
        return $user->can('delete attributes');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete attributes');
    }
}
