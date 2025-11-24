<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Handle an authentication attempt.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'personal_id' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt(['personal_id' => $credentials['personal_id'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'personal_id' => 'Personal ID nebo heslo je nesprávné.',
        ]);
    }
}
