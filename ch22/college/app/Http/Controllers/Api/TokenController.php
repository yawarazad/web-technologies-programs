<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class TokenController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        if (!Auth::validate($data)) {
            return response()->json(['message' => 'The login data are wrong.'], 401);
        }
        $user = User::where('email', $data['email'])->firstOrFail();
        $token = $user->createToken('api', expiresAt: now()->addDays(7));
        return response()->json(['token' => $token->plainTextToken], 201);
    }

    public function destroy(Request $request): Response
    {
        $request->user()->tokens()->delete();
        return response()->noContent();
    }
}
