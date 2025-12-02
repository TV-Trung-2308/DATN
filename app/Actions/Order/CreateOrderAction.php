<?php

namespace App\Actions\Order;

use App\DTO\OrderDTO;
use App\Models\Order;
use Telegram\Bot\Laravel\Facades\Telegram;

final readonly class CreateOrderAction
{
    public function __construct()
    {

    }

    public function handle(OrderDTO $dto): OrderDTO
    {
        $order = Order::query()->create($dto->all());

        return OrderDTO::from($order);
    }
}
