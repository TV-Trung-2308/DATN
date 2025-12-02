<?php

namespace App\View\Components\Actions;

use App\Actions\Banner\ListBannerAction;
use App\Actions\Product\ListProductAction;
use App\Actions\Wishlist\GetWishlistProductAction;
use App\DTO\Filters\ProductFilterDTO;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class ListProduct extends Component
{
    public Collection $products;

    public Collection $wishlist;

    public function __construct(
        ListProductAction $listProductAction,
        GetWishlistProductAction $getWishlistProductAction,
    ) {
        $this->products = $listProductAction->handle(new ProductFilterDTO(take: 20));
        $this->wishlist = $getWishlistProductAction->handle();
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('grocery.components.trendy');
    }
}
