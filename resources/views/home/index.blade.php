@extends('layouts.app')

@section('title', $viewData['title'])
@section('subtitle', $viewData['subtitle'])

@section('content')

{{-- Alert Errori/Successo --}}
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 15px; border-left: 5px solid #dc3545;">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>{{ session('error') }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 15px; border-left: 5px solid #28a745;">
    <i class="bi bi-check-circle-fill me-2"></i>
    <strong>{{ session('success') }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Hero Section PAZZESCA -->
<div class="hero-section">
    <div class="hero-content">
        <div class="hero-badge">
            <i class="bi bi-star-fill me-2"></i>
            #1 Store di Arrampicata in Italia
        </div>
        <h1 class="hero-title">
            Conquista Nuove<br>
            <span class="gradient-text">Vette</span>
        </h1>
        <p class="hero-description">
            L'equipaggiamento professionale che cercavi.<br>
            Qualità certificata, prezzi imbattibili, consegna rapida.
        </p>
        <div class="hero-buttons">
            <a href="{{ route('MyCatalog') }}" class="btn-hero-primary">
                <i class="bi bi-shop me-2"></i>
                Scopri il Catalogo
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
            <a href="{{ route('MyAbout') }}" class="btn-hero-secondary">
                <i class="bi bi-info-circle me-2"></i>
                Chi Siamo
            </a>
        </div>
        <div class="hero-stats">
            <div class="stat-item-hero">
                <strong>1000+</strong>
                <span>Prodotti</span>
            </div>
            <div class="stat-item-hero">
                <strong>5000+</strong>
                <span>Clienti Felici</span>
            </div>
            <div class="stat-item-hero">
                <strong>4.9/5</strong>
                <span>Rating</span>
            </div>
        </div>
    </div>
    <div class="hero-image">
        <div class="floating-card card-1">
            <i class="bi bi-shield-check"></i>
            <span>Garanzia 2 Anni</span>
        </div>
        <div class="floating-card card-2">
            <i class="bi bi-truck"></i>
            <span>Spedizione Gratis</span>
        </div>
        <div class="floating-card card-3">
            <i class="bi bi-award"></i>
            <span>Qualità Certificata</span>
        </div>
        <div class="climber-illustration">🧗‍♂️</div>
    </div>
</div>

<!-- Features Section -->
<div class="features-section">
    <div class="row g-4">
        <div class="col-md-3">
            <div class="feature-card">
                <div class="feature-icon icon-orange">
                    <i class="bi bi-truck-front"></i>
                </div>
                <h5>Spedizione Veloce</h5>
                <p>Consegna in 24-48h su tutto il territorio nazionale</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="feature-card">
                <div class="feature-icon icon-green">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h5>Garanzia Totale</h5>
                <p>2 anni di garanzia su tutti i prodotti certificati</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="feature-card">
                <div class="feature-icon icon-blue">
                    <i class="bi bi-headset"></i>
                </div>
                <h5>Supporto 24/7</h5>
                <p>Il nostro team è sempre disponibile per aiutarti</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="feature-card">
                <div class="feature-icon icon-purple">
                    <i class="bi bi-award-fill"></i>
                </div>
                <h5>Top Quality</h5>
                <p>Solo marchi premium selezionati da esperti</p>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="categories-section">
    <div class="section-header-home">
        <h2>Esplora le Categorie</h2>
        <p>Trova l'equipaggiamento perfetto per la tua avventura</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="category-card cat-1">
                <div class="category-overlay">
                    <div class="category-icon">🧗</div>
                    <h4>Imbracature</h4>
                    <p>Sicurezza e comfort</p>
                    <a href="{{ route('MyCatalog') }}" class="btn-category">
                        Scopri <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="category-card cat-2">
                <div class="category-overlay">
                    <div class="category-icon">⛰️</div>
                    <h4>Moschettoni</h4>
                    <p>Massima resistenza</p>
                    <a href="{{ route('MyCatalog') }}" class="btn-category">
                        Scopri <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="category-card cat-3">
                <div class="category-overlay">
                    <div class="category-icon">👟</div>
                    <h4>Scarpette</h4>
                    <p>Grip perfetto</p>
                    <a href="{{ route('MyCatalog') }}" class="btn-category">
                        Scopri <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="cta-section">
    <div class="cta-content">
        <div class="cta-badge">🎉 OFFERTA SPECIALE</div>
        <h2>Pronto per l'Avventura?</h2>
        <p>Iscriviti ora e ricevi il 15% di sconto sul primo ordine!</p>
        <div class="cta-buttons">
            @guest
                <a href="{{ route('register') }}" class="btn-cta-main">
                    <i class="bi bi-person-plus me-2"></i>
                    Registrati Gratis
                </a>
            @else
                <a href="{{ route('MyCatalog') }}" class="btn-cta-main">
                    <i class="bi bi-shop me-2"></i>
                    Inizia a Comprare
                </a>
            @endguest
            <a href="{{ route('MyCatalog') }}" class="btn-cta-outline">
                Esplora il Catalogo
            </a>
        </div>
    </div>
    <div class="cta-decoration">
        <div class="mountain-icon">🏔️</div>
    </div>
</div>

<!-- Trust Section -->
<div class="trust-section">
    <div class="section-header-home">
        <h2>Perché Scegliere Climbing Store?</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="trust-card">
                <div class="trust-number">01</div>
                <div class="trust-content">
                    <h5><i class="bi bi-star-fill me-2 text-warning"></i>Qualità Garantita</h5>
                    <p>Ogni prodotto è testato e certificato secondo gli standard europei CE e UIAA. La tua sicurezza è la nostra priorità.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="trust-card">
                <div class="trust-number">02</div>
                <div class="trust-content">
                    <h5><i class="bi bi-people-fill me-2 text-primary"></i>Team di Esperti</h5>
                    <p>Il nostro staff è composto da climber professionisti pronti a consigliarti il miglior equipaggiamento.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="trust-card">
                <div class="trust-number">03</div>
                <div class="trust-content">
                    <h5><i class="bi bi-lightning-fill me-2 text-danger"></i>Consegna Rapida</h5>
                    <p>Spedizione gratuita per ordini sopra i 50€. Ricevi il tuo equipaggiamento in 24-48 ore.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="trust-card">
                <div class="trust-number">04</div>
                <div class="trust-content">
                    <h5><i class="bi bi-arrow-repeat me-2 text-success"></i>Reso Facile</h5>
                    <p>Non sei soddisfatto? Hai 30 giorni per restituire il prodotto, rimborso completo garantito.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Hero Section */
.hero-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    margin: 60px 0;
    position: relative;
}

.hero-badge {
    display: inline-block;
    background: linear-gradient(135deg, rgba(255,193,7,0.2), rgba(255,152,0,0.1));
    color: #856404;
    padding: 8px 20px;
    border-radius: 25px;
    font-weight: 600;
    border: 2px solid #ffc107;
    margin-bottom: 20px;
    animation: pulse 2s infinite;
}

.hero-title {
    font-size: 4rem;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 25px;
    color: #2c3e50;
}

.gradient-text {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-description {
    font-size: 1.2rem;
    color: #6c757d;
    margin-bottom: 35px;
    line-height: 1.8;
}

.hero-buttons {
    display: flex;
    gap: 15px;
    margin-bottom: 40px;
}

.btn-hero-primary {
    padding: 16px 35px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    font-size: 1.1rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 8px 25px rgba(255,107,53,0.3);
}

.btn-hero-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(255,107,53,0.5);
    color: white;
}

.btn-hero-secondary {
    padding: 16px 35px;
    background: white;
    color: #2c3e50;
    border: 2px solid #e9ecef;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    font-size: 1.1rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
}

.btn-hero-secondary:hover {
    border-color: var(--climb-orange);
    color: var(--climb-orange);
}

.hero-stats {
    display: flex;
    gap: 40px;
}

.stat-item-hero strong {
    display: block;
    font-size: 2rem;
    color: var(--climb-orange);
    font-weight: bold;
}

.stat-item-hero span {
    color: #6c757d;
    font-size: 0.9rem;
}

/* Hero Image */
.hero-image {
    position: relative;
    height: 500px;
}

.climber-illustration {
    font-size: 300px;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    opacity: 0.15;
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translate(-50%, -50%) translateY(0); }
    50% { transform: translate(-50%, -50%) translateY(-20px); }
}

.floating-card {
    position: absolute;
    background: white;
    padding: 15px 25px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 600;
    animation: floatCard 3s ease-in-out infinite;
}

.floating-card i {
    font-size: 1.5rem;
    color: var(--climb-orange);
}

.card-1 {
    top: 10%;
    left: 0;
    animation-delay: 0s;
}

.card-2 {
    top: 45%;
    right: 0;
    animation-delay: 1s;
}

.card-3 {
    bottom: 10%;
    left: 10%;
    animation-delay: 2s;
}

@keyframes floatCard {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}

/* Features Section */
.features-section {
    margin: 80px 0;
}

.feature-card {
    background: white;
    padding: 35px;
    border-radius: 20px;
    text-align: center;
    transition: all 0.3s;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    height: 100%;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.feature-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
}

.icon-orange { background: linear-gradient(135deg, var(--climb-orange), #ff8c5a); }
.icon-green { background: linear-gradient(135deg, #28a745, #20c997); }
.icon-blue { background: linear-gradient(135deg, #007bff, #0056b3); }
.icon-purple { background: linear-gradient(135deg, #6f42c1, #8e54e9); }

.feature-card h5 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 12px;
}

.feature-card p {
    color: #6c757d;
    margin: 0;
}

/* Categories Section */
.categories-section {
    margin: 80px 0;
}

.section-header-home {
    text-align: center;
    margin-bottom: 50px;
}

.section-header-home h2 {
    font-size: 2.5rem;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 15px;
}

.section-header-home p {
    font-size: 1.1rem;
    color: #6c757d;
}

.category-card {
    height: 350px;
    border-radius: 25px;
    overflow: hidden;
    position: relative;
    cursor: pointer;
    transition: all 0.3s;
}

.category-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, transparent 50%, rgba(0,0,0,0.8));
    z-index: 1;
}

.cat-1 { background: linear-gradient(135deg, #ff6b35, #ff8c5a), url('https://images.unsplash.com/photo-1522163182402-834f871fd851?w=600') center/cover; }
.cat-2 { background: linear-gradient(135deg, #007bff, #0056b3), url('https://images.unsplash.com/photo-1519904981063-b0cf448d479e?w=600') center/cover; }
.cat-3 { background: linear-gradient(135deg, #28a745, #20c997), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600') center/cover; }

.category-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
}

.category-overlay {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 30px;
    color: white;
}

.category-icon {
    font-size: 4rem;
    margin-bottom: 15px;
}

.category-overlay h4 {
    font-size: 1.8rem;
    font-weight: bold;
    margin-bottom: 8px;
}

.category-overlay p {
    margin-bottom: 20px;
    opacity: 0.9;
}

.btn-category {
    align-self: flex-start;
    padding: 10px 25px;
    background: white;
    color: #2c3e50;
    border-radius: 20px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-category:hover {
    background: var(--climb-orange);
    color: white;
    transform: translateX(5px);
}

/* CTA Section */
.cta-section {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border-radius: 30px;
    padding: 80px 60px;
    margin: 80px 0;
    position: relative;
    overflow: hidden;
    display: grid;
    grid-template-columns: 2fr 1fr;
    align-items: center;
}

.cta-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    font-weight: 600;
    margin-bottom: 20px;
}

.cta-content h2 {
    font-size: 3rem;
    color: white;
    font-weight: 900;
    margin-bottom: 15px;
}

.cta-content p {
    font-size: 1.2rem;
    color: rgba(255,255,255,0.9);
    margin-bottom: 30px;
}

.cta-buttons {
    display: flex;
    gap: 15px;
}

.btn-cta-main {
    padding: 16px 35px;
    background: white;
    color: var(--climb-orange);
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    font-size: 1.1rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
}

.btn-cta-main:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    color: var(--climb-orange);
}

.btn-cta-outline {
    padding: 16px 35px;
    background: transparent;
    color: white;
    border: 2px solid white;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    font-size: 1.1rem;
    transition: all 0.3s;
}

.btn-cta-outline:hover {
    background: white;
    color: var(--climb-orange);
}

.mountain-icon {
    font-size: 250px;
    opacity: 0.1;
    animation: float 4s ease-in-out infinite;
}

/* Trust Section */
.trust-section {
    margin: 80px 0;
}

.trust-card {
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    display: flex;
    gap: 25px;
    align-items: flex-start;
    transition: all 0.3s;
    height: 100%;
}

.trust-card:hover {
    transform: translateX(10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.trust-number {
    font-size: 3rem;
    font-weight: 900;
    color: rgba(255,107,53,0.2);
    line-height: 1;
}

.trust-content h5 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 12px;
}

.trust-content p {
    color: #6c757d;
    margin: 0;
    line-height: 1.7;
}

/* Responsive */
@media (max-width: 991px) {
    .hero-section {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .hero-title {
        font-size: 3rem;
    }
    
    .hero-image {
        height: 300px;
    }
    
    .cta-section {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .cta-buttons {
        justify-content: center;
    }
    
    .mountain-icon {
        display: none;
    }
}

@media (max-width: 768px) {
    .hero-buttons {
        flex-direction: column;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 20px;
    }
}
</style>

@endsection