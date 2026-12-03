<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonExpense extends Model
{
    protected $table = 'salon_expenses';

    protected $fillable = [
        'organ_id',
        'user_id',
        'title',
        'amount',
        'expense_date',
    ];

    protected $casts = [
        'amount' => 'integer',
        'expense_date' => 'date',
    ];

    public function organ()
    {
        return $this->belongsTo(Organ::class, 'organ_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}