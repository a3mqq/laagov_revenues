<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class billStatus extends Model
{
    use HasFactory;
    public $table = "landing_bills_statuses";
    protected $fillable = ['name'];


    public function bill() {
        $this->hasMany(LandingBill::class);
    }
}
