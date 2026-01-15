<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enquiry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'ip_address',
        'page',
        'website_url',
        'additional_fields',
    ];

    protected $casts = [
        'additional_fields' => 'array',
    ];

    public function comments()
    {
        return $this->hasMany(EnquiryComment::class);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    public function scopeFilterByWebsite($query, $website)
    {
        if ($website) {
            return $query->where('website_url', $website);
        }
        return $query;
    }
}
