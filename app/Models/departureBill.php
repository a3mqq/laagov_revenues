<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class departureBill extends Model
{
    use HasFactory;
    public $table = "departure_bills";
    protected $fillable = ['date','flight_company_id','airport_id','status_id','total_amount','point','user_id','notes'];

    public function flightCompany() {
        return $this->belongsTo(FlightCompany::class, 'flight_company_id');
    }

    public function elements() {
        return $this->hasMany(departureBillElement::class, 'departure_bill_id');
    }

    public function status() {
        return $this->belongsTo(BillStatus::class, 'status_id');
    }

    public function airport() {
        return $this->belongsTo(Airport::class);
    }
}
