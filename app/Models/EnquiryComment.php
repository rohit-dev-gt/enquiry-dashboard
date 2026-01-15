<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnquiryComment extends Model
{
    protected $fillable = [
        'enquiry_id',
        'user_id',
        'comment',
    ];

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
