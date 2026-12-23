<?php

namespace App\Policies;

use App\Models\Slider;
use App\Models\User;

/** Quyền quản trị banner và slider trong Filament. */
class SliderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view any sliders');
    }

    public function view(User $user, Slider $slider): bool
    {
        return $user->can('view sliders');
    }

    public function create(User $user): bool
    {
        return $user->can('create sliders');
    }

    public function update(User $user, Slider $slider): bool
    {
        return $user->can('edit sliders');
    }

    public function delete(User $user, Slider $slider): bool
    {
        return $user->can('delete sliders');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete sliders');
    }
}
