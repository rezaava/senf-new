<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'type',
        'path',
        'organ_id',
        'operator_id',
    ];

    public function organ()
    {
        return $this->belongsTo(Organ::class);
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }
    public function usable()
    {
        return $this->morphTo();
    }
    public function scopeForSalon($query, int $organId)
{
    return $query->where('organ_id', $organId)
        ->whereNull('operator_id')
        ->where(function ($q) {
            // رسانه‌های خود سالن؛ عکس‌های خدمات (usable_type = OrganService) و آرایشگرها حذف میشن
            $q->whereNull('usable_type')->orWhere('usable_type', Organ::class);
        });
}
}
