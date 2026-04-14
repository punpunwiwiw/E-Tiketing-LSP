<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{

    protected $fillable = [
        'user_id',
        'schedule_id',
        'total_seats',
        'total_price',
        'status',
        'payment_method' 
    ];

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
