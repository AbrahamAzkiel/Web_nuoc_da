<?php

namespace App\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/** Hợp đồng truy vấn catalog để controller không phụ thuộc trực tiếp vào Elasticsearch. */
interface ProductRepository
{
    public function search(array $params, int $perPage): LengthAwarePaginator;

    public function getFilters(): Collection;

    public function getPrices(): array;
}
