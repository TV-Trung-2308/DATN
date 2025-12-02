<?php

namespace App\Actions\Cart;

final readonly class EmptyCartProductAction
{
    public function handle(): void
    {
        session()->put('cart', []);
    }
}
