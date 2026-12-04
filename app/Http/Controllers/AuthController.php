<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request){
        $validator = Validator::make($request->all(), [
            'login' => ['required'],
            'password' => ['required']
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->onlyInput('login');
        }

        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [$field => $request->login, 'password' => $request->password];

        if(Auth::attempt($credentials, $request->boolean('remember'))){
            $request->session()->regenerate();
            Session::put('username', Auth::user()->username);
            return redirect()->route('home');
        }

        return redirect()->back()->withErrors(['login' => 'Email/Username or password incorrect'])->onlyInput('login');
    }

    public function register(Request $request){
        $validator = Validator::make($request->all(), [
            'username' => ['required', 'unique:users,username'],
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8'],
            'address' => ['required']
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput($request->except('password'));
        }

        $user = User::create([
            'name' => $request->name,
            'role' => 'member',
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
            'address' => $request->address
        ]);

        Auth::login($user);
        Session::put('username', $user->username);
        return redirect()->route('home');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
