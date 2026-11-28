<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        $demoAccounts = app()->environment('local')
            ? User::query()->orderBy('name')->get(['name', 'username', 'role'])->each(function (User $user) {
                $user->setAttribute('demo_password', $user->username === 'admin'
                    ? env('ADMIN_PASSWORD', 'admin')
                    : '12345');
            })
            : collect();

        return view('auth.login', compact('demoAccounts'));
    }

    public function store(Request $request)
    {
        $credentials = $request->validate(['login' => 'required|string', 'password' => 'required|string']);
        $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        if (Auth::attempt([$field => $credentials['login'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }
        return back()->withErrors(['login' => 'Email atau username dan password tidak cocok.'])->onlyInput('login');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
