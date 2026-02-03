<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserRegistered implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;
    public $message;

    public function __construct(User $user)
    {
        $this->user = $user;
        $this->message = "Merci d'avoir installé Pressing App !";
        
        // Optionnel : exclure l'utilisateur qui vient de s'inscrire
        $this->dontBroadcastToCurrentUser();
    }

    // Définir le canal de diffusion
    public function broadcastOn()
    {
        // Canal spécifique à l'utilisateur
        return new Channel('user.' . $this->user->id);
        
        // OU canal global pour les notifications admin
        // return new Channel('notifications');
    }

    // Nom personnalisé de l'événement
    public function broadcastAs()
    {
        return 'user.registered';
    }

    // Données à envoyer via Pusher
    public function broadcastWith()
    {
        return [
            'title' => 'Bienvenue !',
            'message' => $this->message,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ],
            'timestamp' => now()->toIso8601String(),
            'type' => 'welcome_notification',
        ];
    }
}