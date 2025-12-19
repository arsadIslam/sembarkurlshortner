<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function index(){
        return view('auth.login');
    }

    public function login(Request $request){
        // dd($request->all());
        $request->validate([
            'email'=> 'required|email|string',
            'password'=>'required'
        ]);
        $isLogin=Auth::attempt([
            'email'=>$request->email,
            'password'=>$request->password
        ]);
        if ($isLogin) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }
        return redirect()->route('loginview')->with('error', 'Invalid credentials');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('loginview')->with('success','Logout Successful');
    }
}
