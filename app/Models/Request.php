<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Request extends Model
{
    use HasFactory;

    // ═══════════════════════════════════════
    // ثابت‌ها
    // ═══════════════════════════════════════
    public const OPERATOR_JOIN_TITLE = 'درخواست همکاری آرایشگر';
    public const ORGAN_JOIN_TITLE    = 'درخواست همکاری';

              // توی مدل Request
const STATUS_PENDING  = 0;
const STATUS_APPROVED = 1;
const STATUS_REJECTED = 2;

    protected $fillable = [
        'title',
        'status',
        'description',
        'reject',
        'organ_id',
        'user_id',
        'details',
    ];

    protected $casts = [
        'details' => 'array',
        'skills' => 'array',
     ];

    public function requestable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function organ()
    {
        return $this->belongsTo(Organ::class, 'organ_id');
    }

    // ═══════════════════════════════════════
    // Scope: درخواست‌های در انتظار آرایشگر
    // ═══════════════════════════════════════
    public function scopePendingOperatorJoin($query, int $organId)
    {
        return $query->where('organ_id', $organId)
            ->where('status', 0)
            ->where('title', self::OPERATOR_JOIN_TITLE);
    }
}