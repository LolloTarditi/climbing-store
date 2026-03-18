@extends('layouts.app')

@section('title', $viewData['title'])

@section('content')

<div class="cart-hero mb-4">
    <div class="container">
        <h2><i class="bi bi-cart3 me-3"></i>Il Tuo Zaino</h2>
        <p class="text-muted">Equipaggiamento selezionato per la tua avventura</p>
    </div>
</div>

<div class="container">
    @if($viewData['cartItems']->isEmpty())
    <!-- Empty Cart -->
    <div class="empty-cart">
        <div class="empty-icon">🎒</div>
        <h3>Il tuo zaino è vuoto!</h3>
        <p>Aggiungi equipaggiamento per iniziare la tua avventura</p>
        <a href="{{ route('MyCatalog') }}" class="btn-shop">
            <i class="bi bi-shop me-2"></i>Vai al Catalogo
        </a>
    </div>
    @else
    <!-- Cart Items -->
    <div class="row">
        <div class="col-lg-8">
            @foreach($viewData['cartItems'] as $item)
            <div class="cart-item">
                <img src="{{ asset('images/products/' . $item->product->img) }}" 
                     alt="{{ $item->product->name }}"
                     class="item-image">
                
                <div class="item-info">
                    <h5>{{ $item->product->name }}</h5>
                    <p class="text-muted">{{ Str::limit($item->product->description, 80) }}</p>
                </div>

                <div class="item-quantity">
                    <form action="{{ route('cart.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="number" 
                               name="quantity" 
                               value="{{ $item->quantity }}" 
                               min="1" 
                               class="quantity-input"
                               onchange="this.form.submit()">
                    </form>
                </div>

                <div class="item-price">
                    <strong>€{{ number_format($item->price * $item->quantity, 2) }}</strong>
                </div>

                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-remove">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
            @endforeach

            <form action="{{ route('cart.clear') }}" method="POST" class="mt-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash me-2"></i>Svuota Carrello
                </button>
            </form>
        </div>

        <!-- Summary -->
        <div class="col-lg-4">
            <div class="cart-summary">
                <h4 class="mb-4">Riepilogo Ordine</h4>
                
                <div class="summary-row">
                    <span>Subtotale</span>
                    <strong>€{{ number_format($viewData['total'], 2) }}</strong>
                </div>
                
                <div class="summary-row">
                    <span>Spedizione</span>
                    <strong>Gratis</strong>
                </div>
                
                <hr>
                
                <div class="summary-row total">
                    <span>Totale</span>
                    <strong>€{{ number_format($viewData['total'], 2) }}</strong>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn-checkout">
                    <i class="bi bi-credit-card me-2"></i>
                    Procedi al Pagamento
                </a>

                <a href="{{ route('MyCatalog') }}" class="btn-continue">
                    <i class="bi bi-arrow-left me-2"></i>
                    Continua lo Shopping
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.cart-hero {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    padding: 60px 0;
    color: white;
    text-align: center;
}

.empty-cart {
    text-align: center;
    padding: 100px 20px;
}

.empty-icon {
    font-size: 100px;
    margin-bottom: 20px;
}

.cart-item {
    background: white;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 15px;
    display: grid;
    grid-template-columns: 100px 1fr 100px 100px 50px;
    gap: 20px;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
}

.item-image {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 12px;
}

.quantity-input {
    width: 60px;
    padding: 8px;
    text-align: center;
    border: 2px solid #e9ecef;
    border-radius: 8px;
}

.btn-remove {
    background: none;
    border: none;
    color: #dc3545;
    font-size: 1.2rem;
    cursor: pointer;
}

.cart-summary {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    position: sticky;
    top: 20px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

.summary-row.total {
    font-size: 1.3rem;
    color: var(--climb-orange);
}

.btn-checkout {
    display: block;
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    text-align: center;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    margin-top: 20px;
    transition: all 0.3s;
}

.btn-checkout:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 20px rgba(255,107,53,0.4);
    color: white;
}

.btn-continue {
    display: block;
    width: 100%;
    padding: 12px;
    border: 2px solid #6c757d;
    color: #6c757d;
    text-align: center;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    margin-top: 10px;
    transition: all 0.3s;
}

.btn-continue:hover {
    background: #6c757d;
    color: white;
}
</style>

@endsection