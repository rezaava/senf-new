<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlotRequest extends Model
{
    public const STATUS_WAITING = 0;
    public const STATUS_APPROVED = 1;
    public const STATUS_REJECTED = 2;

    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function operator() { return $this->belongsTo(User::class, 'operator_id'); }
    public function organ() { return $this->belongsTo(Organ::class); }
    public function organService() { return $this->belongsTo(OrganService::class); }
}