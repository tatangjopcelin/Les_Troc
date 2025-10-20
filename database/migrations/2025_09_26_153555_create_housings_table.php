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
        Schema::create('housings', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id'); // l'utilisateur qui crée le logement
    $table->string('title');
    $table->text('description')->nullable();
    $table->string('address');
    $table->string('city');
    $table->string('postal_code');
    $table->integer('rooms')->default(1);
    $table->decimal('price', 8, 2)->nullable(); // optionnel si tu veux
    $table->timestamps();

    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housings');
    }
};
