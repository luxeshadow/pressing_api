<?php

namespace App\Actions\V1\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginUserAction
{
   
    public function execute(array $data): array
    {
        $login = $data['email_or_phone'];
        $password = $data['password'];

        $user = User::where('email', $login)
            ->orWhere('phone', $login)
            ->first();

        if (!$user) {
            throw new \Exception('Utilisateur non trouvé.');
        }

        if (!Hash::check($password, $user->password)) {
            throw new \Exception('Mot de passe incorrect.');
        }

        // Vérifie que l’utilisateur a validé son OTP
        if (!$user->email_verified_at) {
            throw new \Exception('Compte non vérifié. Veuillez valider l’OTP.');
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
