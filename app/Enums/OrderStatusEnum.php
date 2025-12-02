<?php

namespace App\Enums;

enum OrderStatusEnum: int
{
    case WAITING = 0;

    case CONFIRMING = 1;

    case SENDING = 2;

    case SHIPPING = 3;

    case RETURNING = 4;

    case RENEW = 5;

    case SUCCESS = 6;

    case FAILED = 7;

}
