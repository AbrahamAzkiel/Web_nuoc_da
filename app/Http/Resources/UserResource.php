<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Chuyển dữ liệu tài khoản người dùng sang cấu trúc JSON của API. */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'address' => UserAddressResource::make($this->whenLoaded('address')),
        ];
    }
}
