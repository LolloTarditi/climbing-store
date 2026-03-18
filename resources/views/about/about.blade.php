@extends('layouts.app')

@section('title', $viewData['title'])
@section('subtitle', $viewData['subtitle'])

@section('content')

<!-- About Hero -->
<div class="about-hero">
    <div class="hero-content-about">
        <div class="hero-badge-about">
            <i class="bi bi-mountain me-2"></i>
            La Nostra Storia
        </div>
        <h1 class="hero-title-about">
            Passione per<br>
            <span class="gradient-text-about">l'Arrampicata</span>
        </h1>
        <p class="hero-description-about">
            Dal 2010 forniamo equipaggiamento di qualità premium ai climber di tutta Italia.<br>
            La nostra missione è rendere l'arrampicata sicura, accessibile e divertente per tutti.
        </p>
    </div>
    <div class="hero-stats-about">
        <div class="stat-box-about">
            <div class="stat-number-about">15+</div>
            <div class="stat-label-about">Anni di Esperienza</div>
        </div>
        <div class="stat-box-about">
            <div class="stat-number-about">10K+</div>
            <div class="stat-label-about">Clienti Soddisfatti</div>
        </div>
        <div class="stat-box-about">
            <div class="stat-number-about">50+</div>
            <div class="stat-label-about">Brand Partner</div>
        </div>
    </div>
</div>

<!-- Story Section -->
<div class="story-section">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4">
            <div class="story-image-container">
                <div class="story-image-main">
                    <img src="https://images.unsplash.com/photo-1522163182402-834f871fd851?w=800" alt="Climbing">
                    <div class="image-badge">
                        <i class="bi bi-award-fill"></i>
                        <span>Certificati CE/UIAA</span>
                    </div>
                </div>
                <div class="story-image-float">
                    <img src="https://images.unsplash.com/photo-1519904981063-b0cf448d479e?w=400" alt="Equipment">
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="story-content">
                <h2 class="section-title-about">
                    <span class="title-accent">🧗</span>
                    La Nostra Storia
                </h2>
                <p class="story-text">
                    Tutto è iniziato nel <strong>2010</strong>, quando un gruppo di appassionati climber ha deciso di creare 
                    uno store dedicato esclusivamente all'arrampicata. Stanchi di equipaggiamento scadente e servizio mediocre, 
                    abbiamo fondato Climbing Store con una missione chiara: <strong>offrire solo il meglio</strong>.
                </p>
                <p class="story-text">
                    Oggi siamo il <strong>punto di riferimento #1 in Italia</strong> per climber professionisti e appassionati. 
                    Ogni prodotto nel nostro catalogo è testato personalmente dal nostro team e certificato secondo 
                    gli standard internazionali più rigorosi.
                </p>
                <div class="story-features">
                    <div class="feature-item-about">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Prodotti testati da professionisti</span>
                    </div>
                    <div class="feature-item-about">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Certificazioni internazionali</span>
                    </div>
                    <div class="feature-item-about">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Garanzia totale 2 anni</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Values Section -->
<div class="values-section">
    <div class="section-header-about">
        <h2>I Nostri Valori</h2>
        <p>Ciò in cui crediamo e che guida ogni nostra scelta</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="value-card">
                <div class="value-icon icon-safety">
                    <i class="bi bi-shield-fill-check"></i>
                </div>
                <h5>Sicurezza Prima di Tutto</h5>
                <p>La tua incolumità è la nostra priorità assoluta. Zero compromessi sulla qualità.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="value-card">
                <div class="value-icon icon-passion">
                    <i class="bi bi-heart-fill"></i>
                </div>
                <h5>Passione Autentica</h5>
                <p>Siamo climber come te. Capiamo le tue esigenze perché le viviamo ogni giorno.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="value-card">
                <div class="value-icon icon-quality">
                    <i class="bi bi-star-fill"></i>
                </div>
                <h5>Qualità Premium</h5>
                <p>Solo i migliori brand internazionali. Nessun prodotto entra nel nostro catalogo senza essere testato.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="value-card">
                <div class="value-icon icon-support">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h5>Supporto Esperto</h5>
                <p>Team di climber professionisti pronti ad aiutarti nella scelta giusta.</p>
            </div>
        </div>
    </div>
</div>

<!-- Team Section -->
<div class="team-section">
    <div class="section-header-about">
        <h2>Il Nostro Team</h2>
        <p>Climber professionisti al tuo servizio</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="team-card">
                <div class="team-avatar">
                    <img src="https://ui-avatars.com/api/?name=Marco+Rossi&size=200&background=ff6b35&color=fff&bold=true" alt="Marco Rossi">
                    <div class="team-social">
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <h5>Marco Rossi</h5>
                <span class="team-role">Founder & CEO</span>
                <p>15 anni di esperienza in arrampicata sportiva e alpinismo.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="team-card">
                <div class="team-avatar">
                    <img src="https://ui-avatars.com/api/?name=Laura+Bianchi&size=200&background=28a745&color=fff&bold=true" alt="Laura Bianchi">
                    <div class="team-social">
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <h5>Laura Bianchi</h5>
                <span class="team-role">Head of Quality</span>
                <p>Certificata UIAA, testa personalmente ogni prodotto.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="team-card">
                <div class="team-avatar">
                    <img src="https://ui-avatars.com/api/?name=Andrea+Verdi&size=200&background=007bff&color=fff&bold=true" alt="Andrea Verdi">
                    <div class="team-social">
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <h5>Andrea Verdi</h5>
                <span class="team-role">Customer Success</span>
                <p>Esperto in boulder e lead climbing, qui per consigliarti.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="team-card">
                <div class="team-avatar">
                    <img src="https://ui-avatars.com/api/?name=Sofia+Neri&size=200&background=6f42c1&color=fff&bold=true" alt="Sofia Neri">
                    <div class="team-social">
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <h5>Sofia Neri</h5>
                <span class="team-role">Marketing Lead</span>
                <p>Appassionata di trad climbing e vie multipitch.</p>
            </div>
        </div>
    </div>
</div>

<!-- Timeline Section -->
<div class="timeline-section">
    <div class="section-header-about">
        <h2>Il Nostro Viaggio</h2>
        <p>I momenti che ci hanno portato qui</p>
    </div>
    <div class="timeline">
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-year">2010</div>
                <h5>🎉 Fondazione</h5>
                <p>Nasce Climbing Store con un piccolo negozio a Milano e una grande passione.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-year">2013</div>
                <h5>🌐 Espansione Online</h5>
                <p>Lanciamo l'e-commerce e raggiungiamo climber in tutta Italia.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-year">2017</div>
                <h5>🏆 Certificazione UIAA</h5>
                <p>Diventiamo rivenditori ufficiali certificati dei principali brand internazionali.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-year">2020</div>
                <h5>📦 10.000 Ordini</h5>
                <p>Superiamo i 10.000 clienti soddisfatti. Un traguardo incredibile!</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-year">2025</div>
                <h5>🚀 Leader di Mercato</h5>
                <p>Siamo il punto di riferimento #1 per l'arrampicata in Italia.</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="cta-about">
    <div class="cta-content-about">
        <h2>Pronto a Unirti alla Community?</h2>
        <p>Migliaia di climber si fidano di noi ogni giorno. Fai parte anche tu della famiglia!</p>
        <div class="cta-buttons-about">
            <a href="{{ route('MyCatalog') }}" class="btn-cta-primary">
                <i class="bi bi-shop me-2"></i>
                Esplora il Catalogo
            </a>
            <a href="mailto:info@climbingstore.com" class="btn-cta-secondary">
                <i class="bi bi-envelope me-2"></i>
                Contattaci
            </a>
        </div>
    </div>
</div>

<style>
/* About Hero */
.about-hero {
    background: linear-gradient(135deg, rgba(255,107,53,0.1), rgba(255,140,90,0.05));
    padding: 80px 0;
    border-radius: 30px;
    margin-bottom: 80px;
}

.hero-content-about {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 50px;
}

.hero-badge-about {
    display: inline-block;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    padding: 10px 25px;
    border-radius: 25px;
    font-weight: 600;
    margin-bottom: 25px;
}

.hero-title-about {
    font-size: 4rem;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 25px;
    color: #2c3e50;
}

.gradient-text-about {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-description-about {
    font-size: 1.2rem;
    color: #6c757d;
    line-height: 1.8;
}

.hero-stats-about {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
}

.stat-box-about {
    background: white;
    padding: 30px 40px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    text-align: center;
    transition: all 0.3s;
}

.stat-box-about:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.stat-number-about {
    font-size: 3rem;
    font-weight: 900;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-label-about {
    color: #6c757d;
    font-weight: 600;
    margin-top: 8px;
}

/* Story Section */
.story-section {
    margin: 80px 0;
}

.story-image-container {
    position: relative;
}

.story-image-main {
    position: relative;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.story-image-main img {
    width: 100%;
    display: block;
}

.image-badge {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: white;
    padding: 12px 20px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

.image-badge i {
    color: #ffc107;
    font-size: 1.5rem;
}

.story-image-float {
    position: absolute;
    bottom: -30px;
    right: -30px;
    width: 250px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    border: 5px solid white;
}

.story-image-float img {
    width: 100%;
    display: block;
}

.section-title-about {
    font-size: 2.5rem;
    font-weight: 900;
    color: #2c3e50;
    margin-bottom: 25px;
}

.title-accent {
    font-size: 3rem;
    margin-right: 10px;
}

.story-text {
    font-size: 1.1rem;
    color: #6c757d;
    line-height: 1.8;
    margin-bottom: 20px;
}

.story-features {
    margin-top: 30px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.feature-item-about {
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 600;
    color: #2c3e50;
}

.feature-item-about i {
    color: #28a745;
    font-size: 1.3rem;
}

/* Values Section */
.values-section {
    margin: 120px 0;
    padding: 80px 0;
    background: linear-gradient(135deg, rgba(0,123,255,0.05), rgba(0,86,179,0.02));
    border-radius: 30px;
}

.section-header-about {
    text-align: center;
    margin-bottom: 60px;
}

.section-header-about h2 {
    font-size: 2.5rem;
    font-weight: 900;
    color: #2c3e50;
    margin-bottom: 15px;
}

.section-header-about p {
    font-size: 1.1rem;
    color: #6c757d;
}

.value-card {
    background: white;
    padding: 40px 30px;
    border-radius: 25px;
    text-align: center;
    height: 100%;
    transition: all 0.3s;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.value-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.value-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 25px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
}

.icon-safety { background: linear-gradient(135deg, #28a745, #20c997); }
.icon-passion { background: linear-gradient(135deg, #dc3545, #c82333); }
.icon-quality { background: linear-gradient(135deg, #ffc107, #ff9800); }
.icon-support { background: linear-gradient(135deg, #007bff, #0056b3); }

.value-card h5 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 15px;
}

.value-card p {
    color: #6c757d;
    margin: 0;
    line-height: 1.7;
}

/* Team Section */
.team-section {
    margin: 80px 0;
}

.team-card {
    background: white;
    padding: 30px;
    border-radius: 25px;
    text-align: center;
    transition: all 0.3s;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    height: 100%;
}

.team-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.team-avatar {
    position: relative;
    width: 150px;
    height: 150px;
    margin: 0 auto 20px;
}

.team-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 5px solid #f8f9fa;
}

.team-social {
    position: absolute;
    bottom: 0;
    right: 0;
    display: flex;
    gap: 5px;
}

.team-social a {
    width: 35px;
    height: 35px;
    background: var(--climb-orange);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.team-social a:hover {
    background: #ff8c5a;
    transform: scale(1.1);
}

.team-card h5 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 5px;
}

.team-role {
    color: var(--climb-orange);
    font-weight: 600;
    font-size: 0.9rem;
    display: block;
    margin-bottom: 15px;
}

.team-card p {
    color: #6c757d;
    margin: 0;
    font-size: 0.95rem;
}

/* Timeline Section */
.timeline-section {
    margin: 80px 0;
}

.timeline {
    max-width: 800px;
    margin: 0 auto;
    position: relative;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 30px;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(to bottom, var(--climb-orange), #ff8c5a);
}

.timeline-item {
    position: relative;
    padding-left: 80px;
    margin-bottom: 50px;
}

.timeline-dot {
    position: absolute;
    left: 20px;
    top: 0;
    width: 23px;
    height: 23px;
    background: var(--climb-orange);
    border-radius: 50%;
    border: 5px solid white;
    box-shadow: 0 0 0 3px var(--climb-orange);
}

.timeline-content {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s;
}

.timeline-content:hover {
    transform: translateX(10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.timeline-year {
    display: inline-block;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    padding: 5px 15px;
    border-radius: 15px;
    font-weight: bold;
    margin-bottom: 10px;
}

.timeline-content h5 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 10px;
}

.timeline-content p {
    color: #6c757d;
    margin: 0;
}

/* CTA About */
.cta-about {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border-radius: 30px;
    padding: 80px 60px;
    text-align: center;
    margin: 80px 0;
    position: relative;
    overflow: hidden;
}

.cta-about::before {
    content: '🏔️';
    position: absolute;
    font-size: 300px;
    opacity: 0.1;
    right: -50px;
    bottom: -50px;
}

.cta-content-about {
    position: relative;
    z-index: 2;
}

.cta-content-about h2 {
    font-size: 3rem;
    color: white;
    font-weight: 900;
    margin-bottom: 15px;
}

.cta-content-about p {
    font-size: 1.2rem;
    color: rgba(255,255,255,0.9);
    margin-bottom: 35px;
}

.cta-buttons-about {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-cta-primary {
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

.btn-cta-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    color: var(--climb-orange);
}

.btn-cta-secondary {
    padding: 16px 35px;
    background: transparent;
    color: white;
    border: 2px solid white;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    font-size: 1.1rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
}

.btn-cta-secondary:hover {
    background: white;
    color: var(--climb-orange);
}

/* Responsive */
@media (max-width: 991px) {
    .hero-title-about {
        font-size: 3rem;
    }
    
    .story-image-float {
        position: static;
        width: 100%;
        margin-top: 20px;
    }
}

@media (max-width: 768px) {
    .hero-stats-about {
        flex-direction: column;
    }
    
    .timeline::before {
        left: 15px;
    }
    
    .timeline-item {
        padding-left: 60px;
    }
    
    .timeline-dot {
        left: 5px;
    }
}
</style>

@endsection