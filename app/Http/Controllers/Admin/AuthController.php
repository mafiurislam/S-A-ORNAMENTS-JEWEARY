<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AutoSetup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        AutoSetup::ensureDatabaseReady();

        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'max:190'],
            'password' => ['required', 'string'],
        ]);

        if (!AutoSetup::ensureDatabaseReady()) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Database connection is not ready yet. Check your Hostinger .env MySQL settings.']);
        }

        try {
            $identifier = trim($validated['login']);
            $user = User::where('is_admin', true)
                ->where(function ($q) use ($identifier) {
                    $q->whereRaw('LOWER(username) = ?', [strtolower($identifier)])
                        ->orWhereRaw('LOWER(email) = ?', [strtolower($identifier)]);
                })
                ->first();

            if (!$user || !Hash::check($validated['password'], $user->password)) {
                return back()
                    ->withInput($request->only('login'))
                    ->withErrors(['login' => 'Invalid Admin ID / Email or password.']);
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        } catch (\Throwable $e) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Login error: ' . $e->getMessage()]);
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'You have been signed out securely.');
    }
}
