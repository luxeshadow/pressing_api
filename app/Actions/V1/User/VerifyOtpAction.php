<?php

namespace App\Actions\V1\User;

use App\Models\User;
use App\Models\Pressing;
use App\Enums\UserRoleEnum;
use App\Jobs\V1\Cart\CreateCartJob;
use App\Jobs\V1\Wallet\CreateWalletJob;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class VerifyOtpAction
{
    public function execute(User $user, int $otp, array $extraData = []): array
    {
        
        $storedOtp = Cache::get("otp:user:{$user->id}");
        if (!$storedOtp || $storedOtp != $otp) {
            throw new \Exception('OTP invalide ou expiré');
        }

        // Marquer l'email comme vérifié
        $user->email_verified_at = now();
        $user->save();

        Cache::forget("otp:user:{$user->id}");

        if ($user->role === UserRoleEnum::PRESTATOR->value) {
            Pressing::create([
                
                'user_id' => $user->id,
                'name' => $extraData['pressing_name'] ?? $user->name . "'s Pressing",
                'city' => $extraData['city'] ?? '',
                'region' => $extraData['region'] ?? '',
                'latitude' => $extraData['latitude'] ?? null,
                'longitude' => $extraData['longitude'] ?? null,
                'description' => $extraData['description'] ?? '',
                'primary_phone' => $user->phone,
                'secondary_phone' => $extraData['secondary_phone'] ?? null,
                'email' => $extraData['email'] ?? $user->email,
                'image' => $extraData['image'] ?? null,
            ]);
        }

        // Créer le panier et le wallet
        CreateCartJob::dispatch($user);
        CreateWalletJob::dispatch($user);

        $token = $user->createToken('auth_token')->plainTextToken;
        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
