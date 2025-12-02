<?php

namespace App\Actions\Cart;

use Illuminate\Support\Collection;

final class GetCartProductAction
{
    public function handle(): Collection
    {
        return collect(session('cart'));
    }
}
