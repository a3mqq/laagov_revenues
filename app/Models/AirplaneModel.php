<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirplaneModel extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'type', 'weight', 'airplane_manufacturer_id'];

    public function airplane_manufacturer()
    {
        return $this->belongsTo(AirplaneManufacturer::class, 'airplane_manufacturer_id');
    }
    public function model_type()
    {
        return $this->belongsTo(ModelType::class, 'type');
    }
}
