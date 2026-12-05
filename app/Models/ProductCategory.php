<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    use HasFactory;

    protected $table = 'product_category';

    protected $guarded = [];

    public function getCategoryNameAttribute() { return $this->attributes['category_name'] ?? null; }
    public function setCategoryNameAttribute($val) { $this->attributes['category_name'] = $val; }
}
