<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Helpers\PushNotificationHelper;
use Illuminate\Support\Facades\Validator;


class LoginApiController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required', // can be email or mobile
            'password' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'result' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ]);
        }
        $loginType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';

        $credentials = [
            $loginType => $request->username,
            'password' => $request->password
        ];

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $user = auth()->user();

        // Only role 3 can login
        if ($user->role != 3) {
            return response()->json([
                'result' => false,
                'message' => 'You do not have access to this section.'
            ], 403);
        }

    

        return response()->json([
            'result' => true,
            'message' => "Login Successfully.",
            'bearer_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => JWTAuth::factory()->getTTL() * 60,
            'user'         => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
                'mobile' => $user->mobile,
                'profile_picture' => asset('/' . $user->profile_image)
            ]
        ]);
    }


    public function logout(Request $request)
    {
        try {

            return response()->json([
                'result' => true,
                'message' => 'Logged out successfully.'
            ]);

        } catch (TokenInvalidException $e) {
            return response()->json([
                'result' => false,
                'message' => 'Invalid token.'
            ], 400);
        } catch (JWTException $e) {
            return response()->json([
                'result' => false,
                'message' => 'Failed to logout, please try again.'
            ], 500);
        }
    }
}
