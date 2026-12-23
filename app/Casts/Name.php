<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

/** Chuyển đổi trường tên đa ngôn ngữ giữa cơ sở dữ liệu và model. */
class Name implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        return $value;
    }

    public function set($model, string $key, $value, array $attributes)
    {
        return (string)str($value)->lower()->headline();
    }
}
