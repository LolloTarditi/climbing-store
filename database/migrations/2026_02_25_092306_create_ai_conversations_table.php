<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('session_id'); // Per utenti non loggati
            $table->unsignedBigInteger('user_id')->nullable(); // Per utenti loggati
            $table->text('message'); // Messaggio utente o AI
            $table->enum('role', ['user', 'assistant']); // Chi ha parlato
            $table->json('context')->nullable(); // Prodotti consigliati, preferenze, etc
            $table->timestamps();
            
            $table->index('session_id');
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('ai_conversations');
    }
};