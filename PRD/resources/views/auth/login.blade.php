<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke PKLconnect - Hubungkan Karir Magang Anda</title>
    <meta name="description" content="Masuk ke PKLconnect untuk mencari tempat PKL/Magang terbaik, melacak progress kerja lapang, dan terhubung langsung dengan industri impian Anda.">
    <!-- Link Stylesheet menggunakan asset() khas Laravel -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Splash Screen PKLconnect -->
    <div id="splash-screen" class="splash-screen">
        <div class="splash-bg-decor decor-1"></div>
        <div class="splash-bg-decor decor-2"></div>
        <div class="splash-bg-decor decor-3"></div>
        
        <div class="splash-content">
            <!-- Brand Badge & Glowing Rings -->
            <div class="splash-logo-container">
                <div class="splash-ring ring-outer"></div>
                <div class="splash-ring ring-inner"></div>
                <div class="splash-logo-badge">
                    <span class="splash-logo-letter">P</span>
                </div>
            </div>

            <!-- Brand Title & Tagline -->
            <h1 class="splash-title">PKL<span class="highlight">connect</span></h1>
            <p class="splash-subtitle" id="splash-status-text">Menyiapkan Koneksi Platform...</p>

            <!-- Loading Progress Bar & Percentage -->
            <div class="splash-progress-wrapper">
                <div class="splash-progress-track">
                    <div class="splash-progress-bar" id="splash-progress-bar"></div>
                </div>
                <div class="splash-progress-info">
                    <span class="splash-percentage" id="splash-percentage">0%</span>
                </div>
            </div>

            <!-- Skip Action Button -->
            <button type="button" class="splash-skip-btn" id="splash-skip-btn">
                <span>Lewati</span>
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 14px; height: 14px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path>
                </svg>
            </button>
        </div>
    </div>

    <div class="container">
        <!-- Split Left: Illustration Panel -->
        <div class="illustration-panel">
            <div class="logo-wrapper">
                <div class="logo-icon">P</div>
                <span class="logo-text">PKLconnect</span>
            </div>

            <div class="illustration-content">
                <!-- Memuat gambar ilustrasi menggunakan asset() -->
                <img src="{{ asset('images/illustration.png') }}" alt="Career Connection" class="illustration-image">
                <div class="illustration-text">
                    <h2>Hubungkan Pendidikan & Industri</h2>
                    <p>Platform terintegrasi untuk mempermudah pencarian magang, monitoring PKL, dan sertifikasi langsung dari mitra industri terpercaya.</p>
                </div>
            </div>

            <div class="illustration-footer">
                <span>© {{ date('Y') }} PKLconnect. Hak Cipta Dilindungi.</span>
                <span>v2.1.0</span>
            </div>
        </div>

        <!-- Split Right: Login Form Panel -->
        <div class="login-panel">
            <div class="login-header">
                <h1>Selamat Datang</h1>
                <p>Silakan masuk menggunakan kredensial akun Anda.</p>
            </div>

            <!-- Tab Selectors -->
            <div class="tab-container">
                <button type="button" class="tab-btn {{ old('role', 'siswa') === 'siswa' ? 'active' : '' }}" id="tab-siswa">Siswa & Mahasiswa</button>
                <button type="button" class="tab-btn {{ old('role') === 'mitra' ? 'active' : '' ?>" id="tab-mitra">Mitra Industri</button>
            </div>

            <!-- Laravel Session Error / Form Validation Errors -->
            @if (session('error'))
                <div class="alert-error" id="error-alert">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 20px; height: 20px; flex-shrink: 0;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span id="error-message">{{ session('error') }}</span>
                </div>
            @elseif ($errors->any())
                <div class="alert-error" id="error-alert">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 20px; height: 20px; flex-shrink: 0;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span id="error-message">{{ $errors->first() }}</span>
                </div>
            @else
                <!-- Client-Side error alert placeholder -->
                <div class="alert-error" id="error-alert" style="display: none;">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 20px; height: 20px; flex-shrink: 0;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span id="error-message"></span>
                </div>
            @endif

            <!-- Form Login Laravel -->
            <form action="{{ route('login') }}" method="POST" id="login-form">
                <!-- Laravel CSRF Token -->
                @csrf

                <!-- Hidden Role Input -->
                <input type="hidden" name="role" id="role-input" value="{{ old('role', 'siswa') }}">

                <!-- Email/Username Input -->
                <div class="form-group">
                    <div class="input-icon-wrapper">
                        <!-- Icon user/mail -->
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                        </svg>
                        <input 
                            type="text" 
                            name="username" 
                            id="username" 
                            class="form-control" 
                            placeholder="{{ old('role', 'siswa') === 'siswa' ? 'Masukkan Email, NISN, atau NIM' : 'Masukkan Email Perusahaan' }}" 
                            value="{{ old('username') }}" 
                            required
                        >
                    </div>
                </div>

                <!-- Password Input -->
                <div class="form-group">
                    <div class="input-icon-wrapper">
                        <!-- Icon Lock -->
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            class="form-control" 
                            placeholder="Masukkan Password Anda" 
                            required
                        >
                        <!-- Password Toggle Button -->
                        <button type="button" class="password-toggle" id="toggle-password" aria-label="Tampilkan password">
                            <svg id="toggle-password-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Form Options -->
                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat Saya</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa Password?</a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit" id="btn-submit">
                    <span>Masuk ke Akun</span>
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path>
                    </svg>
                </button>
            </form>

            <!-- Divider -->
            <div class="divider">Atau masuk dengan</div>

            <!-- Social Sign In -->
            <div class="social-buttons">
                <button type="button" class="btn-social">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                    </svg>
                    <span>Google</span>
                </button>
                <button type="button" class="btn-social">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" fill="#0077B5"/>
                    </svg>
                    <span>LinkedIn</span>
                </button>
            </div>

            <!-- Footer Sign Up Link -->
            <div class="login-footer">
                <span>Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a></span>
                <div class="replay-splash-wrapper">
                    <button type="button" class="btn-replay-splash" id="btn-replay-splash">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"></path>
                        </svg>
                        <span>Lihat Splash Screen</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Link Script JS menggunakan asset() khas Laravel -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
