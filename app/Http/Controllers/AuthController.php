<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string',
        ]);

        $user = User::where('username', trim($validated['username']))->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password tidak sesuai.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user->role);
    }

    /**
     * Redirect the user to Google's OAuth consent screen.
     */
    public function redirectToGoogle(Request $request)
    {
        $mode = $request->string('mode')->toString() === 'register' ? 'register' : 'login';
        $clientId = config('services.google.client_id');
        $redirectUri = config('services.google.redirect');

        if (! $clientId || ! config('services.google.client_secret') || ! $redirectUri) {
            return $this->googleErrorRedirect($mode, 'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, dan GOOGLE_REDIRECT_URI di file .env.');
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);
        $request->session()->put('google_oauth_mode', $mode);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    /**
     * Receive Google's callback, then create or sign in the penyewa account.
     */
    public function handleGoogleCallback(Request $request)
    {
        $mode = $request->session()->pull('google_oauth_mode', 'login');

        if ($request->filled('error')) {
            return $this->googleErrorRedirect($mode, 'Login Google dibatalkan.');
        }

        $expectedState = $request->session()->pull('google_oauth_state');
        if (! $expectedState || ! $request->filled('state') || ! hash_equals($expectedState, $request->string('state')->toString())) {
            return $this->googleErrorRedirect($mode, 'Sesi login Google tidak valid. Silakan coba lagi.');
        }

        if (! $request->filled('code')) {
            return $this->googleErrorRedirect($mode, 'Kode login Google tidak ditemukan.');
        }

        try {
            $tokenResponse = Http::asForm()
                ->acceptJson()
                ->timeout(15)
                ->post('https://oauth2.googleapis.com/token', [
                    'code' => $request->string('code')->toString(),
                    'client_id' => config('services.google.client_id'),
                    'client_secret' => config('services.google.client_secret'),
                    'redirect_uri' => config('services.google.redirect'),
                    'grant_type' => 'authorization_code',
                ]);

            if ($tokenResponse->failed() || ! $tokenResponse->json('access_token')) {
                throw new \RuntimeException('Token Google tidak valid.');
            }

            $profileResponse = Http::acceptJson()
                ->withToken($tokenResponse->json('access_token'))
                ->timeout(15)
                ->get('https://openidconnect.googleapis.com/v1/userinfo');

            if ($profileResponse->failed()) {
                throw new \RuntimeException('Profil Google tidak dapat dibaca.');
            }

            $profile = $profileResponse->json();
            $googleId = $profile['sub'] ?? null;
            $email = $profile['email'] ?? null;

            if (! $googleId || ! $email || ($profile['email_verified'] ?? false) !== true) {
                throw new \RuntimeException('Email Google belum terverifikasi atau tidak tersedia.');
            }

            $user = User::where('google_id', $googleId)->first();
            $userByEmail = User::where('email', $email)->first();

            if (! $user && $userByEmail?->google_id && $userByEmail->google_id !== $googleId) {
                return $this->googleErrorRedirect($mode, 'Email tersebut sudah terhubung ke akun Google lain.');
            }

            if ($mode === 'register' && ($user || $userByEmail)) {
                return redirect()->route('login')->with('error', 'Akun dengan email Google tersebut sudah terdaftar. Silakan masuk dengan Google.');
            }

            $user ??= $userByEmail;

            if (! $user) {
                $user = User::create([
                    'nama' => Str::limit($profile['name'] ?? Str::before($email, '@'), 100, ''),
                    'username' => $this->uniqueUsernameFromEmail($email),
                    'email' => $email,
                    'google_id' => $googleId,
                    'password' => Hash::make(Str::random(48)),
                    'role' => 'penyewa',
                ]);
            } else {
                $user->forceFill([
                    'email' => $user->email ?: $email,
                    'google_id' => $googleId,
                ])->save();
            }

            Auth::login($user);
            $request->session()->regenerate();

            return $this->redirectByRole($user->role);
        } catch (\Throwable $exception) {
            report($exception);

            return $this->googleErrorRedirect($mode, 'Login Google gagal. Pastikan konfigurasi OAuth dan redirect URI sudah benar.');
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil keluar. Sampai jumpa!');
    }

    /**
     * Tampilkan halaman daftar
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.register');
    }

    /**
     * Proses daftar akun baru (role: penyewa)
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:user,username',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        User::create([
            'nama' => trim($validated['nama']),
            'username' => trim($validated['username']),
            'password' => Hash::make($validated['password']),
            'role' => 'penyewa',
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat. Silakan masuk!');
    }

    private function uniqueUsernameFromEmail(string $email): string
    {
        $base = preg_replace('/[^A-Za-z0-9_.-]/', '', Str::before($email, '@')) ?: 'penyewa';
        $base = Str::limit($base, 42, '');
        $username = $base;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $suffix = (string) $counter++;
            $username = Str::limit($base, 50 - strlen($suffix), '').$suffix;
        }

        return $username;
    }

    private function googleErrorRedirect(string $mode, string $message)
    {
        return redirect()
            ->route($mode === 'register' ? 'register' : 'login')
            ->with('error', $message);
    }

    // ── helper ──────────────────────────────────────────────────────
    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'penyewa' => redirect()->route('penyewa.dashboard'),
            default => redirect()->route('login'),
        };
    }
}
