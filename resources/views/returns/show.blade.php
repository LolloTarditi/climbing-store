@extends('layouts.app')

@section('title', 'Dettaglio Reso')
@section('subtitle', 'Stato della tua richiesta di reso')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('returns.my-orders') }}">I Miei Ordini</a></li>
                    <li class="breadcrumb-item active">Dettaglio Reso #{{ $return->id }}</li>
                </ol>
            </nav>

            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header" style="background: linear-gradient(135deg, var(--climb-orange), #ff8c5a); color: white;">
                    <h3 class="mb-0">
                        <i class="bi bi-receipt me-2"></i>
                        Richiesta Reso #{{ $return->id }}
                    </h3>
                </div>

                <div class="card-body p-4">
                    <!-- Stato -->
                    <div class="status-section mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Stato:</strong>
                                <div class="mt-2">{!! $return->status_badge !!}</div>
                            </div>
                            <div class="col-md-4">
                                <strong>Data Richiesta:</strong>
                                <div class="mt-2">{{ $return->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                            <div class="col-md-4">
                                <strong>Rimborso:</strong>
                                <div class="text-success fw-bold mt-2 fs-5">€{{ number_format($return->refund_amount, 2, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Ordine -->
                    <div class="info-section mb-4">
                        <h5 class="mb-3">
                            <i class="bi bi-box-seam me-2"></i>
                            Ordine Originale #{{ $return->order_id }}
                        </h5>
                        <div class="alert alert-light">
                            <strong>Data Ordine:</strong> {{ $return->order->created_at->format('d/m/Y H:i') }}<br>
                            <strong>Totale Ordine:</strong> €{{ number_format($return->order->total, 2, ',', '.') }}
                        </div>
                    </div>

                    <!-- Prodotti da Rendere -->
                    <div class="products-section mb-4">
                        <h5 class="mb-3">
                            <i class="bi bi-arrow-return-left me-2"></i>
                            Prodotti da Rendere
                        </h5>
                        
                        @foreach($return->items as $item)
                            <div class="return-product-item">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <strong>{{ $item->product->name }}</strong>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        Qtà: {{ $item->quantity }}
                                    </div>
                                    <div class="col-md-2 text-center">
                                        €{{ number_format($item->price, 2, ',', '.') }}
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <strong>€{{ number_format($item->price * $item->quantity, 2, ',', '.') }}</strong>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="text-end mt-3 pt-3 border-top">
                            <h5>Totale Rimborso: <span class="text-success">€{{ number_format($return->refund_amount, 2, ',', '.') }}</span></h5>
                        </div>
                    </div>

                    <!-- Motivo -->
                    <div class="reason-section mb-4">
                        <h5 class="mb-3">
                            <i class="bi bi-chat-left-text me-2"></i>
                            Motivo del Reso
                        </h5>
                        <div class="alert alert-secondary">
                            {{ $return->reason }}
                        </div>
                    </div>

                    <!-- Note Admin -->
                    @if($return->admin_notes)
                        <div class="admin-notes-section mb-4">
                            <h5 class="mb-3">
                                <i class="bi bi-person-badge me-2"></i>
                                Note dall'Amministrazione
                            </h5>
                            <div class="alert alert-info">
                                {{ $return->admin_notes }}
                            </div>
                        </div>
                    @endif

                    <!-- Timeline Stato -->
                    <div class="timeline-section">
                        <h5 class="mb-3">
                            <i class="bi bi-clock-history me-2"></i>
                            Stato della Richiesta
                        </h5>
                        
                        <div class="timeline">
                            <div class="timeline-item {{ $return->status == 'pending' ? 'active' : 'completed' }}">
                                <div class="timeline-icon">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <div class="timeline-content">
                                    <strong>Richiesta Inviata</strong>
                                    <p class="text-muted small mb-0">{{ $return->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>

                            <div class="timeline-item {{ $return->status == 'approved' || $return->status == 'completed' ? 'completed' : '' }}">
                                <div class="timeline-icon">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div class="timeline-content">
                                    <strong>Richiesta Approvata</strong>
                                    <p class="text-muted small mb-0">
                                        @if($return->status == 'approved' || $return->status == 'completed')
                                            {{ $return->updated_at->format('d/m/Y H:i') }}
                                        @else
                                            In attesa di approvazione
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="timeline-item {{ $return->status == 'completed' ? 'completed' : '' }}">
                                <div class="timeline-icon">
                                    <i class="bi bi-cash-coin"></i>
                                </div>
                                <div class="timeline-content">
                                    <strong>Rimborso Completato</strong>
                                    <p class="text-muted small mb-0">
                                        @if($return->status == 'completed')
                                            {{ $return->updated_at->format('d/m/Y H:i') }}
                                        @else
                                            Da completare
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottoni -->
                    <div class="text-center mt-4">
                        <a href="{{ route('returns.my-orders') }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>
                            Torna ai Miei Ordini
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.return-product-item {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 10px;
}

.timeline {
    position: relative;
    padding-left: 50px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 20px;
    top: 0;
    bottom: 0;
    width: 3px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-icon {
    position: absolute;
    left: -40px;
    width: 40px;
    height: 40px;
    background: #dee2e6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.timeline-item.completed .timeline-icon {
    background: #28a745;
}

.timeline-item.active .timeline-icon {
    background: var(--climb-orange);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(255,107,53,0.7); }
    50% { box-shadow: 0 0 0 10px rgba(255,107,53,0); }
}

.timeline-content strong {
    display: block;
    color: #2c3e50;
    margin-bottom: 5px;
}
</style>

@endsection