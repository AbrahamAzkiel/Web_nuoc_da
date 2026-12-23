<?php

namespace App\Helpers;


use Illuminate\Support\Collection;

/** Tích lũy các mục điều hướng phân cấp để trang danh mục/sản phẩm hiển thị. */
class Breadcrumbs
{
    public function __construct(private Collection $crumbs)
    {
    }

    public function add(string $title, ?string $url = 'javascript:void(0);'): static
    {
        $this->crumbs->push([
            'title' => $title,
            'url' => $url,
        ]);
        return $this;
    }

    public function crumbs(): Collection
    {
        return $this->crumbs;
    }
}
