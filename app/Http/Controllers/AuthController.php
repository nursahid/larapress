<?php

namespace App\Http\Controllers;

use App\Models\ContributorApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::attempt([$loginField => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email/username atau kata sandi tidak cocok.'])->onlyInput('email');
        }

        $user = Auth::user();
        if (! $user->active) {
            Auth::logout();

            return back()->withErrors(['email' => 'Akun Anda sedang dinonaktifkan oleh administrator.']);
        }

        $user->forceFill(['last_login' => now()])->save();
        $request->session()->regenerate();

        if (in_array($user->role, ['superadmin', 'admin', 'editor', 'author'], true)) {
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang kembali, '.$user->fullname.'!');
        }

        return redirect()->intended(route('home'))->with('success', 'Berhasil masuk ke LaraPress.');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'fullname' => ['required', 'string', 'max:150'],
            'username' => ['nullable', 'string', 'max:80', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'apply_contributor' => ['nullable', 'boolean'],
            'specialization' => ['nullable', 'string', 'max:200'],
            'writing_experience' => ['nullable', 'string', 'max:2000'],
        ]);

        $baseUsername = $data['username'] ?: Str::slug($data['fullname'], '_');
        $username = $baseUsername ?: 'user_'.Str::random(6);
        $i = 2;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername.'_'.$i++;
        }

        $user = User::create([
            'fullname' => $data['fullname'],
            'username' => $username,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'subscriber',
            'active' => true,
        ]);

        if ($request->boolean('apply_contributor')) {
            ContributorApplication::create([
                'user_id' => $user->id,
                'specialization' => $data['specialization'] ?? null,
                'writing_experience' => $data['writing_experience'] ?? null,
                'status' => 'pending',
            ]);
        }

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Pendaftaran berhasil! Selamat bergabung di LaraPress.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari sesi.');
    }

    public function profile(): View
    {
        $user = Auth::user();
        $application = $user->contributorApplications()->latest()->first();

        return view('auth.profile', compact('user', 'application'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validate([
            'fullname' => ['required', 'string', 'max:150'],
            'job' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
        ]);

        $user->update($data);

        return back()->with('success', 'Profil penulis berhasil diperbarui.');
    }
}
