<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Brand extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Brand $brand): void {
            if (filled($brand->slug)) {
                return;
            }

            $base = Str::slug($brand->name) ?: 'brand';
            $slug = substr($base, 0, 30);
            $suffix = 2;

            while (static::withTrashed()->where('slug', $slug)->exists()) {
                $ending = '-'.$suffix++;
                $slug = substr($base, 0, 30 - strlen($ending)).$ending;
            }

            $brand->slug = $slug;
        });
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
