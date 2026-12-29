<?php

namespace App\Http\Responses\Errors;

use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;

/** Tạo phản hồi lỗi 404 bằng trang Blade "không tìm thấy trang". */
class Render404Response implements Responsable
{
    public function toResponse($request): Response
    {
        return response()
            ->view('TrangChu.pages.errors.Loi404', [], 404)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
    }
}
