<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganUserRequest extends Model
{
    protected $fillable = [
        'source_request_id',
        'organ_id',
        'user_id',
        'manager_id',
        'manager_status',
        'user_status',
        'status',
        'manager_responded_at',
        'user_responded_at',
    ];

    protected $casts = [
        'manager_responded_at' => 'datetime',
        'user_responded_at' => 'datetime',
    ];

    public function organ()
    {
        return $this->belongsTo(Organ::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function sourceRequest()
    {
        return $this->belongsTo(Request::class, 'source_request_id');
    }
}