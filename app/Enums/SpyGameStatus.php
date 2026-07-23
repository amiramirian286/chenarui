<?php

namespace App\Enums;

enum SpyGameStatus: string
{
    case Setup = 'setup';
    case RevealingRoles = 'revealing_roles';
    case Playing = 'playing';
    case Finished = 'finished';
    case Cancelled = 'cancelled';
}