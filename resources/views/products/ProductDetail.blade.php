@extends('layouts.app')
@section('title', $viewData['title'])
@section('subtitle', $viewData['subtitle'])
@section('content')

<div class="product-detail-container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb-custom">
            <li class="breadcrumb-item"><a href="{{ route('Myindex') }}"><i class="bi bi-house-door"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('MyCatalog') }}">Catalogo</a></li>
            <li class="breadcrumb-item active">{{ $viewData['product']['name'] }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Colonna Immagine -->
        <div class="col-lg-6">
            <div class="product-image-section">
                <div class="main-image-container">
    @php
        $imagePath = 'images/products/' . $viewData['product']['img'];
        $imageExists = $viewData['product']['img'] && file_exists(public_path($imagePath));
    @endphp
    
    @if($imageExists)
        <img src="{{ asset($imagePath) }}" 
             alt="{{ $viewData['product']['name'] }}" 
             class="main-product-image">
    @else
        <img src="https://placehold.co/600x600/ff6b35/ffffff?text={{ urlencode($viewData['product']['name']) }}" 
             alt="{{ $viewData['product']['name'] }}" 
             class="main-product-image">
    @endif
                    
                    <!-- Badge Disponibilità -->
                    @if($viewData['product']['qta'] > 0)
                        <div class="stock-badge stock-available">
                            <i class="bi bi-check-circle-fill"></i> Disponibile
                        </div>
                    @else
                        <div class="stock-badge stock-unavailable">
                            <i class="bi bi-x-circle-fill"></i> Esaurito
                        </div>
                    @endif
                </div>

                <!-- Info Spedizione -->
                <div class="shipping-info">
                    <div class="shipping-item">
                        <i class="bi bi-truck"></i>
                        <div>
                            <strong>Spedizione Veloce</strong>
                            <p>Consegna in 24-48h</p>
                        </div>
                    </div>
                    <div class="shipping-item">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <strong>Garanzia 2 Anni</strong>
                            <p>Certificazione UIAA</p>
                        </div>
                    </div>
                    <div class="shipping-item">
                        <i class="bi bi-arrow-repeat"></i>
                        <div>
                            <strong>Reso Facile</strong>
                            <p>30 giorni per restituire</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonna Info Prodotto -->
        <div class="col-lg-6">
            <div class="product-info-section">
                <!-- Nome Prodotto -->
                <h1 class="product-title">{{ $viewData['product']['name'] }}</h1>

                <!-- Rating -->
                <div class="product-rating">
                    <div class="stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                    </div>
                    <span class="rating-text">4.5/5 (124 recensioni)</span>
                </div>

                <!-- Prezzo -->
                <div class="price-section">
                    <div class="current-price">€{{ number_format($viewData['product']['price'], 2, ',', '.') }}</div>
                    <div class="price-info">
                        <i class="bi bi-info-circle"></i> IVA inclusa
                    </div>
                </div>

                <!-- Disponibilità -->
                <div class="availability-section">
                    @if($viewData['product']['qta'] > 0)
                        <div class="availability-good">
                            <i class="bi bi-check-circle-fill"></i>
                            <span><strong>Disponibile</strong> - {{ $viewData['product']['qta'] }} pezzi in stock</span>
                        </div>
                    @else
                        <div class="availability-bad">
                            <i class="bi bi-x-circle-fill"></i>
                            <span>Prodotto esaurito</span>
                        </div>
                    @endif
                </div>

                <!-- Descrizione -->
                <div class="description-section">
                    <h3><i class="bi bi-info-circle me-2"></i>Descrizione</h3>
                    <p>{{ $viewData['product']['description'] }}</p>
                </div>

                <!-- Features -->
                <div class="features-section">
                    <h3><i class="bi bi-stars me-2"></i>Caratteristiche</h3>
                    <ul class="features-list">
                        <li><i class="bi bi-check-lg"></i> Certificazione UIAA/CE</li>
                        <li><i class="bi bi-check-lg"></i> Materiali premium</li>
                        <li><i class="bi bi-check-lg"></i> Garanzia 2 anni</li>
                        <li><i class="bi bi-check-lg"></i> Spedizione gratuita sopra €50</li>
                    </ul>
                </div>

                                <!-- Aggiungi al Carrello -->
                @if($viewData['product']['qta'] > 0)
                    <form method="POST" action="{{ route('cart.add', $viewData['product']['id']) }}" class="add-to-cart-form">
                        @csrf
                        
                        <div class="quantity-selector">
                            <label>Quantità:</label>
                            <div class="quantity-controls">
                                <button type="button" class="qty-btn" onclick="decreaseQty()">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $viewData['product']['qta'] }}" readonly>
                                <button type="button" class="qty-btn" onclick="increaseQty()">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-add-to-cart">
                            <i class="bi bi-cart-plus"></i>
                            Aggiungi al Carrello
                        </button>
                    </form>
                @else
                    <div class="notify-section">
                        <button class="btn-notify" disabled>
                            <i class="bi bi-bell"></i>
                            Prodotto Esaurito
                        </button>
                    </div>
                @endif

                <!-- Pagamento Sicuro -->
                <div class="payment-badges">
                    <p class="mb-2"><i class="bi bi-lock-fill me-2"></i>Pagamento Sicuro</p>
                    <div class="payment-icons">
                        <span class="badge-payment"><i class="bi bi-credit-card"></i> Visa</span>
                        <span class="badge-payment"><i class="bi bi-credit-card-2-front"></i> Mastercard</span>
                        <span class="badge-payment"><i class="bi bi-paypal"></i> PayPal</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sezione Extra Info -->
    <div class="extra-info-section">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon icon-orange">
                        <i class="bi bi-shield-fill-check"></i>
                    </div>
                    <h4>Certificato & Sicuro</h4>
                    <p>Tutti i nostri prodotti sono certificati secondo gli standard UIAA e CE per garantire la massima sicurezza.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon icon-green">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h4>Supporto Esperto</h4>
                    <p>Il nostro team di climber professionisti è disponibile per consigliarti il prodotto giusto.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon icon-blue">
                        <i class="bi bi-truck-front-fill"></i>
                    </div>
                    <h4>Consegna Rapida</h4>
                    <p>Spedizione gratuita per ordini sopra €50. Ricevi il tuo ordine in 24-48 ore.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Container */
.product-detail-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 40px 20px;
}

/* Breadcrumb */
.breadcrumb-custom {
    display: flex;
    gap: 10px;
    list-style: none;
    padding: 15px 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin: 0;
}

.breadcrumb-item {
    display: flex;
    align-items: center;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    margin: 0 8px;
    color: #6c757d;
}

.breadcrumb-item a {
    color: var(--climb-orange);
    text-decoration: none;
    transition: all 0.3s;
}

.breadcrumb-item a:hover {
    color: #ff8c5a;
}

.breadcrumb-item.active {
    color: #6c757d;
}

/* Immagine Prodotto */
.product-image-section {
    position: sticky;
    top: 100px;
}

.main-image-container {
    position: relative;
    background: white;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.main-product-image {
    width: 100%;
    height: auto;
    display: block;
}

.stock-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.stock-available {
    background: #28a745;
    color: white;
}

.stock-unavailable {
    background: #dc3545;
    color: white;
}

/* Shipping Info */
.shipping-info {
    background: white;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.shipping-item {
    display: flex;
    align-items: center;
    gap: 15px;
}

.shipping-item i {
    font-size: 2rem;
    color: var(--climb-orange);
}

.shipping-item strong {
    display: block;
    color: #2c3e50;
    margin-bottom: 3px;
}

.shipping-item p {
    margin: 0;
    color: #6c757d;
    font-size: 0.9rem;
}

/* Info Prodotto */
.product-info-section {
    background: white;
    padding: 40px;
    border-radius: 25px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}

.product-title {
    font-size: 2.5rem;
    font-weight: 900;
    color: #2c3e50;
    margin-bottom: 20px;
    line-height: 1.2;
}

/* Rating */
.product-rating {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    padding-bottom: 25px;
    border-bottom: 2px solid #f0f0f0;
}

.stars {
    color: #ffc107;
    font-size: 1.2rem;
}

.rating-text {
    color: #6c757d;
    font-weight: 600;
}

/* Prezzo */
.price-section {
    margin-bottom: 25px;
    padding-bottom: 25px;
    border-bottom: 2px solid #f0f0f0;
}

.current-price {
    font-size: 3rem;
    font-weight: 900;
    color: #28a745;
    margin-bottom: 8px;
}

.price-info {
    color: #6c757d;
    font-size: 0.9rem;
}

/* Disponibilità */
.availability-section {
    margin-bottom: 30px;
}

.availability-good, .availability-bad {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px 20px;
    border-radius: 15px;
    font-weight: 600;
}

.availability-good {
    background: rgba(40,167,69,0.1);
    color: #28a745;
    border: 2px solid #28a745;
}

.availability-bad {
    background: rgba(220,53,69,0.1);
    color: #dc3545;
    border: 2px solid #dc3545;
}

/* Descrizione */
.description-section, .features-section {
    margin-bottom: 30px;
}

.description-section h3, .features-section h3 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
}

.description-section p {
    color: #6c757d;
    line-height: 1.8;
    font-size: 1.05rem;
}

/* Features List */
.features-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.features-list li {
    padding: 10px 0;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 500;
}

.features-list i {
    color: #28a745;
    font-size: 1.2rem;
}

/* Quantity Selector */
.add-to-cart-form {
    margin-top: 30px;
}

.quantity-selector {
    margin-bottom: 20px;
}

.quantity-selector label {
    display: block;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 10px;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 0;
    width: fit-content;
    border: 2px solid #e9ecef;
    border-radius: 15px;
    overflow: hidden;
}

.qty-btn {
    width: 45px;
    height: 45px;
    border: none;
    background: #f8f9fa;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    color: #2c3e50;
    font-size: 1.2rem;
}

.qty-btn:hover {
    background: var(--climb-orange);
    color: white;
}

.quantity-controls input {
    width: 70px;
    height: 45px;
    border: none;
    text-align: center;
    font-weight: 700;
    font-size: 1.1rem;
    color: #2c3e50;
}

/* Bottone Aggiungi */
.btn-add-to-cart {
    width: 100%;
    padding: 18px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border: none;
    border-radius: 15px;
    font-size: 1.2rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    box-shadow: 0 8px 25px rgba(255,107,53,0.3);
}

.btn-add-to-cart:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(255,107,53,0.5);
}

.btn-notify {
    width: 100%;
    padding: 18px;
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 15px;
    font-size: 1.2rem;
    font-weight: 700;
    cursor: not-allowed;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

/* Pagamento */
.payment-badges {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 2px solid #f0f0f0;
}

.payment-badges p {
    color: #2c3e50;
    font-weight: 600;
}

.payment-icons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.badge-payment {
    padding: 8px 15px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: 600;
    color: #2c3e50;
}

/* Extra Info Section */
.extra-info-section {
    margin-top: 60px;
}

.info-card {
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    text-align: center;
    height: 100%;
    transition: all 0.3s;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.info-icon {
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

.info-card h4 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 12px;
}

.info-card p {
    color: #6c757d;
    margin: 0;
    line-height: 1.7;
}

/* Responsive */
@media (max-width: 991px) {
    .product-image-section {
        position: static;
    }
    
    .product-title {
        font-size: 2rem;
    }
    
    .current-price {
        font-size: 2.5rem;
    }
}
</style>

<script>
function increaseQty() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.getAttribute('max'));
    const current = parseInt(input.value);
    
    if (current < max) {
        input.value = current + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('quantity');
    const current = parseInt(input.value);
    
    if (current > 1) {
        input.value = current - 1;
    }
}
</script>

@endsection