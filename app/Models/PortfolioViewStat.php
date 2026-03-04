<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioViewStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'year',
        'month',
        'views',
    ];

    protected $casts = [
        'year' => 'integer',
        'month' => 'integer',
        'views' => 'integer',
    ];
}

