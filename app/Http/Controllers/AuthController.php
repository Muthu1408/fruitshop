<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        session()->put('user_id',$user->id);

        return redirect('/');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $user = User::where('email',$request->email)->first();

        if($user && Hash::check($request->password,$user->password)){

            session()->put('user_id',$user->id);

            return redirect('/');
        }

        return back()->with('error','Invalid credentials');
    }

    public function logout()
    {
        session()->forget('user_id');
        return redirect('/');
    }

}
