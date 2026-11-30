<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'required' => __('site.field_required'),
            'email.email' => __('site.invalid_email'),
            'password.string' => __('site.field_text'),
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => __('site.invalid_credentials')])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('conferences.index'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('conferences.index');
    }
}