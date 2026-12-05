<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payment';

    protected $guarded = [];

    protected $casts = [
        'payment_date' => 'datetime',
    ];

    // Accessors for camelCase compatibility with Java models
    public function getPaymentDateAttribute()
    {
        $val = $this->attributes['payment_date'] ?? null;

        return $val ? Carbon::parse($val) : null;
    }

    public function setPaymentDateAttribute($val)
    {
        $this->attributes['payment_date'] = $val;
    }

    public function getPaymentModeAttribute()
    {
        return $this->attributes['payment_mode'] ?? null;
    }

    public function setPaymentModeAttribute($val)
    {
        $this->attributes['payment_mode'] = $val;
    }

    public function getTransactionIdAttribute()
    {
        return $this->attributes['transaction_id'] ?? null;
    }

    public function setTransactionIdAttribute($val)
    {
        $this->attributes['transaction_id'] = $val;
    }

    public function getPayIdAttribute()
    {
        return $this->attributes['pay_id'] ?? null;
    }

    public function setPayIdAttribute($val)
    {
        $this->attributes['pay_id'] = $val;
    }

    public function order()
    {
        return $this->belongsTo(Orders::class, 'order_id');
    }
}
