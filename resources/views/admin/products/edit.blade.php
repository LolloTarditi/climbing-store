@extends('layouts.admin')

@section('title', $viewData['title'])

@section('content')

<!-- Hero Header Edit -->
<div class="edit-hero mb-4">
    <div class="hero-content">
        <div class="hero-icon edit-mode">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div>
            <h2 class="mb-1">Modifica Equipaggiamento</h2>
            <p class="text-muted mb-0">
                <i class="bi bi-box me-1"></i>
                Stai modificando: <strong>{{ $viewData['product']->name }}</strong>
            </p>
        </div>
    </div>
    <div class="product-badge">
        <span>ID #{{ $viewData['product']->id }}</span>
    </div>
</div>

<!-- Comparison Card -->
<div class="comparison-banner mb-4">
    <div class="comparison-icon">
        <i class="bi bi-arrows-angle-expand"></i>
    </div>
    <div>
        <h6 class="mb-1">Modalità Modifica Attiva</h6>
        <p class="mb-0">Le modifiche saranno applicate immediatamente al salvataggio</p>
    </div>
</div>

<!-- Form Card -->
<div class="form-climb-card">
    <!-- Progress Indicator -->
    <div class="edit-progress mb-4">
        <div class="progress-bar-custom">
            <div class="progress-fill" style="width: 33%"></div>
        </div>
        <div class="progress-labels">
            <span class="active">Informazioni</span>
            <span>Dettagli</span>
            <span>Immagine</span>
        </div>
    </div>

    <form action="{{ route('admin.products.update', $viewData['product']->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- Info Base Section -->
        <div class="form-section edit-section">
            <div class="section-header">
                <div class="section-icon bg-blue">
                    <i class="bi bi-info-circle-fill"></i>
                </div>
                <div>
                    <h5 class="mb-0">Informazioni Base</h5>
                    <small class="text-muted">Aggiorna nome e prezzo del prodotto</small>
                </div>
                <div class="section-badge">
                    <i class="bi bi-pencil me-1"></i>Modifica
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group-climb">
                    <label for="name" class="label-climb">
                        <i class="bi bi-tag-fill me-2"></i>Nome Prodotto *
                    </label>
                    <div class="input-wrapper has-badge">
                        <input type="text" 
                               class="input-climb @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $viewData['product']->name) }}" 
                               required>
                        <span class="input-icon">
                            <i class="bi bi-box"></i>
                        </span>
                        @if(old('name', $viewData['product']->name) !== $viewData['product']->name)
                            <span class="modified-badge">Modificato</span>
                        @endif
                    </div>
                    @error('name')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group-climb">
                    <label for="price" class="label-climb">
                        <i class="bi bi-currency-euro me-2"></i>Prezzo Vendita *
                    </label>
                    <div class="input-wrapper price-wrapper">
                        <span class="price-prefix">€</span>
                        <input type="number" 
                               step="0.01" 
                               class="input-climb price-input @error('price') is-invalid @enderror" 
                               id="price" 
                               name="price" 
                               value="{{ old('price', $viewData['product']->price) }}" 
                               required>
                        <span class="input-icon">
                            <i class="bi bi-cash-coin"></i>
                        </span>
                    </div>
                    @error('price')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <small class="helper-text">
                        <i class="bi bi-info-circle me-1"></i>
                        Prezzo attuale: <strong>€ {{ number_format($viewData['product']->price, 2) }}</strong>
                    </small>
                </div>
            </div>
        </div>

        <!-- Descrizione Section -->
        <div class="form-section edit-section">
            <div class="section-header">
                <div class="section-icon bg-orange">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>
                <div>
                    <h5 class="mb-0">Descrizione Prodotto</h5>
                    <small class="text-muted">Caratteristiche e specifiche tecniche</small>
                </div>
            </div>

            <div class="form-group-climb">
                <label for="description" class="label-climb">
                    <i class="bi bi-card-text me-2"></i>Testo Descrittivo *
                </label>
                <div class="textarea-wrapper">
                    <textarea class="textarea-climb @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="6" 
                              required>{{ old('description', $viewData['product']->description) }}</textarea>
                    <span class="char-counter">
                        <span id="charCount">{{ strlen($viewData['product']->description) }}</span> caratteri
                    </span>
                </div>
                @error('description')
                    <div class="error-message">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
                <div class="description-preview">
                    <i class="bi bi-eye me-2"></i>
                    <strong>Anteprima:</strong> {{ Str::limit($viewData['product']->description, 100) }}
                </div>
            </div>
        </div>

        <!-- Immagine Section -->
        <div class="form-section edit-section">
            <div class="section-header">
                <div class="section-icon bg-green">
                    <i class="bi bi-images"></i>
                </div>
                <div>
                    <h5 class="mb-0">Immagine Prodotto</h5>
                    <small class="text-muted">Sostituisci o mantieni l'immagine attuale</small>
                </div>
            </div>

            <!-- Current Image Display -->
            @if(isset($viewData['product']->img) && $viewData['product']->img)
            <div class="current-image-box mb-4">
                <div class="current-image-label">
                    <i class="bi bi-image-fill me-2"></i>
                    Immagine Attuale
                </div>
                <div class="current-image-container">
                    <img src="{{ asset('images/products/'.$viewData['product']->img) }}" 
                         alt="{{ $viewData['product']->name }}" 
                         id="currentImage">
                    <div class="image-overlay">
                        <div class="image-info">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span>Immagine caricata</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- New Image Upload -->
            <div class="form-group-climb">
                <label for="image" class="label-climb">
                    <i class="bi bi-cloud-upload me-2"></i>Carica Nuova Immagine
                </label>
                
                <div class="upload-zone-edit" id="uploadZone">
                    <input type="file" 
                           class="input-file @error('image') is-invalid @enderror" 
                           id="image" 
                           name="image" 
                           accept="image/*">
                    
                    <div class="upload-content-edit">
                        <div class="upload-icon-edit">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <h6>Sostituisci con nuova immagine</h6>
                        <button type="button" class="btn-upload-edit" onclick="document.getElementById('image').click()">
                            <i class="bi bi-folder2-open me-2"></i>
                            Seleziona File
                        </button>
                        <small class="text-muted d-block mt-3">
                            <i class="bi bi-info-circle me-1"></i>
                            Lascia vuoto per mantenere l'immagine attuale
                        </small>
                    </div>

                    <div class="preview-zone" id="previewZone" style="display: none;">
                        <div class="new-badge">NUOVA</div>
                        <img id="imagePreview" src="" alt="Preview">
                        <div class="preview-overlay">
                            <button type="button" class="btn-remove" onclick="removeImage()">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                @error('image')
                    <div class="error-message">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="form-actions-edit">
            <div class="action-group">
                <a href="{{ route('MyAdminProducts') }}" class="btn-climb-cancel">
                    <i class="bi bi-x-circle me-2"></i>
                    Annulla Modifiche
                </a>
                <button type="reset" class="btn-climb-reset">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>
                    Ripristina
                </button>
            </div>
            <button type="submit" class="btn-climb-save">
                <i class="bi bi-check-circle-fill me-2"></i>
                Salva Modifiche
                <span class="btn-shine"></span>
            </button>
        </div>
    </form>
</div>

<!-- Warning Box -->
<div class="warning-box mt-4">
    <div class="warning-icon">
        <i class="bi bi-exclamation-triangle-fill"></i>
    </div>
    <div>
        <h6 class="mb-1">⚠️ Attenzione</h6>
        <p class="mb-0">Le modifiche saranno permanenti e visibili immediatamente nel catalogo pubblico.</p>
    </div>
</div>

<style>
/* Edit Hero */
.edit-hero {
    background: linear-gradient(135deg, rgba(0,123,255,0.1) 0%, rgba(0,86,179,0.05) 100%);
    padding: 30px;
    border-radius: 20px;
    border-left: 5px solid #007bff;
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.hero-icon.edit-mode {
    background: linear-gradient(135deg, #007bff, #0056b3);
    animation: editPulse 2s infinite;
}

@keyframes editPulse {
    0%, 100% { box-shadow: 0 8px 20px rgba(0,123,255,0.3); }
    50% { box-shadow: 0 8px 30px rgba(0,123,255,0.6); }
}

.product-badge {
    background: linear-gradient(135deg, #2c3e50, #34495e);
    color: white;
    padding: 10px 20px;
    border-radius: 20px;
    font-weight: bold;
    border: 2px solid #007bff;
}

/* Comparison Banner */
.comparison-banner {
    background: linear-gradient(135deg, rgba(255,193,7,0.15) 0%, rgba(255,152,0,0.1) 100%);
    border-left: 5px solid #ffc107;
    padding: 20px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.comparison-icon {
    width: 50px;
    height: 50px;
    background: #ffc107;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

/* Edit Progress */
.edit-progress {
    padding: 20px 0;
}

.progress-bar-custom {
    height: 8px;
    background: #e9ecef;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 15px;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #007bff, #0056b3);
    transition: width 0.5s;
    box-shadow: 0 0 10px rgba(0,123,255,0.5);
}

.progress-labels {
    display: flex;
    justify-content: space-between;
}

.progress-labels span {
    font-size: 0.9rem;
    color: #6c757d;
}

.progress-labels span.active {
    color: #007bff;
    font-weight: bold;
}

/* Edit Sections */
.edit-section {
    position: relative;
}

.edit-section::before {
    content: "✏️";
    position: absolute;
    top: 20px;
    right: 20px;
    font-size: 30px;
    opacity: 0.1;
}

.section-badge {
    background: rgba(0,123,255,0.1);
    color: #007bff;
    padding: 5px 15px;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: bold;
    margin-left: auto;
}

/* Modified Badge */
.modified-badge {
    position: absolute;
    top: -8px;
    right: 10px;
    background: #ffc107;
    color: #856404;
    padding: 2px 10px;
    border-radius: 10px;
    font-size: 0.7rem;
    font-weight: bold;
    animation: pulse 1.5s infinite;
}

/* Price Input */
.price-wrapper {
    position: relative;
}

.price-prefix {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-weight: bold;
    color: #28a745;
    font-size: 1.2rem;
}

.price-input {
    padding-left: 40px !important;
}

/* Description Preview */
.description-preview {
    margin-top: 12px;
    padding: 12px;
    background: #f8f9fa;
    border-left: 3px solid #007bff;
    border-radius: 8px;
    font-size: 0.9rem;
    color: #6c757d;
}

/* Current Image Box */
.current-image-box {
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 15px;
    padding: 20px;
}

.current-image-label {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 15px;
    font-size: 0.95rem;
}

.current-image-container {
    position: relative;
    display: inline-block;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.current-image-container img {
    max-width: 300px;
    display: block;
    border-radius: 12px;
}

.image-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
    padding: 15px;
    opacity: 0;
    transition: opacity 0.3s;
}

.current-image-container:hover .image-overlay {
    opacity: 1;
}

.image-info {
    color: white;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
}

/* Upload Zone Edit */
.upload-zone-edit {
    border: 2px dashed #007bff;
    border-radius: 15px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s;
    background: rgba(0,123,255,0.02);
    position: relative;
}

.upload-icon-edit {
    width: 70px;
    height: 70px;
    margin: 0 auto 15px;
    background: linear-gradient(135deg, rgba(0,123,255,0.1), rgba(0,86,179,0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: #007bff;
}

.btn-upload-edit {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 20px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-upload-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,123,255,0.4);
}

.new-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #28a745;
    color: white;
    padding: 5px 15px;
    border-radius: 15px;
    font-weight: bold;
    font-size: 0.8rem;
    z-index: 10;
}

/* Action Buttons Edit */
.form-actions-edit {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 30px;
    border-top: 3px solid #e9ecef;
    gap: 15px;
}

.action-group {
    display: flex;
    gap: 10px;
}

.btn-climb-cancel {
    padding: 12px 25px;
    border: 2px solid #dc3545;
    background: white;
    color: #dc3545;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
}

.btn-climb-cancel:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
}

.btn-climb-reset {
    padding: 12px 25px;
    border: 2px solid #6c757d;
    background: white;
    color: #6c757d;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-climb-reset:hover {
    background: #6c757d;
    color: white;
}

.btn-climb-save {
    padding: 14px 40px;
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,123,255,0.4);
}

.btn-climb-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0,123,255,0.6);
}

/* Warning Box */
.warning-box {
    background: linear-gradient(135deg, rgba(255,193,7,0.15), rgba(255,152,0,0.1));
    border-left: 5px solid #ff9800;
    padding: 20px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.warning-icon {
    width: 50px;
    height: 50px;
    background: #ff9800;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}
</style>

<script>
// Character counter
const textarea = document.getElementById('description');
const charCount = document.getElementById('charCount');

textarea.addEventListener('input', function() {
    charCount.textContent = this.value.length;
});

// Image preview
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.querySelector('.upload-content-edit').style.display = 'none';
            document.getElementById('previewZone').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

// Remove new image
function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('previewZone').style.display = 'none';
    document.querySelector('.upload-content-edit').style.display = 'block';
}
</script>

@endsection