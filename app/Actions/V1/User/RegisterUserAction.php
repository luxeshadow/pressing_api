<?php
namespace App\Actions\V1\User;

use App\Models\User;
use Illuminate\Support\Str;
use App\Enums\UserRoleEnum;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\V1\OtpMail;
use App\Services\FirebaseNotificationService;

class RegisterUserAction
{
    public function execute(array $data): User
    {
        $user = User::create([
            'uuid' => Str::uuid(),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => $data['is_prestataire'] 
                        ? UserRoleEnum::PRESTATOR->value 
                        : UserRoleEnum::SIMPLE_USER->value,
            'email_verified_at' => null,
        ]);

        // OTP
        $otp = rand(100000, 999999);
        Cache::put("otp:user:{$user->id}", $otp, now()->addMinutes(10));
        Mail::to($user->email)->send(new OtpMail($otp));

        if (!empty($data['fcm_token'])) {
            app(FirebaseNotificationService::class)
                ->sendWelcome($data['fcm_token']);
        }

        return $user;
    }
}

