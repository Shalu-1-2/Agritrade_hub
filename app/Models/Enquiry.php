<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $table = 'enquiry';

    protected $guarded = [];

    protected $casts = [
        'enquiry_date' => 'datetime',
    ];

    // Accessors for camelCase compatibility with Java models
    public function getContactNoAttribute() { return $this->attributes['contact_no'] ?? null; }
    public function setContactNoAttribute($val) { $this->attributes['contact_no'] = $val; }

    public function getEnquiryDateAttribute() {
        $val = $this->attributes['enquiry_date'] ?? null;
        return $val ? \Carbon\Carbon::parse($val) : null;
    }
    public function setEnquiryDateAttribute($val) { $this->attributes['enquiry_date'] = $val; }
}
