@extends('layouts.app')

@section('title', $viewData['title'])
@section('subtitle', 'Ordine Completato!')

@section('content')

<div class="success-container">
    <!-- Success Animation -->
    <div class="success-animation">
        <div class="success-checkmark">
            <div class="check-icon">
                <span class="icon-line line-tip"></span>
                <span class="icon-line line-long"></span>
                <div class="icon-circle"></div>
                <div class="icon-fix"></div>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    <div class="success-message">
        <h1>🎉 Ordine Completato con Successo!</h1>
        <p class="lead">Il tuo equipaggiamento è in arrivo!</p>
    </div>

    <!-- Order Details Card -->
    <div class="order-card">
        <div class="card-icon">
            <i class="bi bi-box-seam"></i>
        </div>
        <h4>Cosa Succede Ora?</h4>
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <h6>Conferma Ordine</h6>
                    <p>Riceverai una email di conferma a breve</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="bi bi-box"></i>
                </div>
                <div>
                    <h6>Preparazione</h6>
                    <p>Prepareremo il tuo ordine entro 24 ore</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="bi bi-truck"></i>
                </div>
                <div>
                    <h6>Spedizione</h6>
                    <p>Consegna prevista in 3-5 giorni lavorativi</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="bi bi-house-door"></i>
                </div>
                <div>
                    <h6>Consegna</h6>
                    <p>Il tuo equipaggiamento arriverà a casa!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="success-actions">
        <a href="{{ route('MyCatalog') }}" class="btn-primary-action">
            <i class="bi bi-shop me-2"></i>
            Continua lo Shopping
        </a>
        <a href="{{ route('Myindex') }}" class="btn-secondary-action">
            <i class="bi bi-house me-2"></i>
            Torna alla Home
        </a>
    </div>

    <!-- Celebration -->
    <div class="celebration-text">
        <p>🧗‍♂️ Preparati per la tua prossima avventura! 🏔️</p>
    </div>
</div>

<style>
.success-container {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
    padding: 40px 20px;
}

/* Success Animation */
.success-animation {
    margin-bottom: 40px;
}

.success-checkmark {
    width: 120px;
    height: 120px;
    margin: 0 auto;
    position: relative;
}

.check-icon {
    width: 120px;
    height: 120px;
    position: relative;
    border-radius: 50%;
    box-sizing: content-box;
    border: 4px solid #28a745;
}

.icon-circle {
    top: -4px;
    left: -4px;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background-color: #28a745;
    position: absolute;
    z-index: 10;
    opacity: 0;
    animation: fillCircle 0.4s ease-in-out 0.4s forwards, scaleCircle 0.3s ease-in-out 0.9s both;
}

.icon-line {
    height: 5px;
    background-color: white;
    display: block;
    border-radius: 2px;
    position: absolute;
    z-index: 10;
}

.icon-line.line-tip {
    top: 56px;
    left: 25px;
    width: 25px;
    transform: rotate(45deg);
    animation: animateTip 0.3s ease 0.9s forwards;
}

.icon-line.line-long {
    top: 50px;
    right: 13px;
    width: 47px;
    transform: rotate(-45deg);
    animation: animateLong 0.3s ease 1.1s forwards;
}

.icon-fix {
    top: 8px;
    width: 5px;
    left: 26px;
    z-index: 1;
    height: 85px;
    position: absolute;
    transform: rotate(-45deg);
    background-color: white;
}

@keyframes fillCircle {
    0%, 100% { opacity: 0; }
    100% { opacity: 1; }
}

@keyframes scaleCircle {
    0%, 100% { transform: scale(0); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

@keyframes animateTip {
    0%, 54% { width: 0; left: 1px; top: 19px; }
    70% { width: 50px; left: -8px; top: 37px; }
    84% { width: 17px; left: 21px; top: 48px; }
    100% { width: 25px; left: 14px; top: 45px; }
}

@keyframes animateLong {
    0%, 65% { width: 0; right: 46px; top: 54px; }
    84% { width: 55px; right: 0; top: 35px; }
    100% { width: 47px; right: 8px; top: 38px; }
}

/* Success Message */
.success-message {
    margin: 40px 0;
}

.success-message h1 {
    color: #28a745;
    font-weight: bold;
    margin-bottom: 15px;
    font-size: 2.5rem;
}

.success-message .lead {
    color: #6c757d;
    font-size: 1.2rem;
}

/* Order Card */
.order-card {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.1);
    margin: 40px 0;
}

.card-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 2rem;
    color: white;
}

.order-card h4 {
    color: #2c3e50;
    margin-bottom: 30px;
}

/* Timeline */
.timeline {
    text-align: left;
    max-width: 500px;
    margin: 0 auto;
}

.timeline-item {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
    align-items: flex-start;
}

.timeline-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, rgba(40,167,69,0.1), rgba(32,201,151,0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: #28a745;
    flex-shrink: 0;
}

.timeline-item h6 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-weight: 600;
}

.timeline-item p {
    margin: 0;
    color: #6c757d;
    font-size: 0.9rem;
}

/* Actions */
.success-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin: 40px 0;
}

.btn-primary-action {
    padding: 15px 40px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
    font-size: 1.1rem;
}

.btn-primary-action:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255,107,53,0.4);
    color: white;
}

.btn-secondary-action {
    padding: 15px 40px;
    border: 2px solid #6c757d;
    color: #6c757d;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-secondary-action:hover {
    background: #6c757d;
    color: white;
}

/* Celebration */
.celebration-text {
    margin-top: 40px;
    padding: 20px;
    background: linear-gradient(135deg, rgba(255,193,7,0.15), rgba(255,152,0,0.1));
    border-radius: 15px;
    border-left: 5px solid #ffc107;
}

.celebration-text p {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 600;
    color: #856404;
}

/* Responsive */
@media (max-width: 768px) {
    .success-actions {
        flex-direction: column;
    }
    
    .btn-primary-action,
    .btn-secondary-action {
        width: 100%;
    }
}
</style>

@endsection