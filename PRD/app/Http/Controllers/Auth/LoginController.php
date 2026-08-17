<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this.middleware('guest')->except('logout');
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        // 1. Validation
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:6',
            'role' => 'required|string|in:siswa,mitra',
        ], [
            'username.required' => 'Email, NISN, atau NIM wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        // 2. Mock / Real Login logic
        // Di Laravel asli, kita biasanya menggunakan Auth::attempt()
        // Contoh:
        // $credentials = [
        //     filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username' => $request->username,
        //     'password' => $request->password,
        //     'role' => $request->role
        // ];
        // if (Auth::attempt($credentials, $request->filled('remember'))) {
        //     return redirect()->intended('/dashboard');
        // }

        $username = strtolower($request->username);
        $password = $request->password;
        $role = $request->role;

        // Simulasi Kredensial Valid
        $valid_student_usernames = ['siswa@pklconnect.com', '12345678', 'siswa'];
        $valid_mitra_usernames = ['mitra@pklconnect.com', 'mitra', 'google@pklconnect.com'];
        $valid_password = 'password123';

        if ($role === 'siswa' && in_array($username, $valid_student_usernames) && $password === $valid_password) {
            // Simulasi Login Sukses
            return redirect()->intended('/dashboard')->with('status', 'Berhasil masuk sebagai Siswa!');
        } elseif ($role === 'mitra' && in_array($username, $valid_mitra_usernames) && $password === $valid_password) {
            // Simulasi Login Sukses
            return redirect()->intended('/dashboard')->with('status', 'Berhasil masuk sebagai Mitra Industri!');
        }

        // Return error jika gagal
        throw ValidationException::withMessages([
            'username' => ['Email atau password yang Anda masukkan salah.'],
        ])->redirectTo(route('login'))->withInput($request->only('username', 'role', 'remember'));
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
