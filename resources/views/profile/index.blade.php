@extends('layouts.app')

@section('title', $viewData['title'])
@section('subtitle', 'Gestisci il tuo Account')

@section('content')

<!-- Success/Error Messages -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 15px; border-left: 5px solid #28a745;">
    <i class="bi bi-check-circle-fill me-2"></i>
    <strong>{{ session('success') }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 15px; border-left: 5px solid #dc3545;">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>{{ session('error') }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="profile-container">
    <div class="row">
        
        <!-- Sidebar Profile -->
        <div class="col-lg-4 mb-4">
            <div class="profile-sidebar">
                
                <!-- Avatar Section -->
                <div class="avatar-section">
                    <div class="avatar-container">
                        @if($viewData['user']->avatar)
                            <img src="{{ asset('storage/avatars/' . $viewData['user']->avatar) }}" 
                                 alt="Avatar" 
                                 class="profile-avatar"
                                 id="avatarPreview">
                        @else
                            <div class="avatar-placeholder" id="avatarPreview">
                                <span>{{ strtoupper(substr($viewData['user']->name, 0, 2)) }}</span>
                            </div>
                        @endif
                        
                        <button type="button" class="btn-change-avatar" onclick="document.getElementById('avatarInput').click()">
                            <i class="bi bi-camera-fill"></i>
                        </button>
                    </div>
                    
                    <h4 class="user-name">{{ $viewData['user']->name }}</h4>
                    <p class="user-email">{{ $viewData['user']->email }}</p>
                    
                    @if($viewData['user']->is_admin)
                        <div class="admin-badge">
                            <i class="bi bi-shield-fill-check me-1"></i>
                            Amministratore
                        </div>
                    @else
                        <div class="user-badge">
                            <i class="bi bi-person-fill me-1"></i>
                            Climber
                        </div>
                    @endif
                </div>

                <!-- Stats -->
                <div class="profile-stats">
                    <div class="stat-item">
                        <i class="bi bi-calendar-plus"></i>
                        <div>
                            <strong>Membro dal</strong>
                            <span>{{ $viewData['user']->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="bi bi-cart-check"></i>
                        <div>
                            <strong>Ordini effettuati</strong>
                            <span>0</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    @if($viewData['user']->is_admin)
                        <a href="{{ route('admin.home') }}" class="quick-action-btn">
                            <i class="bi bi-shield-check"></i>
                            <span>Pannello Admin</span>
                        </a>
                    @endif
                    <a href="{{ route('MyCatalog') }}" class="quick-action-btn">
                        <i class="bi bi-shop"></i>
                        <span>Vai al Catalogo</span>
                    </a>
                </div>

            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-8">
            
            <!-- Edit Profile -->
            <div class="profile-card mb-4">
                <div class="card-header-profile">
                    <h5>
                        <i class="bi bi-person-circle me-2"></i>
                        Informazioni Personali
                    </h5>
                </div>
                <div class="card-body-profile">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                        @csrf
                        @method('PUT')

                        <!-- Hidden Avatar Input -->
                        <input type="file" 
                               id="avatarInput" 
                               name="avatar" 
                               accept="image/*" 
                               style="display: none;" 
                               onchange="previewAvatar(this)">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label-profile">
                                    <i class="bi bi-person me-2"></i>Nome Completo
                                </label>
                                <input type="text" 
                                       class="form-control-profile @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $viewData['user']->name) }}" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label-profile">
                                    <i class="bi bi-envelope me-2"></i>Email
                                </label>
                                <input type="email" 
                                       class="form-control-profile @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $viewData['user']->email) }}" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-actions-profile">
                            <button type="submit" class="btn-save-profile">
                                <i class="bi bi-check-circle me-2"></i>
                                Salva Modifiche
                            </button>
                            
                            @if($viewData['user']->avatar)
                                <button type="button" class="btn-delete-avatar" onclick="deleteAvatar()">
                                    <i class="bi bi-trash me-2"></i>
                                    Rimuovi Foto
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="profile-card">
                <div class="card-header-profile">
                    <h5>
                        <i class="bi bi-shield-lock me-2"></i>
                        Cambia Password
                    </h5>
                </div>
                <div class="card-body-profile">
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label-profile">
                                <i class="bi bi-lock me-2"></i>Password Attuale
                            </label>
                            <div class="password-input-wrapper">
                                <input type="password" 
                                       class="form-control-profile @error('current_password') is-invalid @enderror" 
                                       id="current_password" 
                                       name="current_password" 
                                       required>
                                <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility('current_password')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="new_password" class="form-label-profile">
                                    <i class="bi bi-key me-2"></i>Nuova Password
                                </label>
                                <div class="password-input-wrapper">
                                    <input type="password" 
                                           class="form-control-profile @error('new_password') is-invalid @enderror" 
                                           id="new_password" 
                                           name="new_password" 
                                           required>
                                    <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility('new_password')">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('new_password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="new_password_confirmation" class="form-label-profile">
                                    <i class="bi bi-check-circle me-2"></i>Conferma Nuova Password
                                </label>
                                <div class="password-input-wrapper">
                                    <input type="password" 
                                           class="form-control-profile" 
                                           id="new_password_confirmation" 
                                           name="new_password_confirmation" 
                                           required>
                                    <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility('new_password_confirmation')">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-change-password">
                            <i class="bi bi-shield-check me-2"></i>
                            Aggiorna Password
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Delete Avatar Form (Hidden) -->
<form id="deleteAvatarForm" action="{{ route('profile.avatar.delete') }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<style>
/* Profile Container */
.profile-container {
    padding: 20px 0;
}

/* Profile Sidebar */
.profile-sidebar {
    background: white;
    border-radius: 25px;
    padding: 30px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
    position: sticky;
    top: 20px;
}

/* Avatar Section */
.avatar-section {
    text-align: center;
    padding-bottom: 25px;
    border-bottom: 2px solid #f0f0f0;
    margin-bottom: 25px;
}

.avatar-container {
    position: relative;
    display: inline-block;
    margin-bottom: 20px;
}

.profile-avatar {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid var(--climb-orange);
    box-shadow: 0 8px 25px rgba(255,107,53,0.3);
}

.avatar-placeholder {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: bold;
    color: white;
    border: 5px solid white;
    box-shadow: 0 8px 25px rgba(255,107,53,0.3);
}

.btn-change-avatar {
    position: absolute;
    bottom: 10px;
    right: 10px;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border: 3px solid white;
    cursor: pointer;
    font-size: 1.2rem;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-change-avatar:hover {
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(40,167,69,0.4);
}

.user-name {
    font-size: 1.5rem;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 5px;
}

.user-email {
    color: #6c757d;
    margin-bottom: 15px;
}

.admin-badge, .user-badge {
    display: inline-block;
    padding: 8px 20px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
}

.admin-badge {
    background: linear-gradient(135deg, rgba(255,193,7,0.2), rgba(255,152,0,0.1));
    color: #856404;
    border: 2px solid #ffc107;
}

.user-badge {
    background: linear-gradient(135deg, rgba(0,123,255,0.1), rgba(0,86,179,0.05));
    color: #004085;
    border: 2px solid #007bff;
}

/* Profile Stats */
.profile-stats {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 25px;
    padding-bottom: 25px;
    border-bottom: 2px solid #f0f0f0;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 12px;
}

.stat-item i {
    font-size: 1.5rem;
    color: var(--climb-orange);
}

.stat-item strong {
    display: block;
    color: #2c3e50;
    font-size: 0.9rem;
}

.stat-item span {
    color: #6c757d;
    font-size: 0.85rem;
}

/* Quick Actions */
.quick-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.quick-action-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 15px;
    text-decoration: none;
    color: #2c3e50;
    font-weight: 600;
    transition: all 0.3s;
}

.quick-action-btn:hover {
    border-color: var(--climb-orange);
    background: var(--climb-orange);
    color: white;
    transform: translateX(5px);
}

.quick-action-btn i {
    font-size: 1.2rem;
}

/* Profile Card */
.profile-card {
    background: white;
    border-radius: 25px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
    overflow: hidden;
}

.card-header-profile {
    background: linear-gradient(135deg, rgba(255,107,53,0.1), rgba(255,140,90,0.05));
    padding: 20px 30px;
    border-bottom: 2px solid #f0f0f0;
}

.card-header-profile h5 {
    margin: 0;
    color: #2c3e50;
    font-weight: 600;
}

.card-body-profile {
    padding: 30px;
}

/* Form Controls */
.form-label-profile {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 10px;
    display: block;
}

.form-control-profile {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    transition: all 0.3s;
    background: #f8f9fa;
}

.form-control-profile:focus {
    outline: none;
    border-color: var(--climb-orange);
    background: white;
    box-shadow: 0 0 0 4px rgba(255,107,53,0.1);
}

.password-input-wrapper {
    position: relative;
}

.toggle-password-btn {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    padding: 5px;
    font-size: 1.1rem;
}

.toggle-password-btn:hover {
    color: var(--climb-orange);
}

/* Action Buttons */
.form-actions-profile {
    display: flex;
    gap: 10px;
    margin-top: 25px;
}

.btn-save-profile {
    flex: 1;
    padding: 14px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border: none;
    border-radius: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-save-profile:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(255,107,53,0.4);
}

.btn-delete-avatar {
    padding: 14px 25px;
    background: white;
    color: #dc3545;
    border: 2px solid #dc3545;
    border-radius: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-delete-avatar:hover {
    background: #dc3545;
    color: white;
}

.btn-change-password {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border: none;
    border-radius: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-change-password:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0,123,255,0.4);
}

/* Responsive */
@media (max-width: 991px) {
    .profile-sidebar {
        position: relative;
        top: 0;
    }
}
</style>

<script>
// Preview Avatar
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatarPreview');
            preview.innerHTML = `<img src="${e.target.result}" alt="Avatar" class="profile-avatar">`;
        }
        reader.readAsDataURL(input.files[0]);
        
        // Auto-submit form
        document.getElementById('profileForm').submit();
    }
}

// Delete Avatar
function deleteAvatar() {
    if (confirm('Sei sicuro di voler rimuovere la tua foto profilo?')) {
        document.getElementById('deleteAvatarForm').submit();
    }
}

// Toggle Password Visibility
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    const button = input.parentElement.querySelector('.toggle-password-btn i');
    
    if (input.type === 'password') {
        input.type = 'text';
        button.classList.remove('bi-eye');
        button.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        button.classList.remove('bi-eye-slash');
        button.classList.add('bi-eye');
    }
}
</script>

@endsection