<?php

namespace App\View\Components\Layouts;

use App\Actions\Cart\GetCartProductAction;
use App\Actions\Wishlist\GetWishlistProductAction;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class GroceryLayout extends Component
{
    public Collection $wishlist;

    public Collection $cart;

    public function __construct(
        GetCartProductAction $getCartProductAction,
        GetWishlistProductAction $getWishlistProductAction
    ) {
        $this->wishlist = $getWishlistProductAction->handle();
        $this->cart = $getCartProductAction->handle();
    }

    /**
     * Get the view / contents that represents the component.
     * @throws \Throwable
     */
    public function render(): View
    {
        throw_if(is_null(app('default-setting')), new Exception('Vui lòng setting cho cửa hàng của bạn'));

        return view('grocery.layout');
    }
}
