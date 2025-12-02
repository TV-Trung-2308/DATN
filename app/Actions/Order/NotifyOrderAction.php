<?php

namespace App\Actions\Order;

use App\DTO\OrderDTO;
use App\Models\Order;
use Illuminate\Support\Str;
use Telegram\Bot\Laravel\Facades\Telegram;

final readonly class NotifyOrderAction
{
    public function __construct()
    {

    }

    public function handle(int $orderId): void
    {
        $order = Order::query()->with(['customer'])->find($orderId);

        $customer = $order->customer;

        Telegram::sendMessage([
            'chat_id' => config('telegram.channel_store'),
            'parse_mode' => 'HTML',
            'text' => Str::of('Khách hàng ')
                ->append($customer->full_name, ' vừa đặt đơn hàng mới với giá trị ', number_format($order->value), ' VNĐ')
                ->value()
        ]);

    }
}
