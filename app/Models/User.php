<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $guarded = [];

    protected $casts = [
        'reg_date' => 'datetime',
    ];

    // Accessors for camelCase compatibility with Java models
    public function getContactNumberAttribute() { return $this->attributes['contact_number'] ?? null; }
    public function setContactNumberAttribute($val) { $this->attributes['contact_number'] = $val; }

    public function getAadharNumberAttribute() { return $this->attributes['aadhar_number'] ?? null; }
    public function setAadharNumberAttribute($val) { $this->attributes['aadhar_number'] = $val; }

    public function getPanCardAttribute() { return $this->attributes['pan_card'] ?? null; }
    public function setPanCardAttribute($val) { $this->attributes['pan_card'] = $val; }

    public function getProfilePicAttribute() { return $this->attributes['profile_pic'] ?? null; }
    public function setProfilePicAttribute($val) { $this->attributes['profile_pic'] = $val; }

    public function getRegDateAttribute() {
        $val = $this->attributes['reg_date'] ?? null;
        return $val ? \Carbon\Carbon::parse($val) : null;
    }
    public function setRegDateAttribute($val) { $this->attributes['reg_date'] = $val; }

    // Relationships
    public function products()
    {
        return $this->hasMany(AddProduct::class, 'farmer_id');
    }

    public function farmerOrders()
    {
        return $this->hasMany(Orders::class, 'farmer_id');
    }

    public function merchantOrders()
    {
        return $this->hasMany(Orders::class, 'merchant_id');
    }
}
