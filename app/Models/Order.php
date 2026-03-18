<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
        protected $fillable = [
        'customer_id',
        'total',
        'payment_method',
        'status',
        'stripe_session_id',
        'stripe_payment_intent_id',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function returnRequests()
{
    return $this->hasMany(ReturnRequest::class);
}

public function hasReturn()
{
    return $this->returnRequests()->exists();
}

public function canRequestReturn()
{
    // Può richiedere reso entro 30 giorni
    $thirtyDaysAgo = now()->subDays(30);
    return $this->created_at->gte($thirtyDaysAgo) && !$this->hasReturn();
}
}