<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            $table->string('event')->nullable(); // tipo do webhook
            $table->string('name');
            $table->string('email');
            $table->text('message');

            // Resultado da IA
            $table->string('classification')->nullable();
            $table->text('summary')->nullable();
            $table->text('suggested_response')->nullable();

            $table->string('status')->default('pending'); // pending | processed | error

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
