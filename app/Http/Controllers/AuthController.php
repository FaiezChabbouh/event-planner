<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $r)
    {
        $data = $r->validate(['name' => 'required|max:255', 'email' => 'required|email|unique:users',
            'phone' => 'nullable|max:20', 'password' => 'required|min:8|confirmed']);
        Auth::login(User::create($data));
        $r->session()->regenerate();
        return redirect()->route('events.index');
    }
    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($cred)) {
            return back()->withErrors(['email' => 'Identifiants incorrects.'])->onlyInput('email');
        }
        $r->session()->regenerate();
        return redirect()->intended(route('events.index'));
    }
    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('events.index');
    }
}
