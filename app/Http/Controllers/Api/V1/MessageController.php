<?php

namespace App\Http\Controllers\Api\V1;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use App\Models\Message;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class MessageController extends Controller
{

    
    // Récupérer la conversation avec un utilisateur
    public function conversation(User $user)
    {
        $authUserId = Auth::id();

        $messages = Message::where(function ($q) use ($authUserId, $user) {
            $q->where('sender_id', $authUserId)
                ->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($authUserId, $user) {
            $q->where('sender_id', $user->id)
                ->where('receiver_id', $authUserId);
        })
            ->with('sender', 'receiver')
            ->orderBy('created_at')
            ->get();

        return response()->json($messages);
    }

    // Envoyer un message


    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string',
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'content' => $request->input('content'),
        ]);

        $receiver = User::find($request->receiver_id);

        if ($receiver && $receiver->fcm_token) {
            $factory = (new Factory)
                ->withServiceAccount(config('services.firebase.credentials'));
            $messaging = $factory->createMessaging();

            $notification = CloudMessage::withTarget('token', $receiver->fcm_token)
                ->withNotification(Notification::create('Nouveau message', $message->content));

            try {
                $messaging->send($notification);
            } catch (\Exception $e) {
               throw new \Exception ('Erreur en envoyant la notification FCM : ' . $e->getMessage());
            }
        }

        return response()->json($message, 201);
    }
}
