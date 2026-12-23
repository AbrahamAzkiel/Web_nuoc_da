<?php

namespace App\Enums;

use Illuminate\Support\Arr;

/** Các loại banner/slider có thể chọn trong khu vực quản trị. */
enum SliderType: string
{
    case MainPage = 'main';

    public function name(): string
    {
        return match ($this) {
            self::MainPage => __('Main page'),
        };
    }

    public static function allKeyName(): array
    {
        return Arr::mapWithKeys(self::cases(), fn($v) => [
            $v->value => $v->name(),
        ]);
    }
}
