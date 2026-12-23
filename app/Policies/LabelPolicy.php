<?php

namespace App\Policies;

use App\Models\Label;
use App\Models\User;

/** Quyền quản trị nhãn sản phẩm trong Filament. */
class LabelPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view any labels');
    }

    public function view(User $user, Label $label): bool
    {
        return $user->can('view labels');
    }

    public function create(User $user): bool
    {
        return $user->can('create labels');
    }

    public function update(User $user, Label $label): bool
    {
        return $user->can('edit labels');
    }

    public function delete(User $user, Label $label): bool
    {
        return $user->can('delete labels');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete labels');
    }
}
