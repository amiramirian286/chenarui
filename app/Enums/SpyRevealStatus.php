<?php

namespace App\Enums;

enum SpyRevealStatus: string
{
    /**
     * نوبت این بازیکن هنوز نرسیده یا نقش را ندیده است.
     */
    case Pending = 'pending';

    /**
     * نقش برای بازیکن نمایش داده شده است.
     */
    case Revealed = 'revealed';

    /**
     * بازیکن نقش را دیده و تأیید کرده که گوشی به نفر بعدی برسد.
     */
    case Acknowledged = 'acknowledged';
}