<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Info; // Your model

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Find user in `info` table (since you're not using Laravel's User model)
        $user = Info::where('email', $request->email)->first();

        if ($user && $user->password === $request->password) {
            // ⚠️ In real apps, use Hash::check() with hashed passwords!
            // For now, plain text match as per your DB

            Auth::loginUsingId($user->id);

            return redirect()->intended('/admin/cv');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}