<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{

        self::COMPLETED => [],
        self::CANCELLED => [],
    ];


    ];

    protected function casts(): array
    {
        return [

