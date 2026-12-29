<?php

namespace App\Http\Responses\Errors;

use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;

/** Tạo phản hồi lỗi máy chủ 500 bằng trang Blade thân thiện với người dùng. */
class Render500Response implements Responsable
{
    public function toResponse($request): Response
    {
        return response()
            ->view('TrangChu.pages.errors.Loi500', [], 500)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
    }
}
