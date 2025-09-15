<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['airport_id', 'flight_company_id', 'type', 'bills', 'from_date', 'to_date'];

    protected $casts = [
        'bills' => 'array'
    ];

    public function landingBills()
    {
        return $this->hasMany(LandingBill::class)->orderBy('arrival_time','asc');
    }

    public function departureBills()
    {
        return $this->hasMany(departureBill::class);
    }

    public function flightCompany()
    {
        return $this->belongsTo(FlightCompany::class);
    }

    public function airport()
    {
        return $this->belongsTo(Airport::class);
    }
}
