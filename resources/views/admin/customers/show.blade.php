@extends('layouts.admin')

@section('title', $viewData['title'])

@section('content')

<!-- Back Button -->
<div class="mb-3">
    <a href="{{ route('admin.customers') }}" class="btn-back-nav">
        <i class="bi bi-arrow-left me-2"></i>
        Torna ai Clienti
    </a>
</div>

<!-- Customer Profile Header -->
<div class="customer-profile-header mb-4">
    <div class="profile-left">
        <div class="profile-avatar-large">
            <div class="avatar-circle-large" style="background: linear-gradient(135deg, #007bff, #0056b3);">
                {{ strtoupper(substr($viewData['customer']->name, 0, 2)) }}
            </div>
            @if($viewData['customer']->orders->count() >= 3)
                <div class="vip-badge-large">
                    <i class="bi bi-star-fill"></i>
                    <span>VIP</span>
                </div>
            @endif
        </div>
        <div class="profile-info">
            <h2 class="customer-name-large">{{ $viewData['customer']->name }}</h2>
            <div class="customer-meta">
                <span class="meta-item">
                    <i class="bi bi-envelope-fill me-1"></i>
                    {{ $viewData['customer']->email }}
                </span>
                <span class="meta-item">
                    <i class="bi bi-calendar-plus me-1"></i>
                    Cliente dal {{ $viewData['customer']->created_at->format('d/m/Y') }}
                </span>
            </div>
        </div>
    </div>
    <div class="profile-actions">
        <button class="btn-action-primary">
            <i class="bi bi-envelope me-2"></i>
            Invia Email
        </button>
        <button class="btn-action-secondary">
            <i class="bi bi-telephone me-2"></i>
            Contatta
        </button>
    </div>
</div>

<!-- Customer Stats Row -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-box stat-box-blue">
            <div class="stat-box-icon">
                <i class="bi bi-cart-check"></i>
            </div>
            <div class="stat-box-content">
                <h3>{{ $viewData['customer']->orders->count() }}</h3>
                <p>Ordini Totali</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-box stat-box-green">
            <div class="stat-box-icon">
                <i class="bi bi-currency-euro"></i>
            </div>
            <div class="stat-box-content">
                <h3>€{{ number_format($viewData['customer']->orders->sum('total'), 2) }}</h3>
                <p>Totale Speso</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-box stat-box-orange">
            <div class="stat-box-icon">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="stat-box-content">
                <h3>€{{ $viewData['customer']->orders->count() > 0 ? number_format($viewData['customer']->orders->avg('total'), 2) : '0.00' }}</h3>
                <p>Valore Medio</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stat-box stat-box-purple">
            <div class="stat-box-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-box-content">
                <h3>{{ $viewData['customer']->orders->sum(function($order) { return $order->items->sum('quantity'); }) }}</h3>
                <p>Prodotti Acquistati</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Customer Details -->
    <div class="col-lg-4 mb-4">
        <div class="info-card">
            <div class="info-card-header">
                <h5>
                    <i class="bi bi-person-lines-fill me-2"></i>
                    Informazioni Cliente
                </h5>
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-person me-2"></i>
                        Nome Completo
                    </div>
                    <div class="info-value">{{ $viewData['customer']->name }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-envelope me-2"></i>
                        Email
                    </div>
                    <div class="info-value">{{ $viewData['customer']->email }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-geo-alt me-2"></i>
                        Indirizzo
                    </div>
                    <div class="info-value">
                        {{ $viewData['customer']->address }}<br>
                        {{ $viewData['customer']->city }}, {{ $viewData['customer']->zip }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-calendar-event me-2"></i>
                        Primo Ordine
                    </div>
                    <div class="info-value">
                        @if($viewData['customer']->orders->count() > 0)
                            {{ $viewData['customer']->orders->sortBy('created_at')->first()->created_at->format('d/m/Y') }}
                        @else
                            N/A
                        @endif
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-clock-history me-2"></i>
                        Ultimo Ordine
                    </div>
                    <div class="info-value">
                        @if($viewData['customer']->orders->count() > 0)
                            {{ $viewData['customer']->orders->sortByDesc('created_at')->first()->created_at->format('d/m/Y') }}
                            <small class="text-muted">({{ $viewData['customer']->orders->sortByDesc('created_at')->first()->created_at->diffForHumans() }})</small>
                        @else
                            N/A
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Activity -->
        <div class="info-card mt-4">
            <div class="info-card-header">
                <h5>
                    <i class="bi bi-activity me-2"></i>
                    Livello Cliente
                </h5>
            </div>
            <div class="info-card-body">
                @php
                    $ordersCount = $viewData['customer']->orders->count();
                    $level = $ordersCount >= 10 ? 'Platinum' : ($ordersCount >= 5 ? 'Gold' : ($ordersCount >= 3 ? 'Silver' : 'Bronze'));
                    $levelColor = $ordersCount >= 10 ? '#e5e4e2' : ($ordersCount >= 5 ? '#ffd700' : ($ordersCount >= 3 ? '#c0c0c0' : '#cd7f32'));
                @endphp
                <div class="level-badge" style="background: linear-gradient(135deg, {{ $levelColor }}, {{ $levelColor }}dd);">
                    <i class="bi bi-award-fill"></i>
                    <span>{{ $level }}</span>
                </div>
                <div class="level-progress">
                    <div class="progress-label">
                        <span>Prossimo livello:</span>
                        <span>{{ $ordersCount }}/{{ $ordersCount >= 10 ? 10 : ($ordersCount >= 5 ? 10 : ($ordersCount >= 3 ? 5 : 3)) }}</span>
                    </div>
                    <div class="progress-bar-custom">
                        <div class="progress-bar-fill" style="width: {{ min(100, ($ordersCount / ($ordersCount >= 10 ? 10 : ($ordersCount >= 5 ? 10 : ($ordersCount >= 3 ? 5 : 3)))) * 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders History -->
    <div class="col-lg-8 mb-4">
        <div class="info-card">
            <div class="info-card-header">
                <h5>
                    <i class="bi bi-bag-check me-2"></i>
                    Storico Ordini ({{ $viewData['customer']->orders->count() }})
                </h5>
            </div>
            <div class="info-card-body">
                @forelse($viewData['customer']->orders->sortByDesc('created_at') as $order)
                <div class="order-history-item">
                    <div class="order-history-header">
                        <div class="order-number">
                            <i class="bi bi-hash"></i>
                            <strong>Ordine {{ $order->id }}</strong>
                        </div>
                        <div class="order-date">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </div>
                        <div class="order-total-badge">
                            €{{ number_format($order->total, 2) }}
                        </div>
                        <span class="status-badge status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <div class="order-items-list">
                        @foreach($order->items as $item)
                        <div class="order-item-row">
                            @if($item->product && $item->product->img)
                                <img src="{{ asset('images/products/' . $item->product->img) }}" 
                                     alt="{{ $item->product->name }}"
                                     class="item-thumb">
                            @else
                                <div class="item-thumb-placeholder">
                                    <i class="bi bi-box"></i>
                                </div>
                            @endif
                            <div class="item-details">
                                <strong>{{ $item->product ? $item->product->name : 'Prodotto non disponibile' }}</strong>
                                <span>Quantità: {{ $item->quantity }} × €{{ number_format($item->price, 2) }}</span>
                            </div>
                            <div class="item-subtotal">
                                €{{ number_format($item->quantity * $item->price, 2) }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="order-footer">
                        <div class="payment-method-badge">
                            @if($order->payment_method == 'card')
                                <i class="bi bi-credit-card me-1"></i> Carta
                            @elseif($order->payment_method == 'paypal')
                                <i class="bi bi-paypal me-1"></i> PayPal
                            @else
                                <i class="bi bi-bank me-1"></i> Bonifico
                            @endif
                        </div>
                        <div class="order-actions-mini">
                            <button class="btn-mini btn-view">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn-mini btn-print">
                                <i class="bi bi-printer"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-orders">
                    <i class="bi bi-inbox"></i>
                    <p>Nessun ordine effettuato</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
/* Back Button */
.btn-back-nav {
    display: inline-flex;
    align-items: center;
    padding: 10px 20px;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 20px;
    text-decoration: none;
    color: #6c757d;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-back-nav:hover {
    border-color: var(--climb-orange);
    color: var(--climb-orange);
    transform: translateX(-5px);
}

/* Customer Profile Header */
.customer-profile-header {
    background: white;
    border-radius: 25px;
    padding: 30px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.profile-left {
    display: flex;
    align-items: center;
    gap: 25px;
}

.profile-avatar-large {
    position: relative;
}

.avatar-circle-large {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: bold;
    color: white;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.vip-badge-large {
    position: absolute;
    bottom: -5px;
    right: -5px;
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    padding: 8px 15px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 5px;
    color: #856404;
    font-weight: bold;
    border: 3px solid white;
    box-shadow: 0 4px 15px rgba(255,215,0,0.4);
}

.customer-name-large {
    font-size: 2rem;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 10px;
}

.customer-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.meta-item {
    color: #6c757d;
    font-size: 0.95rem;
}

.profile-actions {
    display: flex;
    gap: 10px;
}

.btn-action-primary {
    padding: 12px 25px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-action-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,107,53,0.4);
}

.btn-action-secondary {
    padding: 12px 25px;
    background: white;
    color: #007bff;
    border: 2px solid #007bff;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-action-secondary:hover {
    background: #007bff;
    color: white;
}

/* Stat Boxes */
.stat-box {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.3s;
}

.stat-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.stat-box-icon {
    width: 65px;
    height: 65px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
}

.stat-box-blue .stat-box-icon { background: linear-gradient(135deg, #007bff, #0056b3); }
.stat-box-green .stat-box-icon { background: linear-gradient(135deg, #28a745, #20c997); }
.stat-box-orange .stat-box-icon { background: linear-gradient(135deg, var(--climb-orange), #ff8c5a); }
.stat-box-purple .stat-box-icon { background: linear-gradient(135deg, #6f42c1, #8e54e9); }

.stat-box-content h3 {
    font-size: 2rem;
    font-weight: bold;
    color: #2c3e50;
    margin: 0 0 5px 0;
}

.stat-box-content p {
    color: #6c757d;
    margin: 0;
    font-size: 0.9rem;
}

/* Info Card */
.info-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}

.info-card-header {
    padding: 20px 25px;
    border-bottom: 2px solid #f0f0f0;
    background: linear-gradient(135deg, rgba(255,107,53,0.05), rgba(255,140,90,0.02));
}

.info-card-header h5 {
    margin: 0;
    color: #2c3e50;
    font-weight: 600;
}

.info-card-body {
    padding: 25px;
}

.info-item {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f0f0f0;
}

.info-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.info-label {
    color: #6c757d;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    color: #2c3e50;
    font-weight: 600;
}

/* Level Badge */
.level-badge {
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    color: #2c3e50;
    margin-bottom: 20px;
}

.level-badge i {
    font-size: 3rem;
    display: block;
    margin-bottom: 10px;
}

.level-badge span {
    font-size: 1.5rem;
    font-weight: bold;
    text-transform: uppercase;
}

.level-progress {
    margin-top: 15px;
}

.progress-label {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 0.9rem;
    color: #6c757d;
}

.progress-bar-custom {
    height: 12px;
    background: #e9ecef;
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--climb-orange), #ff8c5a);
    border-radius: 10px;
    transition: width 0.5s;
}

/* Order History */
.order-history-item {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 15px;
    transition: all 0.3s;
}

.order-history-item:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transform: translateX(5px);
}

.order-history-header {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #dee2e6;
}

.order-number {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #2c3e50;
}

.order-date {
    color: #6c757d;
    font-size: 0.9rem;
}

.order-total-badge {
    padding: 6px 15px;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border-radius: 15px;
    font-weight: bold;
    margin-left: auto;
}

.status-badge {
    padding: 6px 15px;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: 600;
}

.status-completed { background: rgba(40,167,69,0.1); color: #28a745; }
.status-pending { background: rgba(255,193,7,0.1); color: #ffc107; }
.status-processing { background: rgba(0,123,255,0.1); color: #007bff; }
.status-cancelled { background: rgba(220,53,69,0.1); color: #dc3545; }

/* Order Items List */
.order-items-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 15px;
}

.order-item-row {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px;
    background: white;
    border-radius: 10px;
}

.item-thumb {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    object-fit: cover;
}

.item-thumb-placeholder {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 1.2rem;
}

.item-details {
    flex: 1;
}

.item-details strong {
    display: block;
    color: #2c3e50;
    margin-bottom: 3px;
}

.item-details span {
    font-size: 0.85rem;
    color: #6c757d;
}

.item-subtotal {
    font-weight: bold;
    color: #28a745;
}

/* Order Footer */
.order-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    border-top: 1px solid #dee2e6;
}

.payment-method-badge {
    padding: 8px 15px;
    background: white;
    border-radius: 15px;
    font-size: 0.9rem;
    color: #6c757d;
    font-weight: 600;
}

.order-actions-mini {
    display: flex;
    gap: 8px;
}

.btn-mini {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    border: 2px solid #e9ecef;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-view:hover {
    border-color: #007bff;
    background: #007bff;
    color: white;
}

.btn-print:hover {
    border-color: #6c757d;
    background: #6c757d;
    color: white;
}

/* Empty State */
.empty-orders {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.empty-orders i {
    font-size: 4rem;
    display: block;
    margin-bottom: 15px;
    opacity: 0.3;
}

/* Responsive */
@media (max-width: 768px) {
    .customer-profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-left {
        flex-direction: column;
    }
    
    .order-history-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .order-total-badge {
        margin-left: 0;
    }
}
</style>

@endsection