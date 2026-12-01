<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function organ()
    {
        return $this->belongsTo(Organ::class);
    }

    public function organService()
    {
        return $this->belongsTo(OrganService::class);
    }
}