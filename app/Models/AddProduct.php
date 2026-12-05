<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddProduct extends Model
{
    use HasFactory;

    protected $table = 'add_product';

    protected $guarded = [];

    // Accessors for camelCase compatibility with Java models
    public function getProductNameAttribute() { return $this->attributes['product_name'] ?? null; }
    public function setProductNameAttribute($val) { $this->attributes['product_name'] = $val; }

    public function getPricePerUnitAttribute() { return $this->attributes['price_per_unit'] ?? 0; }
    public function setPricePerUnitAttribute($val) { $this->attributes['price_per_unit'] = $val; }

    public function getOfferPriceAttribute() { return $this->attributes['offer_price'] ?? 0; }
    public function setOfferPriceAttribute($val) { $this->attributes['offer_price'] = $val; }

    public function getProductImageAttribute() { return $this->attributes['product_image'] ?? null; }
    public function setProductImageAttribute($val) { $this->attributes['product_image'] = $val; }

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }
}
