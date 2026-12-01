<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganService extends Model
{
    use HasFactory;

    public function organ()
    {
        return $this->belongsTo(Organ::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function reservations()
    {
        return $this->hasMany(ReservationService::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function gallery()
    {
        return $this->morphMany(Gallery::class, 'usable');
    }

    public function favorites()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function contracts()
    {
        return $this->belongsToMany(ContractTemplate::class, 'contract_services')->withPivot('percentage')->withTimestamps();
    }
    public function slotDuration(): int
{
    if ($this->duration_minutes && $this->duration_minutes > 0) {
        return (int) $this->duration_minutes;
    }

    if ($this->time) {
        try {
            $t = \Carbon\Carbon::createFromFormat('H:i:s', $this->time);
            return ($t->hour * 60) + $t->minute;
        } catch (\Throwable $e) {
        }
    }

    return 30;
}
}