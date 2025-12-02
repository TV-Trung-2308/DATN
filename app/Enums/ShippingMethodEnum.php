<?php

namespace App\Enums;

enum ShippingMethodEnum: int
{

    case WAITING = 0;

    case INTERNAL = 1;

    case GRAB = 2;
}
