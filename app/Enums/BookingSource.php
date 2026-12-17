<?php

namespace App\Enums;

enum BookingSource: string
{
    case ONLINE = 'online';
    case PHONE = 'phone';
    case WALK_IN = 'walk_in';
}