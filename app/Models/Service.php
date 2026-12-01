<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Organ;

class Service extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function organServices()
    {
        return $this->hasMany(OrganService::class);
    }

    public function organs()
    {
        return $this->belongsToMany(Organ::class, 'organ_services')->withPivot([
            'id',
            'price',
            'price_max',
            'off_type',
            'off',
            'off_price',
            'description',
            'image',
            'time',
            'soled',
            'comment_counts',
            'score',
        ])->withTimestamps();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'service_users')->withPivot('id')->withTimestamps();
    }
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function carts()
    {
        return $this->belongsToMany(Cart::class)
            ->withPivot('appointment_id', 'price', 'price_offer', 'user_image')->withTimestamps();
    }


    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_services')->withTimestamps();
    }

    public function contractTemplates()
    {
        return $this->belongsToMany(ContractTemplate::class, 'contract_services')->withPivot('percentage')->withTimestamps();
    }
}
