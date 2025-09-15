<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightCompany extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'code',
        'type',
        'address',
        'is_services'
    ];

    public function airplanes()
    {
        return $this->hasMany(Airplane::class, 'flight_company_id');
    }
    public function airports()
    {
        return $this->belongsToMany(Airport::class, 'airport_flight_company', 'flight_company_id', 'airport_id');
    }
}
