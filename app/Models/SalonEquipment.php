<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonEquipment extends Model
{
    protected $fillable = [
        'organ_id',
        'name',
        'description',
    ];

    public function organ()
    {
        return $this->belongsTo(Organ::class);
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'salon_equipment_user',
            'salon_equipment_id',
            'user_id'
        )->withTimestamps();
    }
}