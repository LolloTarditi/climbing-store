<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'email',
        'address',
        'city',
        'zip'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Totale speso dal cliente
    public function getTotalSpentAttribute()
    {
        return $this->orders()->sum('total');
    }
}