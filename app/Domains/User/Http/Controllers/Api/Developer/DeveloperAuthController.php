<?php

namespace App\Domains\User\Http\Controllers\Api\Developer;

use App\Domains\User\Models\Developer;
use App\Domains\User\Services\JWTService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Tymon\JWTAuth\Facades\JWTAuth;

class DeveloperAuthController extends Controller
{
    protected JWTService $jwtService;

    public function __construct(JWTService $jwtService)
    {
        $this->jwtService = $jwtService;
    }

    public function loginDeveloper(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if (!Auth::guard('developer')->attempt($credentials)) {
            return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
        }

        $developer = Auth::guard('developer')->user();

        $customClaims = [
            'tier' => $developer->tier,
            'permissions' => $developer->permissions,
        ];

        $token = JWTAuth::claims($customClaims)->fromUser($developer);

        return response()->json([
            'success' => true,
            'token' => $token,
            'developer' => $developer,
        ]);
    }

    public function logout()
    {
        try {
            $token = JWTAuth::getToken();

            if ($token) {
                $expiresIn = JWTAuth::factory()->getTTL() * 60;
                Redis::setex("blacklist:{$token}", $expiresIn, true);
            }

            JWTAuth::invalidate($token);
            auth()->logout();
            return response()->json(['message' => 'Successfully logged out']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to logout',
                'details' => $e->getMessage()
            ], 500);
        }
    }




    public function refresh(Request $request)
    {
        try {
            $newToken = $this->jwtService->refreshToken($request->bearerToken());
            return response()->json([
                'token' => $newToken,
                'message' => 'Token refreshed'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Token refresh failed'], 400);
        }
    }

    public function introspect(Request $request)
    {
        try {
            $payload = $this->jwtService->validateToken($request->bearerToken());
            return response()->json([
                'payload' => $payload
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid token'], 401);
        }
    }
}
