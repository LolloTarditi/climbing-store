@extends('layouts.admin')

@section('title', $viewData['title'])

@section('content')

<!-- Hero Header -->
<div class="create-hero mb-4">
    <div class="hero-content">
        <div class="hero-icon">
            <i class="bi bi-plus-circle-fill"></i>
        </div>
        <div>
            <h2 class="mb-1">Aggiungi Nuovo Equipaggiamento</h2>
            <p class="text-muted mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Compila tutti i campi per aggiungere un prodotto al catalogo
            </p>
        </div>
    </div>
    <div class="hero-decoration">🧗‍♂️</div>
</div>

<!-- Form Card -->
<div class="form-climb-card">
    <!-- Progress Steps -->
    <div class="climb-steps mb-4">
        <div class="step active">
            <div class="step-number">1</div>
            <span>Informazioni Base</span>
        </div>
        <div class="step-connector"></div>
        <div class="step">
            <div class="step-number">2</div>
            <span>Dettagli</span>
        </div>
        <div class="step-connector"></div>
        <div class="step">
            <div class="step-number">3</div>
            <span>Immagine</span>
        </div>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
        @csrf
        
        <!-- Info Base Section -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon bg-orange">
                    <i class="bi bi-tag-fill"></i>
                </div>
                <div>
                    <h5 class="mb-0">Informazioni Prodotto</h5>
                    <small class="text-muted">Nome e categoria dell'equipaggiamento</small>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group-climb">
                    <label for="name" class="label-climb">
                        <i class="bi bi-pencil-fill me-2"></i>Nome Prodotto *
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               class="input-climb @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               placeholder="es. Moschettone HMS Abyss"
                               required>
                        <span class="input-icon">
                            <i class="bi bi-box"></i>
                        </span>
                    </div>
                    @error('name')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <small class="helper-text">
                        <i class="bi bi-lightbulb me-1"></i>
                        Usa un nome chiaro e descrittivo
                    </small>
                </div>

                <div class="form-group-climb">
                    <label for="price" class="label-climb">
                        <i class="bi bi-currency-euro me-2"></i>Prezzo *
                    </label>
                    <div class="input-wrapper">
                        <input type="number" 
                               step="0.01" 
                               class="input-climb @error('price') is-invalid @enderror" 
                               id="price" 
                               name="price" 
                               value="{{ old('price') }}" 
                               placeholder="0.00"
                               required>
                        <span class="input-icon">
                            <i class="bi bi-cash"></i>
                        </span>
                    </div>
                    @error('price')
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <small class="helper-text">
                        <i class="bi bi-lightbulb me-1"></i>
                        Inserisci il prezzo in euro
                    </small>
                </div>
            </div>
        </div>

        <!-- Descrizione Section -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon bg-blue">
                    <i class="bi bi-file-text-fill"></i>
                </div>
                <div>
                    <h5 class="mb-0">Descrizione Dettagliata</h5>
                    <small class="text-muted">Caratteristiche e specifiche tecniche</small>
                </div>
            </div>

            <div class="form-group-climb">
                <label for="description" class="label-climb">
                    <i class="bi bi-card-text me-2"></i>Descrizione Prodotto *
                </label>
                <div class="textarea-wrapper">
                    <textarea class="textarea-climb @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="5" 
                              placeholder="Descrivi le caratteristiche principali, materiali, peso, resistenza..."
                              required>{{ old('description') }}</textarea>
                    <span class="char-counter">
                        <span id="charCount">0</span> caratteri
                    </span>
                </div>
                @error('description')
                    <div class="error-message">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
                <small class="helper-text">
                    <i class="bi bi-lightbulb me-1"></i>
                    Includi materiali, peso e caratteristiche tecniche
                </small>
            </div>
        </div>

        <!-- Immagine Section -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon bg-green">
                    <i class="bi bi-image-fill"></i>
                </div>
                <div>
                    <h5 class="mb-0">Immagine Prodotto</h5>
                    <small class="text-muted">Carica una foto dell'equipaggiamento</small>
                </div>
            </div>

            <div class="form-group-climb">
                <label for="image" class="label-climb">
                    <i class="bi bi-camera-fill me-2"></i>Foto Prodotto
                </label>
                
                <div class="upload-zone" id="uploadZone">
                    <input type="file" 
                           class="input-file @error('image') is-invalid @enderror" 
                           id="image" 
                           name="image" 
                           accept="image/*">
                    
                    <div class="upload-content">
                        <div class="upload-icon">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>
                        <h6>Trascina l'immagine qui</h6>
                        <p class="mb-2">oppure</p>
                        <button type="button" class="btn-upload" onclick="document.getElementById('image').click()">
                            <i class="bi bi-folder2-open me-2"></i>
                            Sfoglia File
                        </button>
                        <small class="text-muted d-block mt-3">
                            Formati: JPG, PNG, GIF - Max 2MB
                        </small>
                    </div>

                    <div class="preview-zone" id="previewZone" style="display: none;">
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
        <div class="form-actions">
            <a href="{{ route('MyAdminProducts') }}" class="btn-climb-secondary">
                <i class="bi bi-x-circle me-2"></i>
                Annulla
            </a>
            <button type="submit" class="btn-climb-primary">
                <i class="bi bi-check-circle me-2"></i>
                Salva Prodotto
                <span class="btn-shine"></span>
            </button>
        </div>
    </form>
</div>

<!-- Help Box -->
<div class="help-box mt-4">
    <div class="help-icon">
        <i class="bi bi-question-circle-fill"></i>
    </div>
    <div>
        <h6 class="mb-1">Hai bisogno di aiuto?</h6>
        <p class="mb-0">Assicurati che tutte le informazioni siano corrette prima di salvare.</p>
    </div>
</div>

<style>
/* Hero Header */
.create-hero {
    background: linear-gradient(135deg, rgba(40,167,69,0.1) 0%, rgba(32,201,151,0.05) 100%);
    padding: 30px;
    border-radius: 20px;
    border-left: 5px solid #28a745;
    position: relative;
    overflow: hidden;
}

.hero-content {
    display: flex;
    align-items: center;
    gap: 20px;
    position: relative;
    z-index: 2;
}

.hero-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #28a745, #20c997);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: white;
    box-shadow: 0 8px 20px rgba(40,167,69,0.3);
    animation: bounce 2s infinite;
}

.hero-decoration {
    position: absolute;
    right: 30px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 100px;
    opacity: 0.1;
}

/* Form Card */
.form-climb-card {
    background: white;
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
}

/* Progress Steps */
.climb-steps {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px 0;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.step-number {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.1rem;
    transition: all 0.3s;
}

.step.active .step-number {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    box-shadow: 0 4px 15px rgba(255,107,53,0.4);
    transform: scale(1.1);
}

.step span {
    font-size: 0.85rem;
    color: #6c757d;
    font-weight: 500;
}

.step.active span {
    color: var(--climb-orange);
    font-weight: bold;
}

.step-connector {
    width: 80px;
    height: 3px;
    background: #e9ecef;
    margin: 0 10px;
}

/* Form Sections */
.form-section {
    margin-bottom: 35px;
    padding: 25px;
    background: #f8f9fa;
    border-radius: 15px;
    border: 2px solid #e9ecef;
    transition: all 0.3s;
}

.form-section:hover {
    border-color: var(--climb-orange);
    box-shadow: 0 5px 20px rgba(255,107,53,0.1);
}

.section-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.section-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.bg-orange { background: linear-gradient(135deg, var(--climb-orange), #ff8c5a); }
.bg-blue { background: linear-gradient(135deg, #007bff, #0056b3); }
.bg-green { background: linear-gradient(135deg, #28a745, #20c997); }

/* Form Grid */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
}

/* Form Groups */
.form-group-climb {
    margin-bottom: 0;
}

.label-climb {
    display: block;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 10px;
    font-size: 0.95rem;
}

.input-wrapper {
    position: relative;
}

.input-climb {
    width: 100%;
    padding: 14px 45px 14px 15px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s;
    background: white;
}

.input-climb:focus {
    outline: none;
    border-color: var(--climb-orange);
    box-shadow: 0 0 0 4px rgba(255,107,53,0.1);
}

.input-climb.is-invalid {
    border-color: #dc3545;
}

.input-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1.2rem;
}

/* Textarea */
.textarea-wrapper {
    position: relative;
}

.textarea-climb {
    width: 100%;
    padding: 15px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s;
    resize: vertical;
    background: white;
}

.textarea-climb:focus {
    outline: none;
    border-color: var(--climb-orange);
    box-shadow: 0 0 0 4px rgba(255,107,53,0.1);
}

.char-counter {
    position: absolute;
    bottom: 10px;
    right: 15px;
    font-size: 0.8rem;
    color: #6c757d;
    background: white;
    padding: 2px 8px;
    border-radius: 5px;
}

/* Upload Zone */
.upload-zone {
    position: relative;
    border: 3px dashed #e9ecef;
    border-radius: 15px;
    padding: 40px;
    text-align: center;
    transition: all 0.3s;
    background: white;
}

.upload-zone:hover {
    border-color: var(--climb-orange);
    background: rgba(255,107,53,0.02);
}

.upload-zone.dragover {
    border-color: #28a745;
    background: rgba(40,167,69,0.05);
}

.input-file {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.upload-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, rgba(255,107,53,0.1), rgba(255,140,90,0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: var(--climb-orange);
}

.btn-upload {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-upload:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(255,107,53,0.4);
}

/* Preview Zone */
.preview-zone {
    position: relative;
}

.preview-zone img {
    max-width: 100%;
    max-height: 300px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.preview-overlay {
    position: absolute;
    top: 10px;
    right: 10px;
}

.btn-remove {
    background: #dc3545;
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-remove:hover {
    background: #c82333;
    transform: scale(1.1);
}

/* Helper Text */
.helper-text {
    display: block;
    margin-top: 8px;
    color: #6c757d;
    font-size: 0.85rem;
}

/* Error Message */
.error-message {
    display: block;
    margin-top: 8px;
    color: #dc3545;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Form Actions */
.form-actions {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding-top: 30px;
    border-top: 2px solid #e9ecef;
}

.btn-climb-secondary {
    padding: 14px 35px;
    border: 2px solid #6c757d;
    background: white;
    color: #6c757d;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
}

.btn-climb-secondary:hover {
    background: #6c757d;
    color: white;
    transform: translateY(-2px);
}

.btn-climb-primary {
    padding: 14px 40px;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(40,167,69,0.3);
}

.btn-climb-primary:hover {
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

.btn-climb-primary:hover .btn-shine {
    left: 100%;
}

/* Help Box */
.help-box {
    background: linear-gradient(135deg, rgba(0,123,255,0.1), rgba(0,86,179,0.05));
    border-left: 5px solid #007bff;
    padding: 20px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.help-icon {
    width: 50px;
    height: 50px;
    background: #007bff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

/* Animations */
@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}
</style>

<script>
// Character counter
document.getElementById('description').addEventListener('input', function() {
    document.getElementById('charCount').textContent = this.value.length;
});

// Image preview
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.querySelector('.upload-content').style.display = 'none';
            document.getElementById('previewZone').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

// Drag & Drop
const uploadZone = document.getElementById('uploadZone');

uploadZone.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('dragover');
});

uploadZone.addEventListener('dragleave', function() {
    this.classList.remove('dragover');
});

uploadZone.addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        document.getElementById('image').files = e.dataTransfer.files;
        const event = new Event('change');
        document.getElementById('image').dispatchEvent(event);
    }
});

// Remove image
function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('previewZone').style.display = 'none';
    document.querySelector('.upload-content').style.display = 'block';
}
</script>

@endsection