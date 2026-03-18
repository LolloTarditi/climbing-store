@extends('layouts.app')

@section('title', 'Login - Climbing Store')
@section('subtitle', 'Accedi al tuo Account')

@section('content')

<div class="login-container">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            
            <!-- Login Card -->
            <div class="login-card">
                
                <!-- Header Icon -->
                <div class="login-header">
                    <div class="login-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <h3>Benvenuto Climber!</h3>
                    <p class="text-muted">Accedi al tuo account</p>
                </div>

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf

                    <!-- Email -->
                    <div class="form-group-climb">
                        <label for="email" class="label-climb">
                            <i class="bi bi-envelope-fill me-2"></i>Email
                        </label>
                        <div class="input-wrapper-climb">
                            <span class="input-icon-left">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input id="email" 
                                   type="email" 
                                   class="input-climb @error('email') is-invalid @enderror" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="tuaemail@example.com"
                                   required 
                                   autofocus>
                        </div>
                        @error('email')
                            <div class="error-message-climb">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group-climb">
                        <label for="password" class="label-climb">
                            <i class="bi bi-lock-fill me-2"></i>Password
                        </label>
                        <div class="input-wrapper-climb">
                            <span class="input-icon-left">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input id="password" 
                                   type="password" 
                                   class="input-climb @error('password') is-invalid @enderror" 
                                   name="password" 
                                   placeholder="••••••••"
                                   required>
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="error-message-climb">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="remember-section">
                        <div class="form-check-climb">
                            <input class="form-check-input-climb" 
                                   type="checkbox" 
                                   name="remember" 
                                   id="remember" 
                                   {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label-climb" for="remember">
                                Ricordami
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-password">
                                Password dimenticata?
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Accedi
                        <span class="btn-shine"></span>
                    </button>

                    <!-- Divider -->
                    <div class="divider">
                        <span>oppure</span>
                    </div>

                    <!-- Register Link -->
                    <div class="register-section">
                        <p class="mb-0">Non hai un account?</p>
                        <a href="{{ route('register') }}" class="btn-register">
                            <i class="bi bi-person-plus me-2"></i>
                            Registrati Ora
                        </a>
                    </div>

                </form>

            </div>

            <!-- Security Badge -->
            <div class="security-info">
                <i class="bi bi-shield-check me-2"></i>
                Connessione sicura SSL
            </div>

        </div>
    </div>
</div>

<style>
/* Login Container */
.login-container {
    padding: 40px 0;
    min-height: calc(100vh - 600px);
}

/* Login Card */
.login-card {
    background: white;
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.login-card::before {
    content: "🧗‍♂️";
    position: absolute;
    top: -30px;
    right: -30px;
    font-size: 150px;
    opacity: 0.03;
    transform: rotate(-15deg);
}

/* Login Header */
.login-header {
    text-align: center;
    margin-bottom: 35px;
}

.login-icon {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 3rem;
    color: white;
    box-shadow: 0 8px 25px rgba(255,107,53,0.3);
    animation: bounce 2s infinite;
}

.login-header h3 {
    color: #2c3e50;
    font-weight: bold;
    margin-bottom: 8px;
}

/* Form Groups */
.form-group-climb {
    margin-bottom: 25px;
}

.label-climb {
    display: block;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 10px;
    font-size: 0.95rem;
}

.input-wrapper-climb {
    position: relative;
}

.input-icon-left {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1.1rem;
    z-index: 10;
}

.input-climb {
    width: 100%;
    padding: 15px 15px 15px 50px;
    border: 2px solid #e9ecef;
    border-radius: 15px;
    font-size: 1rem;
    transition: all 0.3s;
    background: #f8f9fa;
}

.input-climb:focus {
    outline: none;
    border-color: var(--climb-orange);
    background: white;
    box-shadow: 0 0 0 4px rgba(255,107,53,0.1);
}

.input-climb.is-invalid {
    border-color: #dc3545;
    background: rgba(220,53,69,0.05);
}

/* Toggle Password */
.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    font-size: 1.1rem;
    padding: 5px;
    transition: color 0.3s;
}

.toggle-password:hover {
    color: var(--climb-orange);
}

/* Error Message */
.error-message-climb {
    display: block;
    margin-top: 8px;
    color: #dc3545;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Remember Section */
.remember-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.form-check-climb {
    display: flex;
    align-items: center;
}

.form-check-input-climb {
    width: 20px;
    height: 20px;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    cursor: pointer;
    margin-right: 8px;
}

.form-check-input-climb:checked {
    background-color: var(--climb-orange);
    border-color: var(--climb-orange);
}

.form-check-label-climb {
    color: #6c757d;
    font-size: 0.9rem;
    cursor: pointer;
    user-select: none;
}

.forgot-password {
    color: var(--climb-orange);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 600;
    transition: all 0.3s;
}

.forgot-password:hover {
    color: #ff8c5a;
    text-decoration: underline;
}

/* Login Button */
.btn-login {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border: none;
    border-radius: 15px;
    font-weight: bold;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(255,107,53,0.3);
}

.btn-login:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(255,107,53,0.5);
}

.btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.btn-login:hover .btn-shine {
    left: 100%;
}

/* Divider */
.divider {
    position: relative;
    text-align: center;
    margin: 30px 0;
}

.divider::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #e9ecef;
}

.divider span {
    position: relative;
    background: white;
    padding: 0 15px;
    color: #6c757d;
    font-size: 0.9rem;
}

/* Register Section */
.register-section {
    text-align: center;
}

.register-section p {
    color: #6c757d;
    margin-bottom: 15px;
}

.btn-register {
    display: inline-block;
    padding: 12px 30px;
    border: 2px solid var(--climb-orange);
    color: var(--climb-orange);
    border-radius: 15px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-register:hover {
    background: var(--climb-orange);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,107,53,0.3);
}

/* Security Info */
.security-info {
    text-align: center;
    margin-top: 20px;
    color: #6c757d;
    font-size: 0.9rem;
}

/* Responsive */
@media (max-width: 768px) {
    .login-card {
        padding: 30px 20px;
    }
    
    .remember-section {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
</style>

<script>
// Toggle Password Visibility
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
    }
}

// Auto-hide alerts
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        alert.style.animation = 'fadeOut 0.5s ease';
        setTimeout(() => alert.remove(), 500);
    });
}, 5000);
</script>

@endsection