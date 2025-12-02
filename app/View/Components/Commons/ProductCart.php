<?php

namespace App\View\Components\Commons;

use App\DTO\ProductDTO;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class ProductCart extends Component
{
    public function __construct(
        public readonly ProductDTO $product,
        public readonly Collection $wishlist
    ) {
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('grocery.components.commons.product-cart');
    }
}
