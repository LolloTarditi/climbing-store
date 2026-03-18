<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. tira su la tabella del database
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table-> string('name');
            $table-> text('img');
            $table-> text('description');
            $table-> integer('qta');
            $table-> integer('price');
            $table->timestamps(); //data e ora dell'ultima modifica
        });
    }

    /**
     * Reverse the migrations. tira giu la tabella del database
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
