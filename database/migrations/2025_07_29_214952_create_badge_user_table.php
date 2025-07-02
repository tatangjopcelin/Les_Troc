<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBadgeUserTable extends Migration
{
    public function up()
    {
        Schema::create('badge_user', function (Blueprint $table) {
            $table->id();

            // Assure-toi que users et badges existent déjà
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('badge_id');

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('badge_id')->references('id')->on('badges')->onDelete('cascade');

            // Clé unique pour éviter les doublons
            $table->unique(['user_id', 'badge_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('badge_user');
    }
}
