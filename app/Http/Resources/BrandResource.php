<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Brand */
/** Chuyển dữ liệu thương hiệu sang cấu trúc JSON của API. */
class BrandResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'logo' => $this->getImgUrl(),
            'slug' => $this->slug,
            "order" => $this->order,
        ];
    }
}
