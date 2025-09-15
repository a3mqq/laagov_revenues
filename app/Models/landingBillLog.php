<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class landingBillLog extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'airport_id','landing_bill_id','status_id','details'];
}
