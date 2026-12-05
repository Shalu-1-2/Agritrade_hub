<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $guarded = [];

    protected $casts = [
        'order_date' => 'datetime',
        'delivery_date' => 'datetime',
    ];

    // Accessors for camelCase compatibility with Java models
    public function getProductNameAttribute() { return $this->attributes['product_name'] ?? null; }
    public function setProductNameAttribute($val) { $this->attributes['product_name'] = $val; }

    public function getPricePerUnitAttribute() { return $this->attributes['price_per_unit'] ?? 0; }
    public function setPricePerUnitAttribute($val) { $this->attributes['price_per_unit'] = $val; }

    public function getOrderDateAttribute() {
        $val = $this->attributes['order_date'] ?? null;
        return $val ? \Carbon\Carbon::parse($val) : null;
    }
    public function setOrderDateAttribute($val) { $this->attributes['order_date'] = $val; }

    public function getDeliveryDateAttribute() {
        $val = $this->attributes['delivery_date'] ?? null;
        return $val ? \Carbon\Carbon::parse($val) : null;
    }
    public function setDeliveryDateAttribute($val) { $this->attributes['delivery_date'] = $val; }

    public function getOderStatusAttribute() { return $this->attributes['oder_status'] ?? null; }
    public function setOderStatusAttribute($val) { $this->attributes['oder_status'] = $val; }

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function merchant()
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id');
    }
}
