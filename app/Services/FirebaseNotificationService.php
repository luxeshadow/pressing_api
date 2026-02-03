<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FirebaseNotificationService
{
    protected $messaging;

    public function __construct()
    {
        $this->messaging = (new Factory)
            ->withServiceAccount(storage_path('app/firebase/firebase.json'))
            ->createMessaging();
    }

    public function sendWelcome(string $token)
    {
        $message = CloudMessage::withTarget('token', $token)
            ->withNotification(
                Notification::create(
                    'PressingChat 👕',
                    'Merci d’avoir installé l’application'
                )
            );

        return $this->messaging->send($message);
    }
}
