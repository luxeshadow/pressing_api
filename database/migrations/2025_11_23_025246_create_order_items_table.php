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
       Schema::create('order_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained()->onDelete('cascade');
    $table->foreignId('service_id')->constrained()->onDelete('cascade');

    $table->enum('mode', ['kilo', 'items']);
    // Mode kilo
    $table->integer('kilo')->nullable();
    $table->integer('price_per_kilo')->nullable();
    // Mode items
    $table->json('items')->nullable(); // {"Chemise":2,"Robe":1}
    $table->integer('total_price'); // total de cet item
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
