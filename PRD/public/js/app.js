document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const tabSiswa = document.getElementById('tab-siswa');
    const tabMitra = document.getElementById('tab-mitra');
    const roleInput = document.getElementById('role-input');
    const usernameInput = document.getElementById('username');
    const loginForm = document.getElementById('login-form');
    const passwordInput = document.getElementById('password');
    const togglePasswordBtn = document.getElementById('toggle-password');
    const togglePasswordIcon = document.getElementById('toggle-password-icon');
    const errorAlert = document.getElementById('error-alert');
    const errorMessage = document.getElementById('error-message');

    // Tab Switch Logic
    if (tabSiswa && tabMitra && roleInput) {
        tabSiswa.addEventListener('click', () => {
            if (!tabSiswa.classList.contains('active')) {
                tabSiswa.classList.add('active');
                tabMitra.classList.remove('active');
                roleInput.value = 'siswa';
                
                // Update username placeholder / label text
                if (usernameInput) {
                    usernameInput.placeholder = 'Masukkan Email, NISN, atau NIM';
                }
            }
        });

        tabMitra.addEventListener('click', () => {
            if (!tabMitra.classList.contains('active')) {
                tabMitra.classList.add('active');
                tabSiswa.classList.remove('active');
                roleInput.value = 'mitra';
                
                // Update username placeholder / label text
                if (usernameInput) {
                    usernameInput.placeholder = 'Masukkan Email Perusahaan';
                }
            }
        });
    }

    // Toggle Password Visibility
    if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
        togglePasswordBtn.addEventListener('click', () => {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            
            // Toggle input type
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            
            // Toggle eye icon (SVG change)
            if (isPassword) {
                // Change to Eye Off Icon
                togglePasswordIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                `;
            } else {
                // Change back to Eye Icon
                togglePasswordIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        });
    }

    // Client-side simple validation
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            let hasError = false;
            let errors = [];

            if (usernameInput && usernameInput.value.trim() === '') {
                hasError = true;
                const roleText = roleInput.value === 'siswa' ? 'Email/NISN/NIM' : 'Email Perusahaan';
                errors.push(`${roleText} wajib diisi.`);
                usernameInput.focus();
            }

            if (passwordInput && passwordInput.value.length < 6) {
                hasError = true;
                errors.push('Password harus minimal 6 karakter.');
                if (usernameInput && usernameInput.value.trim() !== '') {
                    passwordInput.focus();
                }
            }

            if (hasError) {
                e.preventDefault(); // Stop form submission
                
                // Show custom validation errors
                if (errorAlert && errorMessage) {
                    errorMessage.textContent = errors.join(' ');
                    errorAlert.style.display = 'flex';
                    
                    // Trigger shake animation again by resetting class
                    errorAlert.style.animation = 'none';
                    errorAlert.offsetHeight; // Trigger reflow
                    errorAlert.style.animation = null;
                }
            }
        });
    }

    // Auto-focus username on load if splash is not present
    if (usernameInput && !splashScreen) {
        usernameInput.focus();
    }

    // ==========================================
    // SPLASH SCREEN CONTROLLER LOGIC
    // ==========================================
    const splashScreen = document.getElementById('splash-screen');
    const progressBar = document.getElementById('splash-progress-bar');
    const progressPercentage = document.getElementById('splash-percentage');
    const statusText = document.getElementById('splash-status-text');
    const skipBtn = document.getElementById('splash-skip-btn');
    const replayBtn = document.getElementById('btn-replay-splash');

    let splashInterval = null;
    let currentProgress = 0;

    const loadingStages = [
        { threshold: 0, text: 'Menyiapkan Koneksi Platform...' },
        { threshold: 30, text: 'Menghubungkan Dunia Pendidikan & Industri...' },
        { threshold: 65, text: 'Memuat Ekosistem PKLconnect...' },
        { threshold: 90, text: 'Menyelesaikan Inisialisasi...' },
        { threshold: 100, text: 'Selamat Datang di PKLconnect!' }
    ];

    function updateSplashProgress(progress) {
        if (!progressBar || !progressPercentage) return;
        
        currentProgress = Math.min(100, progress);
        progressBar.style.width = `${currentProgress}%`;
        progressPercentage.textContent = `${Math.round(currentProgress)}%`;

        // Update status text based on current progress stage
        if (statusText) {
            const currentStage = [...loadingStages].reverse().find(stage => currentProgress >= stage.threshold);
            if (currentStage && statusText.textContent !== currentStage.text) {
                statusText.style.opacity = '0';
                setTimeout(() => {
                    statusText.textContent = currentStage.text;
                    statusText.style.opacity = '1';
                }, 150);
            }
        }
    }

    function dismissSplashScreen() {
        if (splashInterval) {
            clearInterval(splashInterval);
            splashInterval = null;
        }

        if (splashScreen) {
            updateSplashProgress(100);
            setTimeout(() => {
                splashScreen.classList.add('hidden');
                // Focus username input after splash screen disappears
                if (usernameInput) {
                    setTimeout(() => usernameInput.focus(), 300);
                }
            }, 300);
        }
    }

    function startSplashScreen() {
        if (!splashScreen) return;
        
        // Reset state
        currentProgress = 0;
        splashScreen.classList.remove('hidden');
        updateSplashProgress(0);

        if (splashInterval) clearInterval(splashInterval);

        const startTime = Date.now();
        const duration = 1800; // 1.8 seconds total duration

        splashInterval = setInterval(() => {
            const elapsed = Date.now() - startTime;
            const progress = (elapsed / duration) * 100;

            if (progress >= 100) {
                dismissSplashScreen();
            } else {
                updateSplashProgress(progress);
            }
        }, 30);
    }

    // Skip button click handler
    if (skipBtn) {
        skipBtn.addEventListener('click', () => {
            dismissSplashScreen();
        });
    }

    // Replay button click handler from footer
    if (replayBtn) {
        replayBtn.addEventListener('click', () => {
            startSplashScreen();
        });
    }

    // Automatically trigger Splash Screen on initial page load
    if (splashScreen) {
        startSplashScreen();
    }
});

