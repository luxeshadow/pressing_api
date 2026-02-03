<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade'); // utilisateur qui envoie
            $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade'); // utilisateur qui reçoit
            $table->text('content'); // contenu du message
            $table->boolean('is_read')->default(false); // pour savoir si le message a été lu
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('messages');
    }
};

