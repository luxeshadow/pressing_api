<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'content',
        'is_read',
    ];

    // Relation vers l'expéditeur
    public function sender() {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Relation vers le destinataire
    public function receiver() {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}

