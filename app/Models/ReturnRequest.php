<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    protected $table = 'returns';
    
    protected $fillable = [
        'order_id',
        'user_id',
        'status',
        'reason',
        'admin_notes',
        'refund_amount'
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(ReturnItem::class, 'return_id');
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge bg-warning">In Attesa</span>',
            'approved' => '<span class="badge bg-success">Approvato</span>',
            'rejected' => '<span class="badge bg-danger">Rifiutato</span>',
            'completed' => '<span class="badge bg-info">Completato</span>',
        };
    }
}