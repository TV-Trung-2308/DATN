<?php

namespace App\View\Components\Actions;

use App\Actions\Product\ListProductAction;
use App\Actions\Wishlist\GetWishlistProductAction;
use App\DTO\Filters\ProductFilterDTO;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class ListProductBySaleOff extends Component
{
    public Collection $products;

    public Collection $wishlist;

    public function __construct(
        GetWishlistProductAction $getWishlistProductAction,
        ListProductAction $listProductAction
    ) {
        $this->products = $listProductAction->handle(new ProductFilterDTO(
            take: 8,
            isRandom: true,
            isSaleOff: true
        ));
        $this->wishlist = $getWishlistProductAction->handle();
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('grocery.components.top-sale');
    }
}
