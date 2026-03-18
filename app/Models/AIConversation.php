<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIConversation extends Model
{
    protected $table = 'ai_conversations';
    protected $fillable = [
        'session_id',
        'user_id',
        'message',
        'role',
        'context'
    ];

    protected $casts = [
        'context' => 'array'
    ];

    // Relazione con utente
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}