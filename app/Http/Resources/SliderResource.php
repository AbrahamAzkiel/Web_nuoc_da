<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Slider */
/** Chuyển dữ liệu banner/slider sang cấu trúc JSON của API. */
class SliderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'text' => $this->text,
            'image' => $this->getImgUrl(),
            'url' => $this->url,
            'type' => $this->type,
            'button' => $this->button,
        ];
    }
}
