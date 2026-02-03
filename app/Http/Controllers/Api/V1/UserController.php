<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Actions\V1\User\RegisterUserAction;
use App\Actions\V1\User\LoginUserAction;
use App\Actions\V1\User\VerifyOtpAction;
use App\Http\Requests\Api\V1\StoreUserRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    protected RegisterUserAction $registerUser;
    protected VerifyOtpAction $verifyOtp;
    protected  LoginUserAction $loginUser;

    public function __construct(
        RegisterUserAction $registerUser,
        VerifyOtpAction $verifyOtp,
        LoginUserAction $loginUser
    ) {
        $this->registerUser = $registerUser;
        $this->verifyOtp = $verifyOtp;
        $this->loginUser = $loginUser;
    }

    public function updateFcmToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user = $request->user();
        $user->fcm_token = $request->fcm_token;
        $user->save();

        return response()->json(['message' => 'Token FCM mis à jour avec succès.']);
    }

    public function createUser(StoreUserRequest $request): JsonResponse
    {

        $data = $request->validated();

        $user = $this->registerUser->execute($data);

        return response()->json([
            'message' => 'Utilisateur créé avec succès. Un OTP a été envoyé pour vérification.',
            'user_id' => $user->id,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
        ]);
    }





    public function verifyOtp(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'otp' => 'required|digits:6',
        ]);

        $user = User::findOrFail($request->user_id);
        $otp = (int) $request->otp;

        try {

            $result = $this->verifyOtp->execute($user, $otp);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
        return response()->json([
            'message' => 'OTP validé. Votre compte est maintenant actif.',
            'user' => $result['user'],
            'token' => $result['token'],
        ]);
    }


    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email_or_phone' => 'required|string',
            'password' => 'required|string',
        ]);

        try {
            $data = [
                'email_or_phone' => $request->email_or_phone,
                'password' => $request->password,
            ];

            $result = $this->loginUser->execute($data);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }

        return response()->json([
            'message' => 'Connexion réussie.',
            'user' => $result['user'],
            'token' => $result['token'],
        ]);
    }
}
