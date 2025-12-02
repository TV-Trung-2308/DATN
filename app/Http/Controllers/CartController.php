<?php

namespace App\Http\Controllers;

use App\Actions\Cart\GetCartProductAction;
use App\Actions\Product\ListProductAction;
use App\DTO\Filters\ProductFilterDTO;
use App\DTO\ProductDTO;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CartController extends Controller
{

    public function __construct(
        private readonly GetCartProductAction $getCartProductAction,
        private readonly ListProductAction $listProductAction
    ) {
    }

    public function index()
    {
        $cart = $this->getCartProductAction->handle();

        $productCart = $cart->whenNotEmpty(function () use ($cart) {
            $products = $this->listProductAction->handle(new ProductFilterDTO(ids: $cart->keys()->toArray()));

            return $products->map(fn (ProductDTO $productDTO) => [
                'product' => $productDTO,
                ...$cart->offsetGet($productDTO->id)
            ])->sortByDesc('updated_at');
        });

        return view('grocery.cart', [
            'products' => $productCart
        ]);
    }

    public function store(Request $request)
    {
        $cart = $this->getCartProductAction->handle();

        $id = intval($request->product_id);
        $quantity = $request->quantity ? intval($request->quantity) : 1;

        $cart->when($cart->offsetExists($id), fn (Collection $cart) => $cart->put($id, [
            'quantity' => $cart->offsetGet($id)['quantity'] + $quantity,
            'updated_at' => now(),
        ]), fn (Collection $cart) => $cart->put($id, [
            'quantity' => $quantity,
            'updated_at' => now(),
        ]));

        session()->put('cart', $cart->toArray());

        return redirect()->back()
            ->with('add-cart-success', 'Thêm sản phẩm vào giỏ hàng thành công.');
    }

    public function update(Request $request)
    {
        $cart = $this->getCartProductAction->handle();

        $id = intval($request->product_id);
        $quantity = intval($request->quantity);

        $cart->when($cart->offsetExists($id), function (Collection $cart) use ($id, $quantity) {
            $cart->put($id, [
                'quantity' => $quantity,
                'updated_at' => $cart->offsetGet($id)['updated_at'],
            ]);
        });

        session()->put('cart', $cart->toArray());

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request)
    {
        $cart = $this->getCartProductAction->handle();

        session()->put('cart', $cart->reject(fn ($item, $key) => $key === intval($request->product_id)));

        return redirect()->back()->with('remove-cart-success', 'Xóa sản phẩm khỏi giỏ hàng thành công.');
    }
}
