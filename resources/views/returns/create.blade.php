@extends('layouts.app')

@section('title', 'Richiedi Reso')
@section('subtitle', 'Seleziona i prodotti da rendere')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('returns.my-orders') }}">I Miei Ordini</a></li>
                    <li class="breadcrumb-item active">Richiedi Reso</li>
                </ol>
            </nav>

            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-warning text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-arrow-return-left me-2"></i>
                        Richiesta Reso - Ordine #{{ $order->id }}
                    </h3>
                </div>

                <div class="card-body p-4">
                    <!-- Info Ordine -->
                    <div class="alert alert-info">
                        <strong><i class="bi bi-info-circle me-2"></i>Informazioni Ordine</strong>
                        <div class="mt-2">
                            <strong>Data:</strong> {{ $order->created_at->format('d/m/Y H:i') }}<br>
                            <strong>Totale:</strong> €{{ number_format($order->total, 2, ',', '.') }}
                        </div>
                    </div>

                    <form method="POST" action="{{ route('returns.store', $order->id) }}" id="returnForm">
                        @csrf

                        <!-- Seleziona Prodotti -->
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <i class="bi bi-box-seam me-2"></i>
                                Seleziona i prodotti da rendere
                            </h5>

                            @foreach($order->items as $item)
                                <div class="product-return-item">
                                    <div class="form-check">
                                        <input class="form-check-input product-checkbox" 
                                               type="checkbox" 
                                               value="{{ $item->product_id }}" 
                                               id="product{{ $item->id }}"
                                               data-max="{{ $item->quantity }}"
                                               data-price="{{ $item->price }}">
                                        <label class="form-check-label w-100" for="product{{ $item->id }}">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $item->product->name }}</strong>
                                                    <div class="text-muted small">
                                                        Prezzo: €{{ number_format($item->price, 2, ',', '.') }} × {{ $item->quantity }}
                                                    </div>
                                                </div>
                                                <div class="quantity-section" id="qty-section{{ $item->id }}" style="display: none;">
                                                    <label class="small me-2">Quantità:</label>
                                                    <select class="form-select form-select-sm quantity-select" 
                                                            name="items[{{ $loop->index }}][quantity]" 
                                                            style="width: 80px; display: inline-block;"
                                                            data-product-id="{{ $item->product_id }}">
                                                        @for($i = 1; $i <= $item->quantity; $i++)
                                                            <option value="{{ $i }}">{{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                    <input type="hidden" name="items[{{ $loop->index }}][product_id]" value="{{ $item->product_id }}">
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            @endforeach

                            @error('items')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Motivo del Reso -->
                        <div class="mb-4">
                            <label for="reason" class="form-label">
                                <i class="bi bi-chat-left-text me-2"></i>
                                <strong>Motivo del reso *</strong>
                            </label>
                            <textarea class="form-control @error('reason') is-invalid @enderror" 
                                      id="reason" 
                                      name="reason" 
                                      rows="4" 
                                      placeholder="Spiega il motivo della richiesta di reso (minimo 10 caratteri)"
                                      required>{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Esempi: prodotto danneggiato, taglia sbagliata, non conforme alle aspettative, etc.
                            </div>
                        </div>

                        <!-- Riepilogo Rimborso -->
                        <div class="refund-summary">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Rimborso Stimato:</h5>
                                <h3 class="text-success mb-0" id="refundAmount">€0,00</h3>
                            </div>
                        </div>

                        <!-- Info Reso -->
                        <div class="alert alert-warning mt-4">
                            <strong><i class="bi bi-exclamation-triangle me-2"></i>Note Importanti:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Hai <strong>30 giorni</strong> dalla data dell'ordine per richiedere un reso</li>
                                <li>I prodotti devono essere <strong>integri e nella confezione originale</strong></li>
                                <li>Il rimborso verrà effettuato entro <strong>7-14 giorni lavorativi</strong> dall'approvazione</li>
                                <li>Le spese di spedizione per il reso sono a <strong>carico del cliente</strong></li>
                            </ul>
                        </div>

                        <!-- Bottoni -->
                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn btn-warning btn-lg flex-fill" id="submitBtn" disabled>
                                <i class="bi bi-send me-2"></i>
                                Invia Richiesta di Reso
                            </button>
                            <a href="{{ route('returns.my-orders') }}" class="btn btn-secondary btn-lg">
                                <i class="bi bi-x-circle me-2"></i>
                                Annulla
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.product-return-item {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 15px;
    border: 2px solid transparent;
    transition: all 0.3s;
}

.product-return-item:hover {
    border-color: var(--climb-orange);
}

.form-check-input {
    width: 1.5em;
    height: 1.5em;
    margin-top: 0.25em;
}

.form-check-input:checked {
    background-color: var(--climb-orange);
    border-color: var(--climb-orange);
}

.refund-summary {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    padding: 25px;
    border-radius: 15px;
    border: 2px solid #28a745;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const submitBtn = document.getElementById('submitBtn');
    const refundAmountEl = document.getElementById('refundAmount');

    function updateRefund() {
        let total = 0;
        let hasSelection = false;

        checkboxes.forEach(checkbox => {
            const qtySection = document.getElementById('qty-section' + checkbox.id.replace('product', ''));
            const qtySelect = qtySection.querySelector('.quantity-select');
            
            if (checkbox.checked) {
                hasSelection = true;
                qtySection.style.display = 'inline-block';
                const price = parseFloat(checkbox.dataset.price);
                const qty = parseInt(qtySelect.value);
                total += price * qty;
            } else {
                qtySection.style.display = 'none';
            }
        });

        refundAmountEl.textContent = '€' + total.toFixed(2).replace('.', ',');
        submitBtn.disabled = !hasSelection;
    }

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateRefund);
    });

    document.querySelectorAll('.quantity-select').forEach(select => {
        select.addEventListener('change', updateRefund);
    });
});
</script>

@endsection