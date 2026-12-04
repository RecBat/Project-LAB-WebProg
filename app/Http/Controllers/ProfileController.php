<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function show(){
        return view('profile', ['user' => Auth::user()]);
    }

    public function update(Request $request){
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'username' => ['required', 'unique:users,username,'.$user->id],
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users,email,'.$user->id],
            'address' => ['required']
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        }
        
        $user = User::findOrFail(Auth::id());
        $user->update([
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address
        ]);
        
        Session::put('username', $user->username);
        return redirect()->route('profile')->with('success', 'Profile updated.');
    }
}
