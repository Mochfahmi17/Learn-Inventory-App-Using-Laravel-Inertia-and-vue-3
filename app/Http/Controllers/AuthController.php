<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function index()
    {
        return Inertia::render('auth/LoginView');
    }

    public function login(Request $request)
    {
        $validatedFields = $request->validate([
            'email' => 'required|email',
            'password' => "required|string"
        ]);

        if (Auth::attempt($validatedFields)) {
            $request->session()->regenerate();
            $request->session()->regenerateToken();
            return redirect()->route('dashboard.index');
        }

        throw ValidationException::withMessages([
            'email' => 'Email or password is incorrect.'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout succesfully!');
    }
}
