<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccontedAmount extends Model
{
    use HasFactory;
    protected $fillable = [
        'payment_pledge_id',
        'airport_id',
        'user_id',
        'pledge_date',
        'total',
        'exchange_rate',
        'total_usd',
        'account_date'
    ];
}
