<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Laravel\Firebase\Facades\Firebase;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FirebaseAuthController extends Controller
{
    public function verifyToken(Request $request)
    {
        $idTokenString = $request->input('token');

        try {
            $auth = Firebase::auth();
            $verifiedIdToken = $auth->verifyIdToken($idTokenString);
            $uid = $verifiedIdToken->claims()->get('sub');
            $userRecord = $auth->getUser($uid);

            // Cari atau buat user di database lokal Laravel
            $user = User::firstOrCreate(
                ['email' => $userRecord->email],
                [
                    'name' => $userRecord->displayName ?? 'User Baru',
                    'password' => bcrypt(str_random(16)) // Password acak, login via Firebase
                ]
            );

            // Login user ke session Laravel
            Auth::login($user);

            return response()->json(['status' => 'success', 'redirect' => url('/dashboard')]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 401);
        }
    }
}