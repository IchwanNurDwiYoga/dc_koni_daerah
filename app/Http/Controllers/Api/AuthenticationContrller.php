<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthenticationContrller extends Controller
{
    function login(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        // $user = User::where('email', $request->email)->first();

        $user = User::query()
            // ->whereNot('email', 'admin@koniriau.org')
            ->where('email', $request->email)
            ->with(
                'roles',
                'permissions')
            ->first();
            
        if(!$user || ! Hash::check($request->password, $user->password)){
        return response()->json(['success'=>false,'message'=>'Login gagal. Email atau Password salah.', 'user'=>$user, 'token'=>null]);
            // throw ValidationException::withMessages(['success'=>false,'message'=>'Login gagal. Email atau Password salah.', 'user'=>$user, 'token'=>null]); 
        }
        $token = $user->createToken('token')->plainTextToken;
        return response()->json(['success'=>true,'message'=>'Login Berhasil.', 'user'=>$user, 'token'=>$token]);
    }

    Public Function me()
    {
        $auth = Auth::user();
        $user = User::query()
            // ->whereNot('email', 'admin@koniriau.org')
            ->where('email', $auth->email)
            ->with(
                'roles',
                'permissions')
            ->first();

        return response()->json($user);
    }

    Public Function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['success'=>true, 'message'=>'berhasil logout']);
    }
}
