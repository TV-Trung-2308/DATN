<?php

namespace App\Http\Controllers;

use App\Actions\Category\ListCategoryAction;
use App\Actions\Product\ListProductAction;
use App\Actions\Wishlist\GetWishlistProductAction;
use App\DTO\Filters\ProductFilterDTO;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(
        private readonly ListCategoryAction $listCategoryAction,
        private readonly ListProductAction $listProductAction,
        private readonly GetWishlistProductAction $getWishlistProductAction,
    )
    {
    }

    public function index(Request $request)
    {
        $categoryId = intval($request->category);

        $categories = $this->listCategoryAction->handle();

        $currentCategory = $categories->where('id', $categoryId)->first();

        $products = $this->listProductAction->handle(new ProductFilterDTO(
            perPage: 20,
            categoryId: $categoryId,
            search: $request->search,
            isSaleOff: $request->has('sale_off')
        ));

        $wishlist = $this->getWishlistProductAction->handle();

        return view('grocery.category', [
            'categories' => $categories,
            'products' => $products,
            'wishlist' => $wishlist,
            'currentCategory' => $currentCategory
        ]);
    }
}
