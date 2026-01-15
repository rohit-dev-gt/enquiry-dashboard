<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllowedDomain extends Model
{
    protected $fillable = [
        'domain',
        'is_active',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function isAllowed($domain)
    {
        return self::active()->where('domain', $domain)->exists();
    }

    public static function allowedList()
    {
        return self::pluck('domain')->toArray();
    }
}
