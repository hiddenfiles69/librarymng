<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 

class AuthController extends Controller
{
    public function register() {
        return view('auth.register');
    }

     public function login() {
        return view('auth.login');
    }

    public function registerUser(Request $request) {
       $incomingFields = $request->validate([
           'fullname' => 'required|string|max:255',
           'contactnum' => 'required|string|max:15',
           'email' => 'required|string|email|max:255|unique:users',
           'name' => 'required|string|max:255|unique:users',
           'password' => 'required|string|min:8',
           
       ]);
       $incomingFields['password'] = bcrypt($incomingFields['password']);
       $user = User::create($incomingFields);
        auth()->login($user);
        return redirect()->route('dashboard')->with("success", "Registration successful.");
    }

    public function loginUser(Request $request) { 
            $incomingFields = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if(Auth::attempt(['email' => $incomingFields['email'], 'password' => $incomingFields['password']])) {
                $request->session()->regenerate();
                return redirect()->route('dashboard')->with('success', 'Logged in successfully!');
            }

            // Redirect back with an error message if authentication fails
            return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
        }

}