<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('title');              
            $table->text('description');          
            $table->string('location')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('type', ['mini-stage', 'job-shadowing', 'job', 'Alternance', 'CDI', 'CDD', 'Intérim']); 
            $table->string('external_link')->nullable(); 
            $table->string('contact_info')->nullable();  
            $table->timestamps();
        });
        
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};
