<?php

namespace App\Policies;

use App\Models\QuickOrder;
use App\Models\User;

/** Quyền xem và cập nhật trạng thái yêu cầu đặt hàng nhanh. */
class QuickOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view any quick orders');
    }

    public function view(User $user, QuickOrder $quickOrder): bool
    {
        return $user->can('view quick orders');
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, QuickOrder $quickOrder): bool
    {
        return $user->can('edit quick orders');
    }

    public function delete(User $user, QuickOrder $quickOrder): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
