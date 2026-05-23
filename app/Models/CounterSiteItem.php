<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounterSiteItem extends Model
{
    protected $fillable = [
        'title',
        'value',
        'counter_color',
        'des',
    ];
}
