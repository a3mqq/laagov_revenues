<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class departureBillElement extends Model
{
    use HasFactory;
    public $table = "departure_bills_elements";
    protected $fillable = ['qty','person','total_person','security','total_security','total','departure_bill_id', 'cost_id','flight_company_id','airport_id'];

    public function cost() {
        return $this->belongsTo(DeparturebillCosts::class, 'cost_id');
    }

    public function departure_bill() {
        return $this->belongsTo(departureBill::class, 'departure_bill_id');
    }
}
