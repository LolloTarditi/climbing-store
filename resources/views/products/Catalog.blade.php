@extends('layouts.app')

@section('title', $viewData['title'])

@section('content')

<!-- Success Message -->
@if(session('success'))
<div class="alert-success-climb">
    <div class="alert-icon">
        <i class="bi bi-check-circle-fill"></i>
    </div>
    <div>
        <strong>Perfetto!</strong> {{ session('success') }}
    </div>
    <button type="button" class="btn-close-white" data-bs-dismiss="alert">
        <i class="bi bi-x-lg"></i>
    </button>
</div>
@endif

<div class="row">
    @foreach ($viewData['products'] as $product)
    <div class="col-md-4 col-lg-3 mb-4">
        <div class="card h-100 product-card">
            <!-- Product Image -->
            @if($product->img)
                <img src="{{ asset('images/products/' . $product->img) }}" 
                     class="card-img-top" 
                     alt="{{ $product->name }}"
                     style="height: 200px; object-fit: cover;">
            @else
                <div class="product-placeholder">
                    <i class="bi bi-image"></i>
                    <span>Nessuna Immagine</span>
                </div>
            @endif
            
            <!-- Quick Add Badge -->
            <div class="quick-add-badge">
                <i class="bi bi-lightning-fill"></i>
            </div>

            <div class="card-body d-flex flex-column">
                <h5 class="card-title product-name">{{ $product->name }}</h5>
                <p class="card-text product-desc">{{ Str::limit($product->description, 80) }}</p>
                
                <!-- Price -->
                <div class="price-tag mb-3">
                    <span class="price-label">Prezzo</span>
                    <span class="price-value">€{{ number_format($product->price, 2) }}</span>
                </div>

                <!-- Actions -->
                <div class="product-actions mt-auto">
                    <a href="{{ route('MyProductDetail', ['id' => $product->id]) }}" 
                       class="btn-details">
                        <i class="bi bi-eye me-1"></i>
                        Dettagli
                    </a>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-cart-form">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn-add-cart">
                            <i class="bi bi-cart-plus me-1"></i>
                            Nello Zaino
                        </button>
                    </form>
                </div>
            </div>

            <!-- Hover Overlay -->
            <div class="hover-overlay">
                <div class="overlay-content">
                    <i class="bi bi-cart-check"></i>
                    <span>Aggiungi allo Zaino</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Empty State -->
@if($viewData['products']->isEmpty())
<div class="empty-catalog">
    <div class="empty-icon">🏔️</div>
    <h3>Nessun Equipaggiamento Disponibile</h3>
    <p>Torna più tardi per scoprire nuovi prodotti!</p>
</div>
@endif

<style>
/* Success Alert */
.alert-success-climb {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    padding: 20px 25px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(40,167,69,0.3);
    animation: slideInDown 0.5s ease;
}

@keyframes slideInDown {
    from {
        transform: translateY(-20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.alert-icon {
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.btn-close-white {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s;
    margin-left: auto;
}

.btn-close-white:hover {
    background: rgba(255,255,255,0.3);
    transform: rotate(90deg);
}

/* Product Card */
.product-card {
    position: relative;
    overflow: hidden;
}

.product-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--climb-orange), #ff8c5a, var(--climb-orange));
    transform: scaleX(0);
    transition: transform 0.3s;
}

.product-card:hover::before {
    transform: scaleX(1);
}

.product-placeholder {
    height: 200px;
    background: linear-gradient(135deg, #e9ecef, #dee2e6);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 3rem;
    border-bottom: 3px solid var(--climb-orange);
}

.product-placeholder span {
    font-size: 0.9rem;
    margin-top: 10px;
}

/* Quick Add Badge */
.quick-add-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #ffc107, #ff9800);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    box-shadow: 0 4px 15px rgba(255,193,7,0.4);
    animation: pulse 2s infinite;
    z-index: 10;
}

/* Product Info */
.product-name {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 12px;
    font-size: 1.1rem;
}

.product-desc {
    color: #6c757d;
    font-size: 0.9rem;
    line-height: 1.5;
    flex-grow: 1;
}

/* Price Tag */
.price-tag {
    background: linear-gradient(135deg, rgba(40,167,69,0.1), rgba(32,201,151,0.05));
    padding: 12px;
    border-radius: 10px;
    border-left: 3px solid #28a745;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.price-label {
    font-size: 0.8rem;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 600;
}

.price-value {
    font-size: 1.5rem;
    font-weight: bold;
    color: #28a745;
}

/* Product Actions */
.product-actions {
    display: flex;
    gap: 10px;
}

.btn-details {
    flex: 1;
    padding: 10px;
    background: white;
    border: 2px solid #007bff;
    color: #007bff;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    text-align: center;
    transition: all 0.3s;
    font-size: 0.9rem;
}

.btn-details:hover {
    background: #007bff;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,123,255,0.3);
}

.add-cart-form {
    flex: 1;
    margin: 0;
}

.btn-add-cart {
    width: 100%;
    padding: 10px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border: none;
    color: white;
    border-radius: 20px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-add-cart:hover {
    background: linear-gradient(135deg, #ff8c5a, var(--climb-orange));
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,107,53,0.4);
}

/* Hover Overlay */
.hover-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,107,53,0.95), rgba(255,140,90,0.95));
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s;
    pointer-events: none;
}

.product-card:hover .hover-overlay {
    opacity: 1;
}

.overlay-content {
    color: white;
    text-align: center;
    transform: translateY(20px);
    transition: transform 0.3s;
}

.product-card:hover .overlay-content {
    transform: translateY(0);
}

.overlay-content i {
    font-size: 3rem;
    display: block;
    margin-bottom: 10px;
}

.overlay-content span {
    font-size: 1.1rem;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Empty State */
.empty-catalog {
    text-align: center;
    padding: 100px 20px;
}

.empty-icon {
    font-size: 120px;
    margin-bottom: 20px;
    opacity: 0.3;
}

/* Responsive */
@media (max-width: 768px) {
    .product-actions {
        flex-direction: column;
    }
    
    .btn-details,
    .btn-add-cart {
        width: 100%;
    }
}
</style>

<script>
// Auto-hide success alert
setTimeout(function() {
    const alert = document.querySelector('.alert-success-climb');
    if (alert) {
        alert.style.animation = 'fadeOut 0.5s ease';
        setTimeout(() => alert.remove(), 500);
    }
}, 5000);
</script>

@endsection