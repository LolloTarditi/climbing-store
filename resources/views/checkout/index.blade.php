@extends('layouts.app')

@section('title', $viewData['title'])
@section('subtitle', 'Completa il tuo Ordine')

@section('content')

<!-- Checkout Header -->
<div class="checkout-hero mb-4">
    <div class="container">
        <div class="checkout-steps">
            <div class="step completed">
                <div class="step-icon">
                    <i class="bi bi-cart-check"></i>
                </div>
                <span>Carrello</span>
            </div>
            <div class="step-line"></div>
            <div class="step active">
                <div class="step-icon">
                    <i class="bi bi-credit-card"></i>
                </div>
                <span>Pagamento</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <span>Conferma</span>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
        @csrf
        
        <div class="row">
            <!-- Form Section -->
            <div class="col-lg-8">
                <!-- Shipping Info -->
                <div class="checkout-section">
                    <div class="section-header">
                        <div class="section-icon bg-orange">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h4>Informazioni di Spedizione</h4>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">
                                <i class="bi bi-person me-2"></i>Nome Completo *
                            </label>
                            <input type="text" 
                                   class="form-control-climb @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope me-2"></i>Email *
                            </label>
                            <input type="email" 
                                   class="form-control-climb @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">
                                <i class="bi bi-geo-alt me-2"></i>Indirizzo *
                            </label>
                            <input type="text" 
                                   class="form-control-climb @error('address') is-invalid @enderror" 
                                   id="address" 
                                   name="address" 
                                   value="{{ old('address') }}" 
                                   required>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="city" class="form-label">
                                <i class="bi bi-building me-2"></i>Città *
                            </label>
                            <input type="text" 
                                   class="form-control-climb @error('city') is-invalid @enderror" 
                                   id="city" 
                                   name="city" 
                                   value="{{ old('city') }}" 
                                   required>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="zip" class="form-label">
                                <i class="bi bi-mailbox me-2"></i>CAP *
                            </label>
                            <input type="text" 
                                   class="form-control-climb @error('zip') is-invalid @enderror" 
                                   id="zip" 
                                   name="zip" 
                                   value="{{ old('zip') }}" 
                                   required>
                            @error('zip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="checkout-section">
                    <div class="section-header">
                        <div class="section-icon bg-green">
                            <i class="bi bi-credit-card-2-front"></i>
                        </div>
                        <h4>Metodo di Pagamento</h4>
                    </div>

                    <div class="payment-methods">
                        <div class="payment-option">
                            <input type="radio" 
                                   id="card" 
                                   name="payment_method" 
                                   value="card" 
                                   checked>
                            <label for="card">
                                <div class="payment-icon">
                                    <i class="bi bi-credit-card"></i>
                                </div>
                                <div>
                                    <strong>Carta di Credito</strong>
                                    <small>Visa, Mastercard, American Express</small>
                                </div>
                            </label>
                        </div>

                        <div class="payment-option">
                            <input type="radio" 
                                   id="paypal" 
                                   name="payment_method" 
                                   value="paypal">
                            <label for="paypal">
                                <div class="payment-icon">
                                    <i class="bi bi-paypal"></i>
                                </div>
                                <div>
                                    <strong>PayPal</strong>
                                    <small>Pagamento sicuro tramite PayPal</small>
                                </div>
                            </label>
                        </div>

                        <div class="payment-option">
                            <input type="radio" 
                                   id="bank" 
                                   name="payment_method" 
                                   value="bank">
                            <label for="bank">
                                <div class="payment-icon">
                                    <i class="bi bi-bank"></i>
                                </div>
                                <div>
                                    <strong>Bonifico Bancario</strong>
                                    <small>Riceverai le istruzioni via email</small>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="order-summary">
                    <h4 class="mb-4">
                        <i class="bi bi-bag-check me-2"></i>
                        Riepilogo Ordine
                    </h4>

                    <!-- Products -->
                    <div class="summary-products">
                        @foreach($viewData['cartItems'] as $item)
                        <div class="summary-item">
                            <img src="{{ asset('images/products/' . $item->product->img) }}" 
                                 alt="{{ $item->product->name }}">
                            <div class="item-details">
                                <h6>{{ $item->product->name }}</h6>
                                <span class="item-qty">Quantità: {{ $item->quantity }}</span>
                            </div>
                            <div class="item-price">
                                €{{ number_format($item->price * $item->quantity, 2) }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Totals -->
                    <div class="summary-totals">
                        <div class="total-row">
                            <span>Subtotale</span>
                            <strong>€{{ number_format($viewData['total'], 2) }}</strong>
                        </div>
                        <div class="total-row">
                            <span>Spedizione</span>
                            <strong class="text-success">Gratis 🎉</strong>
                        </div>
                        <div class="total-row shipping-info">
                            <small>
                                <i class="bi bi-truck me-1"></i>
                                Consegna in 3-5 giorni lavorativi
                            </small>
                        </div>
                        <hr>
                        <div class="total-row final">
                            <span>Totale</span>
                            <strong>€{{ number_format($viewData['total'], 2) }}</strong>
                        </div>
                    </div>

                    <!-- Security Badge -->
                    <div class="security-badge">
                        <i class="bi bi-shield-check"></i>
                        <span>Pagamento Sicuro SSL</span>
                    </div>

                    <!-- Buttons -->
                    <button type="submit" class="btn-complete-order">
                        <i class="bi bi-lock-fill me-2"></i>
                        Completa Ordine
                    </button>

                    <a href="{{ route('cart.index') }}" class="btn-back-cart">
                        <i class="bi bi-arrow-left me-2"></i>
                        Torna al Carrello
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
/* Checkout Hero */
.checkout-hero {
    background: linear-gradient(135deg, rgba(0,123,255,0.1), rgba(0,86,179,0.05));
    padding: 40px 0;
    border-radius: 20px;
}

.checkout-steps {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.step-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #6c757d;
    transition: all 0.3s;
}

.step.completed .step-icon {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
}

.step.active .step-icon {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    animation: pulse 2s infinite;
}

.step span {
    font-weight: 600;
    color: #6c757d;
}

.step.active span {
    color: var(--climb-orange);
}

.step-line {
    width: 80px;
    height: 3px;
    background: #e9ecef;
}

/* Checkout Section */
.checkout-section {
    background: white;
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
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

.bg-orange {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
}

.bg-green {
    background: linear-gradient(135deg, #28a745, #20c997);
}

.section-header h4 {
    margin: 0;
    color: #2c3e50;
}

/* Form Controls */
.form-label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
}

.form-control-climb {
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    transition: all 0.3s;
}

.form-control-climb:focus {
    outline: none;
    border-color: var(--climb-orange);
    box-shadow: 0 0 0 4px rgba(255,107,53,0.1);
}

/* Payment Methods */
.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.payment-option {
    position: relative;
}

.payment-option input[type="radio"] {
    position: absolute;
    opacity: 0;
}

.payment-option label {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s;
}

.payment-option input:checked + label {
    border-color: var(--climb-orange);
    background: rgba(255,107,53,0.05);
}

.payment-icon {
    width: 50px;
    height: 50px;
    background: #f8f9fa;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--climb-orange);
}

/* Order Summary */
.order-summary {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    position: sticky;
    top: 20px;
}

.summary-products {
    max-height: 300px;
    overflow-y: auto;
    margin-bottom: 20px;
}

.summary-item {
    display: grid;
    grid-template-columns: 60px 1fr auto;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.summary-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.item-details h6 {
    margin: 0 0 5px 0;
    font-size: 0.9rem;
    color: #2c3e50;
}

.item-qty {
    font-size: 0.8rem;
    color: #6c757d;
}

.item-price {
    font-weight: bold;
    color: #28a745;
}

/* Summary Totals */
.summary-totals {
    margin-top: 20px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
}

.total-row.shipping-info {
    display: block;
    background: rgba(40,167,69,0.1);
    padding: 8px 12px;
    border-radius: 8px;
    border-left: 3px solid #28a745;
}

.total-row.final {
    font-size: 1.3rem;
    color: var(--climb-orange);
    margin-top: 15px;
}

/* Security Badge */
.security-badge {
    background: linear-gradient(135deg, rgba(40,167,69,0.1), rgba(32,201,151,0.05));
    padding: 15px;
    border-radius: 10px;
    text-align: center;
    margin: 20px 0;
    border: 2px solid #28a745;
}

.security-badge i {
    font-size: 1.5rem;
    color: #28a745;
    margin-right: 10px;
}

.security-badge span {
    font-weight: 600;
    color: #28a745;
}

/* Buttons */
.btn-complete-order {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: bold;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s;
    margin-bottom: 10px;
}

.btn-complete-order:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255,107,53,0.4);
}

.btn-back-cart {
    display: block;
    width: 100%;
    padding: 12px;
    text-align: center;
    border: 2px solid #6c757d;
    color: #6c757d;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-back-cart:hover {
    background: #6c757d;
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .checkout-steps {
        transform: scale(0.8);
    }
}
</style>

@endsection