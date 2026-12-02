<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm(Request $request): View
    {
        $redirect = $request->string('redirect')->toString();

        if ($redirect !== '' && Str::startsWith($redirect, rtrim(url('/'), '/'))) {
            $request->session()->put('url.intended', $redirect);
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            $fallback = $user->is_admin ? route('admin.dashboard') : route('home');
            $response = redirect()->intended($fallback);

            if (! $user->is_admin) {
                $response->with('status', 'Anda masuk sebagai anggota. Panel admin hanya untuk administrator sekolah.');
            }

            return $response;
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Anda telah keluar dari akun Anda.');
    }
}
