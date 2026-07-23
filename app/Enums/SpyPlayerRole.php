<?php

namespace App\Enums;

enum SpyPlayerRole: string
{
    /**
     * بازیکن عادی که کلمه را مشاهده می‌کند.
     */
    case Citizen = 'citizen';

    /**
     * بازیکنی که کلمه را نمی‌بیند.
     */
    case Spy = 'spy';
}