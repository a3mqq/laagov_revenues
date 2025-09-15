<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use HasFactory,SoftDeletes;
    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }
    public function to_airport()
    {
        return $this->belongsTo(Airport::class, 'to_airport_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function to_user()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
