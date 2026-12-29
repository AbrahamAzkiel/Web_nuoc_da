<?php

namespace App\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/** Hợp đồng truy vấn catalog để controller không phụ thuộc vào cách lưu trữ dữ liệu. */
interface ProductRepository
{
    public function search(array $params, int $perPage): LengthAwarePaginator;

    public function getFilters(): Collection;

    public function getPrices(): array;
}
