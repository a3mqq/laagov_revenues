<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'code', 'user_id','city','lat','long','access_ket'];

    public function airplanes()
    {
        return $this->belongsToMany(Airplane::class)->withTimestamps();
    }

    public function flight_companies()
    {
        return $this->belongsToMany(FlightCompany::class)->withTimestamps();
    }
    public function times()
    {
        return $this->hasMany(AirportDayNightTiming::class, 'airport_id');
    }

    public function PaymentPledges() {
        return $this->hasMany(PaymentPledge::class, 'airport_id');
    }

    public function DepositReceipts() {
        return $this->hasMany(DepositReceipt::class, 'airport_id');
    }

    public function LandingBills() {
        return $this->hasMany(LandingBill::class, 'airport_id');
    }

    public function departureBills() {
        return $this->hasMany(departureBill::class, 'airport_id');
    }
    public function invoiceValue() {
        return $this->hasOne(InvoiceValue::class, 'airport_id');
    }
}
