<?php

namespace App\Policies;

use App\Models\Permission;
use App\Models\User;

/** Xác định quyền xem/tạo/sửa/xóa các quyền trong khu vực quản trị. */
class PermissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view any permissions');
    }

    public function view(User $user, Permission $permission): bool
    {
        return $user->can('view permissions');
    }

    public function create(User $user): bool
    {
        return $user->can('create permissions');
    }

    public function update(User $user, Permission $permission): bool
    {
        return $user->can('edit permissions');
    }

    public function delete(User $user, Permission $permission): bool
    {
        return $user->can('delete permissions');
    }
}
