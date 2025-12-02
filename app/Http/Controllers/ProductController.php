<?php

namespace App\Http\Controllers;

use App\Actions\Product\ShowProductAction;
use App\Actions\Wishlist\GetWishlistProductAction;
use App\DTO\Filters\ProductFilterDTO;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private readonly ShowProductAction $showProductAction,
        private readonly GetWishlistProductAction $getWishlistProductAction
    ) {

    }

    public function show(Request $request, string $slug)
    {
        $product = $this->showProductAction->handle(new ProductFilterDTO(
            slug: $slug,
            formatCheckQuantity: true,
            formatCalculatePrice: true
        ));
        $wishlist = $this->getWishlistProductAction->handle();

        return view('grocery.product-detail', [
            'product' => $product,
            'wishlist' => $wishlist,
        ]);
    }
}
