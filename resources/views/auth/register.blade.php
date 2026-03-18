@extends('layouts.app')

@section('title', 'Registrati - Climbing Store')
@section('subtitle', 'Unisciti alla Community')

@section('content')

<div class="register-container">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            
            <!-- Register Card -->
            <div class="register-card">
                
                <!-- Header Icon -->
                <div class="register-header">
                    <div class="register-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <h3>Unisciti a Noi!</h3>
                    <p class="text-muted">Crea il tuo account climber</p>
                </div>

                <!-- Register Form -->
                <form method="POST" action="{{ route('register') }}" class="register-form">
                    @csrf

                    <!-- Name -->
                    <div class="form-group-climb">
                        <label for="name" class="label-climb">
                            <i class="bi bi-person-fill me-2"></i>Nome Completo
                        </label>
                        <div class="input-wrapper-climb">
                            <span class="input-icon-left">
                                <i class="bi bi-person"></i>
                            </span>
                            <input id="name" 
                                   type="text" 
                                   class="input-climb @error('name') is-invalid @enderror" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   placeholder="Mario Rossi"
                                   required 
                                   autofocus>
                        </div>
                        @error('name')
                            <div class="error-message-climb">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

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
                                   required>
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
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                <i class="bi bi-eye" id="toggleIcon1"></i>
                            </button>
                        </div>
                        <small class="password-hint">
                            <i class="bi bi-info-circle me-1"></i>
                            Minimo 8 caratteri
                        </small>
                        @error('password')
                            <div class="error-message-climb">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group-climb">
                        <label for="password-confirm" class="label-climb">
                            <i class="bi bi-shield-check me-2"></i>Conferma Password
                        </label>
                        <div class="input-wrapper-climb">
                            <span class="input-icon-left">
                                <i class="bi bi-shield-check"></i>
                            </span>
                            <input id="password-confirm" 
                                   type="password" 
                                   class="input-climb" 
                                   name="password_confirmation" 
                                   placeholder="••••••••"
                                   required>
                            <button type="button" class="toggle-password" onclick="togglePassword('password-confirm')">
                                <i class="bi bi-eye" id="toggleIcon2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="terms-section">
                        <div class="form-check-climb">
                            <input class="form-check-input-climb" 
                                   type="checkbox" 
                                   id="terms" 
                                   required>
                            <label class="form-check-label-climb" for="terms">
                                Accetto i <a href="#" class="terms-link">Termini e Condizioni</a> e la <a href="#" class="terms-link">Privacy Policy</a>
                            </label>
                        </div>
                    </div>

                    <!-- Register Button -->
                    <button type="submit" class="btn-register">
                        <i class="bi bi-person-plus me-2"></i>
                        Crea Account
                        <span class="btn-shine"></span>
                    </button>

                    <!-- Divider -->
                    <div class="divider">
                        <span>già registrato?</span>
                    </div>

                    <!-- Login Link -->
                    <div class="login-section">
                        <p class="mb-0">Hai già un account?</p>
                        <a href="{{ route('login') }}" class="btn-login-link">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Accedi
                        </a>
                    </div>

                </form>

            </div>

            <!-- Benefits Banner -->
            <div class="benefits-banner">
                <h6>
                    <i class="bi bi-star-fill me-2"></i>
                    Vantaggi della Registrazione
                </h6>
                <div class="benefits-list">
                    <span><i class="bi bi-check-circle-fill me-1"></i>Checkout veloce</span>
                    <span><i class="bi bi-check-circle-fill me-1"></i>Storico ordini</span>
                    <span><i class="bi bi-check-circle-fill me-1"></i>Offerte esclusive</span>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
/* Register Container */
.register-container {
    padding: 40px 0;
    min-height: calc(100vh - 600px);
}

/* Register Card */
.register-card {
    background: white;
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.register-card::before {
    content: "⛰️";
    position: absolute;
    top: -40px;
    right: -40px;
    font-size: 180px;
    opacity: 0.03;
    transform: rotate(-25deg);
}

/* Register Header */
.register-header {
    text-align: center;
    margin-bottom: 35px;
}

.register-icon {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #28a745, #20c997);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 3rem;
    color: white;
    box-shadow: 0 8px 25px rgba(40,167,69,0.3);
    animation: bounce 2s infinite;
}

.register-header h3 {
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
    border-color: #28a745;
    background: white;
    box-shadow: 0 0 0 4px rgba(40,167,69,0.1);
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
    color: #28a745;
}

/* Password Hint */
.password-hint {
    display: block;
    margin-top: 8px;
    color: #6c757d;
    font-size: 0.85rem;
}

/* Error Message */
.error-message-climb {
    display: block;
    margin-top: 8px;
    color: #dc3545;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Terms Section */
.terms-section {
    margin-bottom: 25px;
    padding: 15px;
    background: rgba(40,167,69,0.05);
    border-radius: 12px;
    border-left: 3px solid #28a745;
}

.form-check-climb {
    display: flex;
    align-items: flex-start;
}

.form-check-input-climb {
    width: 20px;
    height: 20px;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    cursor: pointer;
    margin-right: 10px;
    margin-top: 2px;
    flex-shrink: 0;
}

.form-check-input-climb:checked {
    background-color: #28a745;
    border-color: #28a745;
}

.form-check-label-climb {
    color: #6c757d;
    font-size: 0.9rem;
    cursor: pointer;
    user-select: none;
    line-height: 1.5;
}

.terms-link {
    color: #28a745;
    text-decoration: none;
    font-weight: 600;
}

.terms-link:hover {
    color: #20c997;
    text-decoration: underline;
}

/* Register Button */
.btn-register {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border: none;
    border-radius: 15px;
    font-weight: bold;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(40,167,69,0.3);
}

.btn-register:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(40,167,69,0.5);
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

.btn-register:hover .btn-shine {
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

/* Login Section */
.login-section {
    text-align: center;
}

.login-section p {
    color: #6c757d;
    margin-bottom: 15px;
}

.btn-login-link {
    display: inline-block;
    padding: 12px 30px;
    border: 2px solid var(--climb-orange);
    color: var(--climb-orange);
    border-radius: 15px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-login-link:hover {
    background: var(--climb-orange);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,107,53,0.3);
}

/* Benefits Banner */
.benefits-banner {
    background: linear-gradient(135deg, rgba(40,167,69,0.1), rgba(32,201,151,0.05));
    border-left: 5px solid #28a745;
    border-radius: 15px;
    padding: 20px;
    margin-top: 25px;
}

.benefits-banner h6 {
    color: #28a745;
    font-weight: bold;
    margin-bottom: 15px;
}

.benefits-list {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.benefits-list span {
    color: #6c757d;
    font-size: 0.9rem;
}

.benefits-list i {
    color: #28a745;
}

/* Responsive */
@media (max-width: 768px) {
    .register-card {
        padding: 30px 20px;
    }
    
    .benefits-list {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<script>
// Toggle Password Visibility
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const iconNumber = inputId === 'password' ? '1' : '2';
    const toggleIcon = document.getElementById('toggleIcon' + iconNumber);
    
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

// Password Strength Indicator (optional)
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const hint = this.parentElement.nextElementSibling;
    
    if (password.length === 0) {
        hint.innerHTML = '<i class="bi bi-info-circle me-1"></i>Minimo 8 caratteri';
        hint.style.color = '#6c757d';
    } else if (password.length < 8) {
        hint.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i>Password troppo corta';
        hint.style.color = '#dc3545';
    } else {
        hint.innerHTML = '<i class="bi bi-check-circle me-1"></i>Password valida';
        hint.style.color = '#28a745';
    }
});

// Confirm Password Match
document.getElementById('password-confirm').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirm = this.value;
    
    if (confirm.length > 0) {
        if (password === confirm) {
            this.style.borderColor = '#28a745';
        } else {
            this.style.borderColor = '#dc3545';
        }
    }
});
</script>

@endsection