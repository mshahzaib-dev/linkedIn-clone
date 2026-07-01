<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'headline',
        'about',
        'phone',
        'country',
        'city',
        'address',
        'website',
        'date_of_birth',
        'gender',
        'profile_image',
        'cover_image',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
