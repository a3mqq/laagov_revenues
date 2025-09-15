<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingBill extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function flight_company()
    {
        return $this->belongsTo(FlightCompany::class, 'flight_company_id');
    }

    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }
    public function airplane()
    {
        return $this->belongsTo(Airplane::class, 'airplane_id');
    }

    public function status()
    {
        return $this->belongsTo(billStatus::class, 'status_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
