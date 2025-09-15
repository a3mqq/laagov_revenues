<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Airplane extends Model
{
    use HasFactory;

    protected $fillable = [
        'flight_company_name',
        'flight_company_code',
        'airplane_model_name',
        'airplane_model_type',
        'airplane_model_weight',
        'registration_id',
        'airplane_model_id',
        'flight_company_id',
        'airplane_manufacturer_id',
        'notes'
    ];

    public function airplane_manufacturer()
    {
        return $this->belongsTo(AirplaneManufacturer::class, 'airplane_manufacturer_id');
    }
    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }
    public function airplane_model()
    {
        return $this->belongsTo(AirplaneModel::class, 'airplane_model_id');
    }
    public function flight_company()
    {
        return $this->belongsTo(FlightCompany::class, 'flight_company_id');
    }
}
