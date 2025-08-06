<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - UI Weekly News</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(107, 91, 115, 0.9) 0%, rgba(139, 125, 134, 0.9) 50%, rgba(160, 146, 122, 0.9) 100%);
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 20px 0;
        }

        /* Background overlay untuk gambar yang akan diupload */
        .background-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ asset("images/background2-Pica.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.3;
            z-index: -1;
        }

        /* Animated background particles */
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .particle:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 20%;
            animation-delay: 0s;
        }

        .particle:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 20%;
            right: 20%;
            animation-delay: 2s;
        }

        .particle:nth-child(3) {
            width: 40px;
            height: 40px;
            bottom: 30%;
            left: 10%;
            animation-delay: 4s;
        }

        .particle:nth-child(4) {
            width: 100px;
            height: 100px;
            bottom: 10%;
            right: 10%;
            animation-delay: 1s;
        }

        .particle:nth-child(5) {
            width: 70px;
            height: 70px;
            top: 60%;
            left: 5%;
            animation-delay: 3s;
        }

        .particle:nth-child(6) {
            width: 50px;
            height: 50px;
            top: 80%;
            right: 30%;
            animation-delay: 5s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0.1;
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
                opacity: 0.3;
            }
        }

        /* Register container */
        .register-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 10;
            animation: slideUp 0.8s ease-out;
            margin: 20px;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logo and header */
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .logo-ui {
            height: 60px;
            width: auto;
            margin-right: 10px;
        }

        .brand-text {
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .register-title {
            color: #6b5b73;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .register-subtitle {
            color: #666;
            font-size: 0.95rem;
        }

        /* Form styles */
        .register-form {
            margin-top: 30px;
        }

        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
            flex: 1;
        }

        .form-group.full-width {
            flex: 1 1 100%;
        }

        .form-label {
            display: block;
            color: #6b5b73;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 12px 15px;
            padding-left: 45px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 0.95rem;
            background: #f8f9fa;
            transition: all 0.3s ease;
            outline: none;
            font-family: inherit;
        }

        .form-textarea {
            resize: vertical;
            min-height: 80px;
            padding-top: 12px;
        }

        .form-select {
            cursor: pointer;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: #8b7d86;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(139, 125, 134, 0.1);
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b7d86;
            font-size: 1rem;
            z-index: 2;
        }

        .textarea-icon {
            top: 20px;
            transform: none;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b7d86;
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.3s ease;
            z-index: 2;
        }

        .password-toggle:hover {
            color: #6b5b73;
        }

        /* Register button */
        .register-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #6b5b73 0%, #8b7d86 50%, #a0927a 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 10px;
        }

        .register-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .register-btn:hover::before {
            left: 100%;
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(107, 91, 115, 0.3);
        }

        .register-btn:active {
            transform: translateY(0);
        }

        /* Login link */
        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e1e5e9;
        }

        .login-link p {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 8px;
        }

        .login-btn-link {
            color: #8b7d86;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .login-btn-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 50%;
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            transition: all 0.3s ease;
        }

        .login-btn-link:hover {
            color: #6b5b73;
        }

        .login-btn-link:hover::after {
            width: 100%;
            left: 0;
        }

        /* Loading state */
        .loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .loading .register-btn {
            background: #ccc;
        }

        /* Error message styles */
        .error-message {
            color: #e74c3c;
            font-size: 0.8rem;
            margin-top: 5px;
            display: none;
        }

        .form-input.error, .form-select.error, .form-textarea.error {
            border-color: #e74c3c;
            background: #fdf2f2;
        }

        /* Success message */
        .success-message {
            color: #27ae60;
            font-size: 0.8rem;
            margin-top: 5px;
            display: none;
        }

        /* Mobile responsive */
        @media (max-width: 600px) {
            .register-container {
                margin: 10px;
                padding: 25px 20px;
                max-width: none;
            }

            .brand-text {
                font-size: 1.5rem;
            }

            .register-title {
                font-size: 1.3rem;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }

            .form-input, .form-select, .form-textarea {
                padding: 10px 12px;
                padding-left: 40px;
                font-size: 0.9rem;
            }

            .input-icon {
                left: 12px;
                font-size: 0.9rem;
            }

            .password-toggle {
                right: 12px;
                font-size: 0.9rem;
            }

            .particle {
                display: none;
            }
        }

        /* Additional visual enhancements */
        .form-group::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(139, 125, 134, 0.3), transparent);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .form-group:focus-within::before {
            transform: scaleX(1);
        }

        /* Date input styling */
        .form-input[type="date"] {
            color: #666;
            cursor: pointer;
        }

        .form-input[type="date"]:focus {
            color: #333;
        }

        /* Terms and conditions */
        .terms-group {
            margin: 20px 0;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .terms-checkbox {
            margin-top: 3px;
            transform: scale(1.1);
            cursor: pointer;
        }

        .terms-text {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.4;
            cursor: pointer;
        }

        .terms-text a {
            color: #8b7d86;
            text-decoration: none;
            font-weight: 500;
        }

        .terms-text a:hover {
            color: #6b5b73;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Background particles -->
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>

    <!-- Background image dengan opacity rendah -->
    <div class="background-image"></div>

    <div class="register-container">
        <div class="register-header">
            <div class="logo-container">
                <img src="{{ asset('images/logo.png') }}" alt="Logo UI" class="logo-ui">
                <span class="brand-text">UI Weekly News</span>
            </div>
            <h1 class="register-title">Daftar Akun Baru</h1>
            <p class="register-subtitle">Buat akun administrator untuk mengakses sistem</p>
        </div>

        <form class="register-form" id="registerForm">
            <!-- Nama dan Email dalam satu baris -->
            <div class="form-row">
                <div class="form-group">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" id="nama" name="nama" class="form-input" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="error-message" id="namaError">Nama harus diisi minimal 2 karakter</div>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" id="email" name="email" class="form-input" placeholder="Masukkan email Anda" required>
                    </div>
                    <div class="error-message" id="emailError">Email tidak valid</div>
                </div>
            </div>

            <!-- Password dan No Handphone -->
            <div class="form-row">
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" class="form-input" placeholder="Masukkan password" required>
                        <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    </div>
                    <div class="error-message" id="passwordError">Password minimal 8 karakter, harus mengandung huruf dan angka</div>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">No Handphone</label>
                    <div class="input-wrapper">
                        <i class="fas fa-phone input-icon"></i>
                        <input type="tel" id="phone" name="phone" class="form-input" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="error-message" id="phoneError">Nomor handphone tidak valid</div>
                </div>
            </div>

            <!-- Tanggal Lahir dan Pekerjaan -->
            <div class="form-row">
                <div class="form-group">
                    <label for="birthdate" class="form-label">Tanggal Lahir</label>
                    <div class="input-wrapper">
                        <i class="fas fa-calendar input-icon"></i>
                        <input type="date" id="birthdate" name="birthdate" class="form-input" required>
                    </div>
                    <div class="error-message" id="birthdateError">Tanggal lahir harus diisi</div>
                </div>

                <div class="form-group">
                    <label for="job" class="form-label">Pekerjaan</label>
                    <div class="input-wrapper">
                        <i class="fas fa-briefcase input-icon"></i>
                        <select id="job" name="job" class="form-select" required>
                            <option value="">Pilih pekerjaan</option>
                            <option value="Mahasiswa">Mahasiswa</option>
                            <option value="Dosen">Dosen</option>
                            <option value="Staff Akademik">Staff Akademik</option>
                            <option value="Karyawan Swasta">Karyawan Swasta</option>
                            <option value="Pegawai Negeri">Pegawai Negeri</option>
                            <option value="Wirausaha">Wirausaha</option>
                            <option value="Freelancer">Freelancer</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="error-message" id="jobError">Pilih pekerjaan Anda</div>
                </div>
            </div>

            <!-- Alamat -->
            <div class="form-group full-width">
                <label for="address" class="form-label">Alamat Lengkap</label>
                <div class="input-wrapper">
                    <i class="fas fa-map-marker-alt input-icon textarea-icon"></i>
                    <textarea id="address" name="address" class="form-textarea" placeholder="Masukkan alamat lengkap Anda" required></textarea>
                </div>
                <div class="error-message" id="addressError">Alamat harus diisi minimal 10 karakter</div>
            </div>

            <!-- Terms and Conditions -->
            <div class="terms-group">
                <input type="checkbox" id="terms" name="terms" class="terms-checkbox" required>
                <label for="terms" class="terms-text">
                    Saya setuju dengan <a href="#" onclick="return false;">Syarat dan Ketentuan</a> serta <a href="#" onclick="return false;">Kebijakan Privasi</a> yang berlaku.
                </label>
            </div>
            <div class="error-message" id="termsError">Anda harus menyetujui syarat dan ketentuan</div>

            <button type="submit" class="register-btn">
                <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                Daftar Sekarang
            </button>
        </form>

        <div class="login-link">
            <p>Sudah memiliki akun?</p>
            <a href="{{ url('/login') }}" class="login-btn-link">
                <i class="fas fa-sign-in-alt" style="margin-right: 5px;"></i>
                Masuk ke Akun
            </a>
        </div>
    </div>

    <script>
        // Password toggle functionality
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Form validation
        const registerForm = document.getElementById('registerForm');
        const inputs = {
            nama: document.getElementById('nama'),
            email: document.getElementById('email'),
            password: document.getElementById('password'),
            phone: document.getElementById('phone'),
            birthdate: document.getElementById('birthdate'),
            job: document.getElementById('job'),
            address: document.getElementById('address'),
            terms: document.getElementById('terms')
        };

        const errors = {
            nama: document.getElementById('namaError'),
            email: document.getElementById('emailError'),
            password: document.getElementById('passwordError'),
            phone: document.getElementById('phoneError'),
            birthdate: document.getElementById('birthdateError'),
            job: document.getElementById('jobError'),
            address: document.getElementById('addressError'),
            terms: document.getElementById('termsError')
        };

        // Validation functions
        function validateNama(value) {
            return value.length >= 2 && /^[a-zA-Z\s]+$/.test(value);
        }

        function validateEmail(value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(value);
        }

        function validatePassword(value) {
            return value.length >= 8 && /(?=.*[a-zA-Z])(?=.*\d)/.test(value);
        }

        function validatePhone(value) {
            const phoneRegex = /^(\+62|62|0)8[1-9][0-9]{6,9}$/;
            return phoneRegex.test(value.replace(/\s/g, ''));
        }

        function validateBirthdate(value) {
            if (!value) return false;
            const birthDate = new Date(value);
            const today = new Date();
            const age = today.getFullYear() - birthDate.getFullYear();
            return age >= 10 && age <= 100;
        }

        function validateAddress(value) {
            return value.length >= 10;
        }

        // Real-time validation
        inputs.nama.addEventListener('blur', function() {
            if (this.value && !validateNama(this.value)) {
                this.classList.add('error');
                errors.nama.style.display = 'block';
            } else {
                this.classList.remove('error');
                errors.nama.style.display = 'none';
            }
        });

        inputs.email.addEventListener('blur', function() {
            if (this.value && !validateEmail(this.value)) {
                this.classList.add('error');
                errors.email.style.display = 'block';
            } else {
                this.classList.remove('error');
                errors.email.style.display = 'none';
            }
        });

        inputs.password.addEventListener('blur', function() {
            if (this.value && !validatePassword(this.value)) {
                this.classList.add('error');
                errors.password.style.display = 'block';
            } else {
                this.classList.remove('error');
                errors.password.style.display = 'none';
            }
        });

        inputs.phone.addEventListener('blur', function() {
            if (this.value && !validatePhone(this.value)) {
                this.classList.add('error');
                errors.phone.style.display = 'block';
            } else {
                this.classList.remove('error');
                errors.phone.style.display = 'none';
            }
        });

        inputs.birthdate.addEventListener('blur', function() {
            if (this.value && !validateBirthdate(this.value)) {
                this.classList.add('error');
                errors.birthdate.style.display = 'block';
            } else {
                this.classList.remove('error');
                errors.birthdate.style.display = 'none';
            }
        });

        inputs.address.addEventListener('blur', function() {
            if (this.value && !validateAddress(this.value)) {
                this.classList.add('error');
                errors.address.style.display = 'block';
            } else {
                this.classList.remove('error');
                errors.address.style.display = 'none';
            }
        });

        // Phone number formatting
        inputs.phone.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.startsWith('0')) {
                value = value;
            } else if (value.startsWith('62')) {
                value = '0' + value.substring(2);
            } else if (value.startsWith('8')) {
                value = '0' + value;
            }
            this.value = value;
        });

        // Form submission
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            
            // Validate all fields
            Object.keys(inputs).forEach(key => {
                const input = inputs[key];
                const error = errors[key];
                
                if (key === 'terms') {
                    if (!input.checked) {
                        isValid = false;
                        error.style.display = 'block';
                    } else {
                        error.style.display = 'none';
                    }
                    return;
                }
                
                if (!input.value) {
                    isValid = false;
                    input.classList.add('error');
                    error.style.display = 'block';
                    return;
                }
                
                let isFieldValid = true;
                switch(key) {
                    case 'nama':
                        isFieldValid = validateNama(input.value);
                        break;
                    case 'email':
                        isFieldValid = validateEmail(input.value);
                        break;
                    case 'password':
                        isFieldValid = validatePassword(input.value);
                        break;
                    case 'phone':
                        isFieldValid = validatePhone(input.value);
                        break;
                    case 'birthdate':
                        isFieldValid = validateBirthdate(input.value);
                        break;
                    case 'address':
                        isFieldValid = validateAddress(input.value);
                        break;
                }
                
                if (!isFieldValid) {
                    isValid = false;
                    input.classList.add('error');
                    error.style.display = 'block';
                } else {
                    input.classList.remove('error');
                    error.style.display = 'none';
                }
            });
            
            if (!isValid) {
                return;
            }
            
            // Add loading state
            this.classList.add('loading');
            const submitBtn = this.querySelector('.register-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i>Mendaftarkan...';

            // Simulate registration process
            setTimeout(() => {
                // Remove loading state
                this.classList.remove('loading');
                submitBtn.innerHTML = '<i class="fas fa-check" style="margin-right: 8px;"></i>Berhasil Terdaftar!';
                
                // Show success message and redirect
                setTimeout(() => {
                    alert('Registrasi berhasil! Anda akan diarahkan ke halaman login.');
                    window.location.href = '{{ url("/login") }}';
                }, 1000);
            }, 2000);
        });

        // Input focus effects
        const formInputs = document.querySelectorAll('.form-input, .form-select, .form-textarea');
        formInputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.classList.add('focused');
            });

            input.addEventListener('blur', function() {
                this.parentElement.parentElement.classList.remove('focused');
            });
        });

        // Set max date for birthdate (18 years ago)
        const today = new Date();
        const maxDate = new Date(today.getFullYear() - 10, today.getMonth(), today.getDate());
        inputs.birthdate.max = maxDate.toISOString().split('T')[0];

        // Add smooth animations on page load
        window.addEventListener('load', function() {
            document.body.style.overflowX = 'hidden';
            setTimeout(() => {
                document.body.style.overflowX = 'auto';
            }, 800);
        });
    </script>
</body>
</html>