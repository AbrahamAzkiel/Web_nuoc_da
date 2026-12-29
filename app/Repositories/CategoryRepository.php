<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Support\Collection;

/** Truy vấn cây danh mục để dùng trong menu, trang chủ và trang danh mục. */
class CategoryRepository
{
    public function catalogRootCats(): Collection
    {
        // Chỉ lấy danh mục cấp gốc, kèm danh mục con để dựng menu cửa hàng.
        return Category::query()
            ->root()
            ->with('children')
            ->orderBy('order')
            ->get();
    }

    public function findBySlug(string $slug): ?Category
    {
        return Category::findBySlug($slug);
    }

    public function getChildrenOrSiblingsAndSelf(Category $category): Collection
    {
        $categorySiblings = $category->children;
        if ($categorySiblings->isEmpty()) {
            $categorySiblings = $category->siblingsAndSelf()->get();
        }
        return $categorySiblings;
    }
}
