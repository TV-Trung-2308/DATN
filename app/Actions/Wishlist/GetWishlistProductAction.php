<?php

namespace App\Actions\Wishlist;

use Illuminate\Support\Collection;

final class GetWishlistProductAction
{
    public function handle(): Collection
    {
        return collect(session('wishlist'))->values();
    }
}
