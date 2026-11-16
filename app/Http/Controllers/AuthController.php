<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Login and student registration. Both also accept JSON requests from the voice-guided
 * pop-up, which needs a JSON answer instead of a redirect.
 */
class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse|JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        $request->session()->regenerate();

        return $this->signedIn($request, $request->session()->pull('url.intended', route('dashboard')));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Self-registration is for students only; guru BK accounts are created by the school.
     */
    public function register(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'class_name' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Gunakan email lain atau pilih masuk.',
        ]);

        $user = User::create([...$validated, 'role' => User::ROLE_STUDENT]);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->session()->flash('status', 'Akun berhasil dibuat. Selamat datang di Matoa!');

        return $this->signedIn($request, route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function signedIn(Request $request, string $destination): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'redirect' => $destination,
                'name' => $request->user()->name,
                'role' => $request->user()->role,
            ]);
        }

        return redirect()->to($destination);
    }
}
