<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentPledge extends Model
{
    use HasFactory;
    protected $fillable = [
        'flight_company_id',
        'airport_id',
        'user_id',
        'pilot_name',
        'journey_number',
        'journey_goal',
        'exit_point',
        'signal_call',
        'destination',
        'departure_date',
        'landing_date',
        'status_id',
        'notes'
    ];
    

    public function flight_company()
    {
        return $this->belongsTo(FlightCompany::class, 'flight_company_id');
    }
    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }

    public function status() {
        return $this->belongsTo(BillStatus::class, 'status_id');
    }
}
