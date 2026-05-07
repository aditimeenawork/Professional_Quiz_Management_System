<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function login()
    {
        return view('user_login');
    }

    public function signup()
    {
        return view('user_signup');
    }

    public function login_demo(Request $request)
    {
        $request->merge(['email' => Str::lower($request->email)]);

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'The provided credentials do not match our records.'])
                ->onlyInput('email');
        }

        if (! Auth::user()->isStudent()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Use the admin login for this account.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect('/user/dashboard')->with('success', 'Welcome back. Choose a quiz to begin.');
    }

    public function signup_demo(Request $request)
    {
        $request->merge(['email' => Str::lower($request->email)]);

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => User::ROLE_STUDENT,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/user/dashboard')->with('success', 'Account created. Choose a quiz to begin.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/user/login')->with('success', 'You have been logged out.');
    }
}
