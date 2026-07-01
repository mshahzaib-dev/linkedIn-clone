<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $fillable = [
        'user_id',
        'school',
        'degree',
        'field_of_study',
        'grade',
        'activities',
        'description',
        'start_date',
        'end_date',
        'currently_studying',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'currently_studying' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
