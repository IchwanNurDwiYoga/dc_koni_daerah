<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthenticationResource;
use App\Models\User;
use App\Models\UserSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

        // $user = Auth::user();
        // if ($user) {
        //     $currentSessionId = session()->getId();
        //     $lastSessionId = DB::table('sessions')->where('user_id', $user->id)->value('id');

        //     if ($lastSessionId && $lastSessionId !== $currentSessionId) {
        //         Auth::logout();
        //         return response()->json(['data' => ['siccess' => false, 'message' => 'You have been logged out because your account was logged in from another device.']]);
        //     }

        //     DB::table('sessions')->updateOrInsert(
        //         ['user_id' => $user->id],
        //         ['ids' => $currentSessionId]
        //     );
        // }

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
                'permissions',
                'profil')
            ->first();

            if($user->email === 'admin@koniriau.org'){
                return response()->json(['data'=>[
                    "name"=>$user->name,
                    "email"=>$user->email,
                    "foto_image"=> "https://dc.koniriau.org/images/admin.png",
                ]]);
            }
        return new AuthenticationResource($user);
    }

    Public Function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        // UserSession::where('user_id', $request->user()->id)->delete();
        return response()->json(['success'=>true, 'message'=>'berhasil logout']);
    }
}
