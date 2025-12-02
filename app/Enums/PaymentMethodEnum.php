<?php

namespace App\Enums;

enum PaymentMethodEnum: int
{
    case BANK_TRANSFER = 1;

    case COD = 2;
}
