@extends('layouts.app')

@section('title', 'I Miei Ordini')
@section('subtitle', 'Visualizza e gestisci i tuoi ordini')

@section('content')

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="bi bi-box-seam me-2"></i>
                I Miei Ordini
            </h1>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @forelse($orders as $order)
                <div class="order-card mb-4">
                    <div class="order-header">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <strong>Ordine #{{ $order->id }}</strong>
                                <div class="text-muted small">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <strong>Totale</strong>
                                <div class="text-success fw-bold">€{{ number_format($order->total, 2, ',', '.') }}</div>
                            </div>
                            <div class="col-md-3">
                                <strong>Stato</strong>
                                <div>
                                    @if($order->hasReturn())
                                        @php $return = $order->returnRequests->first(); @endphp
                                        {!! $return->status_badge !!}
                                    @else
                                        <span class="badge bg-primary">Completato</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-3 text-end">
                                @if($order->canRequestReturn())
                                    <a href="{{ route('returns.create', $order->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-arrow-return-left me-1"></i>
                                        Richiedi Reso
                                    </a>
                                @elseif($order->hasReturn())
                                    <a href="{{ route('returns.show', $order->returnRequests->first()->id) }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye me-1"></i>
                                        Vedi Reso
                                    </a>
                                @else
                                    <span class="text-muted small">Reso non disponibile</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="order-body">
                        <h6 class="mb-3">Prodotti:</h6>
                        @foreach($order->items as $item)
                            <div class="order-item">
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
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                    <h4 class="mt-3">Nessun ordine trovato</h4>
                    <p class="text-muted">Non hai ancora effettuato nessun ordine.</p>
                    <a href="{{ route('MyCatalog') }}" class="btn btn-primary mt-3">
                        <i class="bi bi-shop me-2"></i>
                        Vai al Catalogo
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
.order-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}

.order-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 20px;
    border-bottom: 2px solid #dee2e6;
}

.order-body {
    padding: 20px;
}

.order-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
    margin-bottom: 10px;
}

.order-item:last-child {
    margin-bottom: 0;
}
</style>

@endsection