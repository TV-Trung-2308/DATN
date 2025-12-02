<?php

namespace App\Http\Controllers;

use App\Actions\Product\ListProductAction;
use App\Actions\Wishlist\GetWishlistProductAction;
use App\DTO\Filters\ProductFilterDTO;
use Illuminate\Http\Request;

class WishlistController extends Controller
{

    public function __construct(
        private readonly GetWishlistProductAction $getWishlistProductAction,
        private readonly ListProductAction $listProductAction
    ) {
    }

    public function index()
    {
        $wishlist = $this->getWishlistProductAction->handle();

        $products = $wishlist->whenNotEmpty(fn () => $this->listProductAction->handle(new ProductFilterDTO(ids: $wishlist->toArray())));

        return view('grocery.wishlist', [
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        session()->push('wishlist', $request->product_id);

        return redirect()->back()
            ->with('add-wishlist-success', 'Thêm sản phẩm vào danh sách yêu thích thành công.');
    }

    public function destroy(Request $request)
    {
        $wishList = $this->getWishlistProductAction->handle();

        session()->put('wishlist', $wishList->reject(fn ($item) => $item === $request->product_id)->toArray());

        return redirect()->back()->with('remove-wishlist-success', 'Xóa sản phẩm khỏi danh sách yêu thích thành công.');
    }
}
