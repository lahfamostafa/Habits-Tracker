<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use GuzzleHttp\Psr7\Request as Psr7Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class userController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);


        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
            ],
            'message' => 'Compte créé avec success'
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $info = $request->only('email','password');

        if(Auth::attempt($info)){
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;
            
            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $user,
                    'token'=> $token,
                    'token_type' => 'bearer'
                ],
                'message' => 'login avec sucess'
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => [],
            'message' => 'Email ou mot de passe incorrect'
        ] ,401);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'logout success'
        ]);
    }

    public function user(){
        $user = Auth::user();
        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'profile'
        ]);
    }
}
