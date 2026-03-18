@extends('layouts.admin')

@section('title', $viewData['title'])

@section('content')

<!-- Hero Welcome Section -->
<div class="welcome-hero mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="climb-title mb-2">
                <i class="bi bi-sunrise climb-icon-pulse"></i>
                Benvenuto nella Base Camp
            </h2>
            <p class="text-muted mb-0">
                <i class="bi bi-geo-alt-fill text-danger"></i>
                Gestisci il tuo equipaggiamento da qui - La vetta è vicina!
            </p>
        </div>
        <div class="col-md-4 text-end">
            <div class="climb-badge-container">
                <div class="climb-badge">
                    <i class="bi bi-trophy-fill"></i>
                    <span>Admin Level</span>
                    <strong>PRO CLIMBER</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card stat-orange">
            <div class="stat-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-content">
                <h3>{{ \App\Models\Product::count() }}</h3>
                <p>Prodotti Attivi</p>
            </div>
            <div class="stat-wave"></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-blue">
            <div class="stat-icon">
                <i class="bi bi-cart-check"></i>
            </div>
            <div class="stat-content">
                <h3>0</h3>
                <p>Ordini Oggi</p>
            </div>
            <div class="stat-wave"></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-green">
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-content">
                <h3>0</h3>
                <p>Clienti Totali</p>
            </div>
            <div class="stat-wave"></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-purple">
            <div class="stat-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div class="stat-content">
                <h3>€0</h3>
                <p>Vendite Mese</p>
            </div>
            <div class="stat-wave"></div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-md-12 mb-4">
        <h4 class="section-title">
            <span class="climb-accent-bar"></span>
            Azioni Rapide
        </h4>
    </div>

    <!-- Gestione Prodotti Card -->
    <div class="col-md-6 mb-4">
        <div class="action-card card-climb-left">
            <div class="action-card-header">
                <div class="action-icon-box icon-orange">
                    <i class="bi bi-boxes"></i>
                </div>
                <div>
                    <h5 class="mb-1">Gestione Prodotti</h5>
                    <small class="text-muted">Visualizza, modifica ed elimina prodotti</small>
                </div>
            </div>
            <div class="action-card-body">
                <div class="features-list mb-3">
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span>Visualizza catalogo completo</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span>Modifica info e prezzi</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span>Gestione immagini prodotti</span>
                    </div>
                </div>
                <a href="{{ route('MyAdminProducts') }}" class="btn-climb btn-climb-orange">
                    <i class="bi bi-box-seam me-2"></i>
                    Vai ai Prodotti
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="climb-pattern climb-pattern-1"></div>
        </div>
    </div>
    
    <!-- Nuovo Prodotto Card -->
    <div class="col-md-6 mb-4">
        <div class="action-card card-climb-right">
            <div class="action-card-header">
                <div class="action-icon-box icon-green">
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div>
                    <h5 class="mb-1">Aggiungi Equipaggiamento</h5>
                    <small class="text-muted">Carica nuovi prodotti nel catalogo</small>
                </div>
            </div>
            <div class="action-card-body">
                <div class="features-list mb-3">
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span>Upload rapido con immagini</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span>Prezzi e descrizioni dettagliate</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span>Pubblicazione immediata</span>
                    </div>
                </div>
                <a href="{{ route('admin.products.create') }}" class="btn-climb btn-climb-green">
                    <i class="bi bi-plus-circle me-2"></i>
                    Crea Prodotto
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="climb-pattern climb-pattern-2"></div>
        </div>
    </div>
</div>

<!-- Tips Section -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="tips-banner">
            <div class="tips-icon">
                <i class="bi bi-lightbulb-fill"></i>
            </div>
            <div class="tips-content">
                <h6 class="mb-1">💡 Suggerimento del giorno</h6>
                <p class="mb-0">
                    Aggiungi descrizioni dettagliate e immagini di alta qualità per aumentare le vendite del 40%! 
                    <a href="#" class="tips-link">Scopri di più</a>
                </p>
            </div>
        </div>
    </div>
</div>

<style>
/* Welcome Hero */
.welcome-hero {
    background: linear-gradient(135deg, rgba(255,107,53,0.1) 0%, rgba(255,140,90,0.05) 100%);
    padding: 25px;
    border-radius: 15px;
    border-left: 5px solid var(--climb-orange);
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.climb-title {
    color: #2c3e50;
    font-weight: bold;
    font-size: 1.8rem;
}

.climb-icon-pulse {
    color: var(--climb-orange);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.8; }
}

.climb-badge-container {
    display: flex;
    justify-content: flex-end;
}

.climb-badge {
    background: linear-gradient(135deg, #2c3e50, #34495e);
    color: white;
    padding: 15px 25px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    border-top: 3px solid var(--climb-orange);
}

.climb-badge i {
    font-size: 1.5rem;
    color: var(--climb-orange);
    display: block;
}

.climb-badge span {
    display: block;
    font-size: 0.7rem;
    opacity: 0.8;
    margin: 5px 0;
}

.climb-badge strong {
    display: block;
    font-size: 0.9rem;
    letter-spacing: 1px;
}

/* Stats Cards */
.stat-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: all 0.3s;
    border: none;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    margin-bottom: 15px;
    position: relative;
    z-index: 2;
}

.stat-orange .stat-icon { background: rgba(255,107,53,0.15); color: var(--climb-orange); }
.stat-blue .stat-icon { background: rgba(0,123,255,0.15); color: #007bff; }
.stat-green .stat-icon { background: rgba(40,167,69,0.15); color: #28a745; }
.stat-purple .stat-icon { background: rgba(111,66,193,0.15); color: #6f42c1; }

.stat-content h3 {
    font-size: 2.2rem;
    font-weight: bold;
    margin: 0;
    color: #2c3e50;
}

.stat-content p {
    color: #6c757d;
    margin: 5px 0 0 0;
    font-size: 0.9rem;
}

.stat-wave {
    position: absolute;
    bottom: -20px;
    right: -20px;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    opacity: 0.1;
}

.stat-orange .stat-wave { background: var(--climb-orange); }
.stat-blue .stat-wave { background: #007bff; }
.stat-green .stat-wave { background: #28a745; }
.stat-purple .stat-wave { background: #6f42c1; }

/* Section Title */
.section-title {
    color: #2c3e50;
    font-weight: bold;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
}

.climb-accent-bar {
    width: 5px;
    height: 25px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    margin-right: 12px;
    border-radius: 3px;
}

/* Action Cards */
.action-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: all 0.3s;
    position: relative;
    border: none;
}

.action-card:hover {
    transform: translateY(-10px) rotate(-1deg);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.card-climb-left:hover { transform: translateY(-10px) rotate(-2deg); }
.card-climb-right:hover { transform: translateY(-10px) rotate(2deg); }

.action-card-header {
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 15px;
    border-bottom: 2px solid #f0f0f0;
    position: relative;
    z-index: 2;
}

.action-icon-box {
    width: 70px;
    height: 70px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.icon-orange {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
}

.icon-green {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
}

.action-card-body {
    padding: 25px;
    position: relative;
    z-index: 2;
}

.features-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #6c757d;
    font-size: 0.9rem;
}

.feature-item i {
    font-size: 1.1rem;
}

/* Climb Buttons */
.btn-climb {
    display: inline-block;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: bold;
    text-decoration: none;
    transition: all 0.3s;
    border: none;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.9rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.btn-climb-orange {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
}

.btn-climb-orange:hover {
    background: linear-gradient(135deg, #ff8c5a, var(--climb-orange));
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255,107,53,0.4);
    color: white;
}

.btn-climb-green {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
}

.btn-climb-green:hover {
    background: linear-gradient(135deg, #20c997, #28a745);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40,167,69,0.4);
    color: white;
}

/* Climb Pattern Decoration */
.climb-pattern {
    position: absolute;
    font-size: 120px;
    opacity: 0.03;
    z-index: 1;
}

.climb-pattern-1 {
    content: "🧗";
    bottom: -20px;
    right: -20px;
    transform: rotate(15deg);
}

.climb-pattern-2 {
    content: "⛰️";
    bottom: -20px;
    right: -20px;
    transform: rotate(-15deg);
}

.climb-pattern-1::before { content: "🧗"; }
.climb-pattern-2::before { content: "⛰️"; }

/* Tips Banner */
.tips-banner {
    background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%);
    border-left: 5px solid #ffc107;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 3px 12px rgba(255,193,7,0.2);
}

.tips-icon {
    width: 50px;
    height: 50px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #ffc107;
    flex-shrink: 0;
}

.tips-content h6 {
    color: #856404;
    font-weight: bold;
    margin: 0;
}

.tips-content p {
    color: #856404;
    margin: 0;
}

.tips-link {
    color: #856404;
    font-weight: bold;
    text-decoration: underline;
}

.tips-link:hover {
    color: #533f03;
}
</style>

@endsection