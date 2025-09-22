<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'code','service_id',
        'service_name','service_category','service_description',
        'price','scheduled_date','scheduled_time','queue_number',
        'status','payment_status','payment_method','paid_at',
        'customer_name','customer_phone','notes',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'scheduled_date' => 'date',
        'scheduled_time' => 'datetime:H:i',
    ];

    public function service() { return $this->belongsTo(Service::class); }
}
