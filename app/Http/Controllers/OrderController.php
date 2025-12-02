<?php

namespace App\Http\Controllers;

use App\Actions\Cart\EmptyCartProductAction;
use App\Actions\Cart\GetCartProductAction;
use App\Actions\Customer\CreateCustomerAction;
use App\Actions\Order\AttachOrderProductAction;
use App\Actions\Order\CalculateOrderValueAction;
use App\Actions\Order\CreateOrderAction;
use App\Actions\Order\NotifyOrderAction;
use App\Actions\Product\ListProductAction;
use App\DTO\CustomerDTO;
use App\DTO\Filters\ProductFilterDTO;
use App\DTO\OrderDTO;
use App\DTO\ProductDTO;
use App\Enums\ShippingMethodEnum;
use App\Http\Requests\Order\CreateOrderRequest;
use Illuminate\Support\Facades\DB;
use Throwable;

class OrderController extends Controller
{
    public function __construct(
        private readonly GetCartProductAction $getCartProductAction,
        private readonly EmptyCartProductAction $emptyCartProductAction,
        private readonly CreateOrderAction $createOrderAction,
        private readonly NotifyOrderAction $notifyOrderAction,
        private readonly CreateCustomerAction $createCustomerAction,
        private readonly CalculateOrderValueAction $calculateOrderValueAction,
        private readonly AttachOrderProductAction $attachOrderProductAction,
        private readonly ListProductAction $listProductAction
    ) {
    }

    public function index()
    {
        $cart = $this->getCartProductAction->handle();

        $productCart  = $cart->whenNotEmpty(function () use ($cart) {
            $products = $this->listProductAction->handle(new ProductFilterDTO(ids: $cart->keys()->toArray()));

            return $products->map(fn (ProductDTO $productDTO) => [
                'product' => $productDTO,
                ...$cart->offsetGet($productDTO->id)
            ])->sortByDesc('updated_at');
        });

        return view('grocery.checkout', [
            'products' => $productCart
        ]);
    }

    public function store(CreateOrderRequest $request)
    {
        DB::beginTransaction();

        try {
            ['total_value' => $value, 'shipping_fee' => $fee] = $this->calculateOrderValueAction->handle($request->product_ids);

            $customer = $this->createCustomerAction->handle(CustomerDTO::from($request->all()));
            $order = $this->createOrderAction->handle(OrderDTO::from([
                ...$request->all(),
                'value' => $value,
                'shipping_fee' => $fee,
                'customer_id' => $customer->id,
                'shipping_method' => ShippingMethodEnum::WAITING->value
            ]));

            $this->attachOrderProductAction->handle($order, $request->product_ids);

            // $this->notifyOrderAction->handle($order->id);

            $this->emptyCartProductAction->handle();

            DB::commit();

            return redirect()->route('home')
                ->with('order-success', 'Đặt hàng thành công, chúng tôi sẽ sớm liên lạc và giao hàng cho bạn.');
        } catch (Throwable $exception) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('order-failed', $exception->getMessage());
        }
    }
}
