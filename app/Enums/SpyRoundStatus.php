<?php

namespace App\Enums;

enum SpyRoundStatus: string
{
    /**
     * راند در حال ساخته‌شدن و تعیین نقش‌هاست.
     */
    case Preparing = 'preparing';

    /**
     * نقش‌ها به‌صورت نوبتی نمایش داده می‌شوند.
     */
    case RevealingRoles = 'revealing_roles';

    /**
     * تمام نقش‌ها نمایش داده شده و راند در حال اجراست.
     */
    case Playing = 'playing';

    /**
     * راند تمام شده است.
     */
    case Finished = 'finished';

    /**
     * راند لغو شده است.
     */
    case Cancelled = 'cancelled';
}