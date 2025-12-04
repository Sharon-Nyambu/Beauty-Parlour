<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'appointment_id', 'total_amount', 'paid_amount', 'status',
        'mpesa_checkout_id', 'mpesa_receipt', 'payment_phone'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function customer()
    {
        return $this->appointment->customer;
    }

    public function service()
    {
        return $this->appointment->service;
    }
}
