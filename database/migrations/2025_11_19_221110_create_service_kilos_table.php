<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_kilos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade'); 
            $table->integer('kilo'); // ex: 1, 3, 5
            $table->integer('price'); 
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['service_id', 'kilo']); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_kilos');
    }
};

