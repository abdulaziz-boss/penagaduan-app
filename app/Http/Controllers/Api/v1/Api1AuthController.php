<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class Api1AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'     =>  'required|email',
            'password'  =>  'required'
        ]);

        if(!Auth::attempt($request->only('email', 'password'))){
            return response()->json([
                'message'   => false,
                'data'      => 'Invalid login details'
            ],401);
        }

        $user   = Auth::user();
        $token  = $user->createToken('auth_Token')->plainTextToken;

        return response()->json([
            'message'   => true,
            'token'     => $token,
            'data'      => $user
        ]);
    }
}
