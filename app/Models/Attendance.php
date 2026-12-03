<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'organ_id',
        'user_id',
        'date',
        'status',
        'description',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function organ()
    {
        return $this->belongsTo(Organ::class);
    }
}