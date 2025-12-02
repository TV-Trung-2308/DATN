<?php

namespace App\Actions\Category;

use App\DTO\CategoryDTO;
use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

final class ListCategoryAction
{
    public function __construct()
    {

    }

    public function handle(): Collection
    {
        return Category::query()
            ->withCount('products')
            ->get()
            ->map(fn (Category $category) => CategoryDTO::from($category));
    }
}
