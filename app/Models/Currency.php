<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'symbol',
        'exchange_rate',
        'position',
        'decimals',
        'is_default',
        'status',
    ];

    protected $casts = [
        'exchange_rate' => 'float',
        'decimals' => 'integer',
        'is_default' => 'boolean',
        'status' => 'boolean',
    ];
}
