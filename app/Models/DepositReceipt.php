<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepositReceipt extends Model
{
    use HasFactory;
    protected $fillable = [
        'flight_company_id',
        'user_id',
        'airport_id',
        'deposit_number',
        'payment_date',
        'amount',
        'amount_usd',
        'status_id',
        'note'
    ];
    public function flight_company()
    {
        return $this->belongsTo(FlightCompany::class, 'flight_company_id');
    }

    public function status()
    {
        return $this->belongsTo(BillStatus::class, 'status_id');
    }
}
