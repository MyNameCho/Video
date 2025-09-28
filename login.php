<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TikTok Comment Scraper</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff0050 0%, #000000 50%, #00f2ea 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
            position: relative;
        }

        .auth-header {
            background: linear-gradient(135deg, #ff0050, #00f2ea);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .auth-logo {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .auth-title {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .auth-subtitle {
            opacity: 0.9;
            font-size: 1rem;
        }

        .auth-form {
            padding: 40px 30px;
        }

        .form-tabs {
            display: flex;
            margin-bottom: 30px;
            background: #f5f5f5;
            border-radius: 10px;
            padding: 5px;
        }

        .tab-button {
            flex: 1;
            background: transparent;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #666;
        }

        .tab-button.active {
            background: linear-gradient(45deg, #ff0050, #ff4081);
            color: white;
        }

        .form-content {
            display: none;
        }

        .form-content.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff0050;
            box-shadow: 0 0 0 3px rgba(255, 0, 80, 0.1);
        }

        .form-input.error {
            border-color: #f44336;
            background: #ffebee;
        }

        .form-input.success {
            border-color: #4caf50;
            background: #e8f5e8;
        }

        .input-icon {
            position: relative;
        }

        .input-icon input {
            padding-left: 45px;
        }

        .input-icon::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #666;
            z-index: 1;
        }

        .input-icon.user::before { content: '👤'; }
        .input-icon.username::before { content: '@'; }
        .input-icon.password::before { content: '🔒'; }
        .input-icon.email::before { content: '📧'; }
        .input-icon.link::before { content: '🔗'; }

        .form-button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(45deg, #ff0050, #ff4081);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .form-button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 0, 80, 0.4);
        }

        .form-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .loading-spinner {
            border: 3px solid transparent;
            border-top: 3px solid white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-right: 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .form-footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .form-link {
            color: #ff0050;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .form-link:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .password-strength {
            margin-top: 5px;
            font-size: 12px;
        }

        .strength-bar {
            height: 4px;
            background: #ddd;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 5px;
        }

        .strength-fill {
            height: 100%;
            transition: width 0.3s ease, background-color 0.3s ease;
            width: 0%;
        }

        .strength-weak .strength-fill {
            width: 33%;
            background: #f44336;
        }

        .strength-medium .strength-fill {
            width: 66%;
            background: #ff9800;
        }

        .strength-strong .strength-fill {
            width: 100%;
            background: #4caf50;
        }

        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
            z-index: 10;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            transform: translateX(-5px);
        }

        .social-login {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .social-button {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .social-button:hover {
            border-color: #ff0050;
            background: #fff5f5;
        }

        .social-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .checkbox-group input {
            margin-right: 10px;
        }

        .checkbox-group label {
            margin: 0;
            color: #666;
            line-height: 1.4;
        }

        @media (max-width: 480px) {
            .auth-container {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
            }
            
            .auth-form {
                padding: 30px 20px;
            }
            
            .back-link {
                top: 10px;
                left: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <a href="index.php" class="back-link">←</a>
        
        <div class="auth-header">
            <div class="auth-logo">🚀</div>
            <h1 class="auth-title">TikTok Scraper</h1>
            <p class="auth-subtitle">Masuk atau daftar untuk memulai analisis</p>
        </div>

        <div class="auth-form">
            <div class="form-tabs">
                <button class="tab-button active" onclick="switchTab('login')">Masuk</button>
                <button class="tab-button" onclick="switchTab('register')">Daftar</button>
            </div>

            <div id="alert-container"></div>

            <!-- Login Form -->
            <div id="login-form" class="form-content active">
                <form onsubmit="handleLogin(event)">
                    <div class="form-group">
                        <label class="form-label">Username TikTok</label>
                        <div class="input-icon username">
                            <input 
                                type="text" 
                                class="form-input" 
                                id="login-username" 
                                placeholder="username (tanpa @)" 
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-icon password">
                            <input 
                                type="password" 
                                class="form-input" 
                                id="login-password" 
                                placeholder="Masukkan password" 
                                required
                            >
                        </div>
                    </div>

                    <button type="submit" class="form-button" id="login-btn">
                        Masuk
                    </button>
                </form>

                <div class="social-login">
                    <p style="text-align: center; margin-bottom: 15px; color: #666; font-size: 14px;">Atau masuk dengan</p>
                    
                    <button type="button" class="social-button" onclick="loginWithGoogle()" disabled>
                        <svg width="20" height="20" viewBox="0 0 24 24">
                            <path fill="#4285f4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34a853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#fbbc05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#ea4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Google (Dalam Pengembangan)
                    </button>
                    
                    <button type="button" class="social-button" onclick="loginWithFacebook()" disabled>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#1877f2">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        Facebook (Dalam Pengembangan)
                    </button>
                </div>

                <div class="form-footer">
                    <p>Belum punya akun? <a href="#" class="form-link" onclick="switchTab('register')">Daftar sekarang</a></p>
                </div>
            </div>

            <!-- Register Form -->
            <div id="register-form" class="form-content">
                <form onsubmit="handleRegister(event)">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-icon user">
                            <input 
                                type="text" 
                                class="form-input" 
                                id="register-name" 
                                placeholder="Masukkan nama lengkap" 
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Username TikTok</label>
                        <div class="input-icon username">
                            <input 
                                type="text" 
                                class="form-input" 
                                id="register-username" 
                                placeholder="username (tanpa @)" 
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-icon password">
                            <input 
                                type="password" 
                                class="form-input" 
                                id="register-password" 
                                placeholder="Buat password yang kuat" 
                                required
                                oninput="checkPasswordStrength(this.value)"
                            >
                        </div>
                        <div class="password-strength" id="password-strength">
                            <div class="strength-bar">
                                <div class="strength-fill"></div>
                            </div>
                            <span id="strength-text"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="input-icon password">
                            <input 
                                type="password" 
                                class="form-input" 
                                id="register-confirm-password" 
                                placeholder="Ulangi password" 
                                required
                                oninput="checkPasswordMatch()"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Link Affiliate (Opsional)</label>
                        <div class="input-icon link">
                            <input 
                                type="url" 
                                class="form-input" 
                                id="register-affiliate" 
                                placeholder="https://your-affiliate-link.com"
                            >
                        </div>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="terms-agree" required>
                        <label for="terms-agree">
                            Saya setuju dengan <a href="#" class="form-link">syarat dan ketentuan</a> 
                            serta <a href="#" class="form-link">kebijakan privasi</a>
                        </label>
                    </div>

                    <button type="submit" class="form-button" id="register-btn" disabled>
                        Daftar Sekarang
                    </button>
                </form>

                <div class="form-footer">
                    <p>Sudah punya akun? <a href="#" class="form-link" onclick="switchTab('login')">Masuk di sini</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        let users = JSON.parse(localStorage.getItem('tiktok_scraper_users') || '[]');
        let currentUser = JSON.parse(localStorage.getItem('tiktok_scraper_current_user') || 'null');

        function switchTab(tab) {
            // Update tab buttons
            document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
            if (event && event.target) {
                event.target.classList.add('active');
            } else {
                // Manual tab switching
                document.querySelector(`[onclick="switchTab('${tab}')"]`).classList.add('active');
            }

            // Update form content
            document.querySelectorAll('.form-content').forEach(content => content.classList.remove('active'));
            document.getElementById(tab + '-form').classList.add('active');

            // Clear alerts
            clearAlerts();
            
            // Reset register form validation state when switching tabs
            if (tab === 'register') {
                checkFormValidity();
            }
        }

        function showAlert(message, type = 'error') {
            const alertContainer = document.getElementById('alert-container');
            alertContainer.innerHTML = `
                <div class="alert ${type}">
                    ${message}
                </div>
            `;
            
            setTimeout(() => {
                clearAlerts();
            }, 5000);
        }

        function clearAlerts() {
            document.getElementById('alert-container').innerHTML = '';
        }

        function validateUsername(username) {
            // Clean username (remove @ if present and validate)
            const cleanUsername = username.replace('@', '').trim();
            const usernameRegex = /^[a-zA-Z0-9._]{1,24}$/;
            return usernameRegex.test(cleanUsername) && cleanUsername.length > 0;
        }

        function validatePassword(password) {
            return password.length >= 6;
        }

        function checkPasswordStrength(password) {
            const strengthContainer = document.getElementById('password-strength');
            const strengthText = document.getElementById('strength-text');
            
            let strength = 0;
            let text = '';
            
            if (password.length >= 6) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;

            strengthContainer.className = 'password-strength';
            
            if (strength < 3) {
                strengthContainer.classList.add('strength-weak');
                text = 'Password lemah';
            } else if (strength < 5) {
                strengthContainer.classList.add('strength-medium');
                text = 'Password sedang';
            } else {
                strengthContainer.classList.add('strength-strong');
                text = 'Password kuat';
            }
            
            strengthText.textContent = text;
            checkFormValidity();
        }

        function checkPasswordMatch() {
            const password = document.getElementById('register-password').value;
            const confirmPassword = document.getElementById('register-confirm-password').value;
            const confirmInput = document.getElementById('register-confirm-password');
            
            if (confirmPassword && password !== confirmPassword) {
                confirmInput.classList.add('error');
                confirmInput.classList.remove('success');
            } else if (confirmPassword) {
                confirmInput.classList.remove('error');
                confirmInput.classList.add('success');
            }
            
            checkFormValidity();
        }

        function checkFormValidity() {
            const password = document.getElementById('register-password').value;
            const confirmPassword = document.getElementById('register-confirm-password').value;
            const username = document.getElementById('register-username').value;
            const name = document.getElementById('register-name').value;
            const terms = document.getElementById('terms-agree').checked;
            const registerBtn = document.getElementById('register-btn');
            
            const isValid = password.length >= 6 && 
                           password === confirmPassword && 
                           validateUsername(username) && 
                           name.trim() && 
                           terms;
            
            registerBtn.disabled = !isValid;
        }

        async function handleLogin(event) {
            event.preventDefault();
            
            const username = document.getElementById('login-username').value.replace('@', '').trim();
            const password = document.getElementById('login-password').value;
            const loginBtn = document.getElementById('login-btn');
            
            if (!validateUsername(username)) {
                showAlert('Username TikTok tidak valid. Gunakan format yang benar tanpa spasi atau karakter khusus.');
                return;
            }

            if (!password) {
                showAlert('Password tidak boleh kosong.');
                return;
            }
            
            // Show loading
            loginBtn.disabled = true;
            loginBtn.innerHTML = '<div class="loading-spinner"></div>Memproses...';
            
            // Simulate API call delay
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            console.log('Mencari user dengan username:', username);
            console.log('Daftar users tersimpan:', users);
            
            // Check credentials - harus exact match
            const user = users.find(u => {
                console.log('Membandingkan:', u.username, 'dengan', username);
                console.log('Password match:', u.password === password);
                return u.username === username && u.password === password;
            });
            
            if (user) {
                // Update last login
                user.lastLogin = new Date().toISOString();
                
                // Update users array
                const userIndex = users.findIndex(u => u.id === user.id);
                users[userIndex] = user;
                localStorage.setItem('tiktok_scraper_users', JSON.stringify(users));
                
                // Set current user
                localStorage.setItem('tiktok_scraper_current_user', JSON.stringify(user));
                
                showAlert('Login berhasil! Mengalihkan...', 'success');
                
                setTimeout(() => {
                    window.location.href = 'dashboard.php';
                }, 1500);
            } else {
                showAlert('Username atau password salah. Pastikan Anda menggunakan akun yang sudah terdaftar.');
                loginBtn.disabled = false;
                loginBtn.innerHTML = 'Masuk';
                
                // Show available users for debugging (remove in production)
                if (users.length > 0) {
                    console.log('Users tersedia untuk testing:');
                    users.forEach(u => {
                        console.log(`Username: ${u.username}, Password: ${u.password}`);
                    });
                }
            }
        }

        async function handleRegister(event) {
            event.preventDefault();
            
            const name = document.getElementById('register-name').value.trim();
            const username = document.getElementById('register-username').value.replace('@', '').trim();
            const password = document.getElementById('register-password').value;
            const confirmPassword = document.getElementById('register-confirm-password').value;
            const affiliate = document.getElementById('register-affiliate').value.trim();
            const registerBtn = document.getElementById('register-btn');
            
            // Validations
            if (!name) {
                showAlert('Nama lengkap tidak boleh kosong.');
                return;
            }
            
            if (!validateUsername(username)) {
                showAlert('Username TikTok tidak valid. Gunakan format yang benar tanpa spasi atau karakter khusus.');
                return;
            }
            
            if (!validatePassword(password)) {
                showAlert('Password minimal 6 karakter.');
                return;
            }
            
            if (password !== confirmPassword) {
                showAlert('Password dan konfirmasi password tidak cocok.');
                return;
            }
            
            // Check if username already exists
            if (users.find(u => u.username === username)) {
                showAlert('Username sudah digunakan. Silakan pilih username lain.');
                return;
            }
            
            // Validate affiliate link if provided
            if (affiliate && !affiliate.match(/^https?:\/\/.+/)) {
                showAlert('Link affiliate harus berupa URL yang valid (dimulai dengan http:// atau https://).');
                return;
            }
            
            // Show loading
            registerBtn.disabled = true;
            registerBtn.innerHTML = '<div class="loading-spinner"></div>Mendaftar...';
            
            // Simulate API call delay
            await new Promise(resolve => setTimeout(resolve, 2000));
            
            // Create new user
            const newUser = {
                id: Date.now(),
                name,
                username,
                password,
                affiliate: affiliate || null,
                provider: 'local', // Menandai sebagai akun lokal
                createdAt: new Date().toISOString(),
                lastLogin: null
            };
            
            users.push(newUser);
            localStorage.setItem('tiktok_scraper_users', JSON.stringify(users));
            
            console.log('User baru berhasil didaftarkan:', newUser);
            
            showAlert('Pendaftaran berhasil! Silakan login dengan akun Anda.', 'success');
            
            // Reset form
            registerBtn.disabled = false;
            registerBtn.innerHTML = 'Daftar Sekarang';
            
            // Clear register form
            document.getElementById('register-form').querySelector('form').reset();
            document.getElementById('password-strength').className = 'password-strength';
            document.getElementById('strength-text').textContent = '';
            
            // Switch to login tab after successful registration
            setTimeout(() => {
                switchTab('login');
                document.getElementById('login-username').value = username;
                document.getElementById('login-password').value = '';
                document.getElementById('login-username').focus();
                showAlert('Akun berhasil dibuat! Silakan masukkan password untuk login.', 'success');
            }, 2000);
        }

        function loginWithGoogle() {
            showAlert('Fitur login dengan Google masih dalam pengembangan. Silakan gunakan form registrasi dan login biasa.', 'warning');
        }

        function loginWithFacebook() {
            showAlert('Fitur login dengan Facebook masih dalam pengembangan. Silakan gunakan form registrasi dan login biasa.', 'warning');
        }

        // Event listeners
        document.getElementById('terms-agree').addEventListener('change', checkFormValidity);
        document.getElementById('register-name').addEventListener('input', checkFormValidity);
        document.getElementById('register-username').addEventListener('input', function() {
            // Remove @ if user types it, we'll handle it in validation
            let value = this.value.replace('@', '');
            this.value = value;
            checkFormValidity();
        });

        // Auto-focus first input
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('login-username').focus();
        });

        // Add sample users for testing (remove in production)
        if (users.length === 0) {
            const sampleUsers = [
                {
                    id: 1,
                    name: 'Demo User',
                    username: 'demouser',
                    password: 'demo123',
                    affiliate: 'https://demo-affiliate.com',
                    provider: 'local',
                    createdAt: new Date().toISOString(),
                    lastLogin: null
                }
            ];
            localStorage.setItem('tiktok_scraper_users', JSON.stringify(sampleUsers));
            users = sampleUsers;
            
            // Show demo credentials
            setTimeout(() => {
                showAlert('Demo tersedia - Username: demouser, Password: demo123', 'warning');
            }, 1000);
        }
    </script>
</body>
</html>