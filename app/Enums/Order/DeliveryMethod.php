<?php

namespace App\Enums\Order;

enum DeliveryMethod: string
{
    case NOVA_POST = 'nova_post';
    case PICKUP = 'pickup';
}
