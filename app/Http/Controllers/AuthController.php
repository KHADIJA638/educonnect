<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;



    class AuthController extends Controller
{
    public function register(RegisterRequest $r){
        $data = $r->validated();
        $user = \App\Models\User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['password']),
        ]);
        if(!empty($data['role'])) $user->assignRole($data['role']);
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json(['user'=>new UserResource($user),'token'=>$token],201);
    }

    public function login(LoginRequest $r){
        $user = \App\Models\User::where('email',$r->email)->first();
        if(!$user || !Hash::check($r->password,$user->password)){
            return response()->json(['message'=>'Invalid credentials'],401);
        }
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json(['user'=>new UserResource($user),'token'=>$token]);
    }

    public function logout(Request $r){
        $r->user()->tokens()->delete();
        return response()->json(['message'=>'Logged out']);
    }
}


