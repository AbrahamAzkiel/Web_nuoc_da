<?php

namespace App\Models;

use App\Enums\SliderType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Spatie\Translatable\HasTranslations;

/** Dữ liệu banner/slider có thể sắp xếp và hiển thị trên trang cửa hàng. */
class Slider extends Model implements Sortable
{
    use HasFactory, SortableTrait, HasTranslations;

    public array $translatable = ['title', 'text', 'button'];

    protected $fillable = [
        'title',
        'text',
        'image',
        'button',
        'order',
        'type',
        'url',
    ];

    protected $casts = [
        'type' => SliderType::class,
    ];

    public function getImgUrl(): string
    {
        if ($this->image) {
            return url('storage/' . $this->image);
        }
        return url('img/no-img-available.png');
    }
}
