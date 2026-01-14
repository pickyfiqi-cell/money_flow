<div>
    <style>
        :root {
            --primary: #6366f1;
            --primary-light: #818cf8;
            --primary-dark: #4f46e5;
            --success: #10b981;
            --danger: #ef4444;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #94a3b8;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f5f9;
            color: var(--dark);
            background-image: url('https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-blend-mode: overlay;
            background-color: rgba(255, 255, 255, 0.9);
        }

        .register-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
            animation: fadeInUp 0.6s ease;
        }

        .register-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 1.75rem 1.5rem;
            text-align: center;
        }

        .register-header h3 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .register-header p {
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .register-body {
            padding: 1.75rem 1.5rem;
            background-color: white;
        }

        .form-control {
            border-radius: 8px;
            padding: 0.65rem 1rem;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 8px;
            padding: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.3);
        }

        .register-footer {
            padding: 1.25rem;
            background-color: #f8fafc;
            text-align: center;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .register-footer a {
            color: var(--primary);
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .register-footer a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .input-group-text {
            background-color: transparent;
            border-right: none;
        }

        .input-with-icon {
            border-left: none;
            padding-left: 0;
        }

        .password-strength {
            height: 4px;
            background-color: #e2e8f0;
            border-radius: 2px;
            margin-top: 0.5rem;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            background-color: var(--danger);
            transition: width 0.3s ease, background-color 0.3s ease;
        }

        .password-requirements {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            color: var(--gray);
        }

        .requirement {
            display: flex;
            align-items: center;
            margin-bottom: 0.25rem;
        }

        .requirement i {
            margin-right: 0.5rem;
            font-size: 0.6rem;
        }

        .requirement.valid {
            color: var(--success);
        }

        .requirement.valid i {
            color: var(--success);
        }

        .terms-check {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .terms-check .form-check-input {
            margin-top: 0.25rem;
        }

        .terms-text {
            font-size: 0.8rem;
            margin-left: 0.5rem;
            color: var(--gray);
        }

        .terms-text a {
            color: var(--primary);
            text-decoration: none;
        }

        .terms-text a:hover {
            text-decoration: underline;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="container d-flex align-items-center justify-content-center vh-100 px-3">
        <div class="register-card">
            <div class="register-header">
                <div class="mb-3">
                    <i class="bi bi-cash-stack" style="font-size: 2.5rem;"></i>
                </div>
                <h3>Create Your Account</h3>
                <p>Start managing your finances today</p>
            </div>

            <div class="register-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form wire:submit="register">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control input-with-icon @error('name') is-invalid @enderror" 
                                   id="name" wire:model="name" placeholder="John Doe" />
                        </div>
                        @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control input-with-icon @error('email') is-invalid @enderror" 
                                   id="email" wire:model="email" placeholder="your@email.com" />
                        </div>
                        @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control input-with-icon @error('password') is-invalid @enderror" 
                                   id="password" wire:model="password" placeholder="Create a password" />
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                        <div class="password-requirements" id="passwordRequirements">
                            <div class="requirement" id="reqLength">
                                <i class="bi bi-circle"></i>
                                <span>At least 8 characters</span>
                            </div>
                            <div class="requirement" id="reqUpper">
                                <i class="bi bi-circle"></i>
                                <span>At least 1 uppercase letter</span>
                            </div>
                            <div class="requirement" id="reqNumber">
                                <i class="bi bi-circle"></i>
                                <span>At least 1 number</span>
                            </div>
                            <div class="requirement" id="reqSpecial">
                                <i class="bi bi-circle"></i>
                                <span>At least 1 special character</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control input-with-icon @error('password_confirmation') is-invalid @enderror" 
                                   id="confirmPassword" wire:model="password_confirmation" placeholder="Confirm your password" />
                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                <i class="bi bi-eye" id="eyeIconConfirm"></i>
                            </button>
                        </div>
                        @error('password_confirmation') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        <div id="passwordMatch" class="mt-1" style="font-size: 0.75rem;"></div>
                    </div>

                    <div class="terms-check">
                        <input class="form-check-input @error('agreeTerms') is-invalid @enderror" 
                               type="checkbox" id="agreeTerms" wire:model="agreeTerms">
                        <label class="terms-text" for="agreeTerms">
                            I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                        </label>
                    </div>
                    @error('agreeTerms') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                    <button type="submit" class="btn btn-register w-100 mb-3" wire:loading.attr="disabled">
                        <span wire:loading.remove>
                            <i class="bi bi-person-plus me-2"></i> Create Account
                        </span>
                        <span wire:loading>
                            <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                            Creating...
                        </span>
                    </button>
                </form>
            </div>

            <div class="register-footer">
                <p class="mb-0">Already have an account? <a href="{{ url('login') }}">Sign in</a></p>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPassword = document.getElementById('confirmPassword');
            const eyeIconConfirm = document.getElementById('eyeIconConfirm');

            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    
                    if (type === 'password') {
                        eyeIcon.classList.remove('bi-eye-slash');
                        eyeIcon.classList.add('bi-eye');
                    } else {
                        eyeIcon.classList.remove('bi-eye');
                        eyeIcon.classList.add('bi-eye-slash');
                    }
                });
            }

            if (toggleConfirmPassword) {
                toggleConfirmPassword.addEventListener('click', function() {
                    const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                    confirmPassword.setAttribute('type', type);
                    
                    if (type === 'password') {
                        eyeIconConfirm.classList.remove('bi-eye-slash');
                        eyeIconConfirm.classList.add('bi-eye');
                    } else {
                        eyeIconConfirm.classList.remove('bi-eye');
                        eyeIconConfirm.classList.add('bi-eye-slash');
                    }
                });
            }
        });

        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const passwordStrengthBar = document.getElementById('passwordStrengthBar');
        const confirmPasswordInput = document.getElementById('confirmPassword');
        const passwordMatch = document.getElementById('passwordMatch');

        passwordInput.addEventListener('input', function () {
            const password = this.value;
            let strength = 0;

            if (password.length >= 8) {
                strength += 25;
                document.getElementById('reqLength').classList.add('valid');
                document.getElementById('reqLength').querySelector('i').className = 'bi bi-check-circle-fill';
            } else {
                document.getElementById('reqLength').classList.remove('valid');
                document.getElementById('reqLength').querySelector('i').className = 'bi bi-circle';
            }

            if (/[A-Z]/.test(password)) {
                strength += 25;
                document.getElementById('reqUpper').classList.add('valid');
                document.getElementById('reqUpper').querySelector('i').className = 'bi bi-check-circle-fill';
            } else {
                document.getElementById('reqUpper').classList.remove('valid');
                document.getElementById('reqUpper').querySelector('i').className = 'bi bi-circle';
            }

            if (/[0-9]/.test(password)) {
                strength += 25;
                document.getElementById('reqNumber').classList.add('valid');
                document.getElementById('reqNumber').querySelector('i').className = 'bi bi-check-circle-fill';
            } else {
                document.getElementById('reqNumber').classList.remove('valid');
                document.getElementById('reqNumber').querySelector('i').className = 'bi bi-circle';
            }

            if (/[^A-Za-z0-9]/.test(password)) {
                strength += 25;
                document.getElementById('reqSpecial').classList.add('valid');
                document.getElementById('reqSpecial').querySelector('i').className = 'bi bi-check-circle-fill';
            } else {
                document.getElementById('reqSpecial').classList.remove('valid');
                document.getElementById('reqSpecial').querySelector('i').className = 'bi bi-circle';
            }

            passwordStrengthBar.style.width = strength + '%';

            if (strength < 50) {
                passwordStrengthBar.style.backgroundColor = 'var(--danger)';
            } else if (strength < 75) {
                passwordStrengthBar.style.backgroundColor = '#f59e0b';
            } else {
                passwordStrengthBar.style.backgroundColor = 'var(--success)';
            }

            if (confirmPasswordInput.value) {
                checkPasswordMatch();
            }
        });

        confirmPasswordInput.addEventListener('input', checkPasswordMatch);

        function checkPasswordMatch() {
            if (passwordInput.value && confirmPasswordInput.value) {
                if (passwordInput.value === confirmPasswordInput.value) {
                    passwordMatch.innerHTML = '<i class="bi bi-check-circle-fill text-success me-1"></i> Passwords match';
                } else {
                    passwordMatch.innerHTML = '<i class="bi bi-exclamation-circle-fill text-danger me-1"></i> Passwords do not match';
                }
            } else {
                passwordMatch.innerHTML = '';
            }
        }
    </script>
</div>
