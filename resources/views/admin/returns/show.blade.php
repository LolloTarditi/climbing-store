@extends('layouts.app')

@section('title', 'Dettaglio Reso #' . $return->id)
@section('subtitle', 'Gestisci la richiesta di reso')

@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.returns.index') }}">Resi</a></li>
                    <li class="breadcrumb-item active">Reso #{{ $return->id }}</li>
                </ol>
            </nav>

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
        </div>
    </div>

    <div class="row">
        <!-- Colonna Sinistra: Info Reso -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-receipt me-2"></i>
                        Richiesta Reso #{{ $return->id }}
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Stato e Info Base -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <strong>Stato:</strong>
                            <div class="mt-2">{!! $return->status_badge !!}</div>
                        </div>
                        <div class="col-md-3">
                            <strong>Data Richiesta:</strong>
                            <div class="mt-2">{{ $return->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="col-md-3">
                            <strong>Cliente:</strong>
                            <div class="mt-2">
                                <i class="bi bi-person-circle me-1"></i>
                                {{ $return->user->name }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <strong>Ordine:</strong>
                            <div class="mt-2">
                                <span class="badge bg-secondary">#{{ $return->order_id }}</span>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Prodotti da Rendere -->
                    <h5 class="mb-3">
                        <i class="bi bi-box-seam me-2"></i>
                        Prodotti da Rendere
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Prodotto</th>
                                    <th class="text-center">Quantità</th>
                                    <th class="text-end">Prezzo</th>
                                    <th class="text-end">Subtotale</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($return->items as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->product->name }}</strong>
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">€{{ number_format($item->price, 2, ',', '.') }}</td>
                                        <td class="text-end">
                                            <strong>€{{ number_format($item->price * $item->quantity, 2, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Totale Rimborso:</strong></td>
                                    <td class="text-end">
                                        <h5 class="mb-0 text-success">€{{ number_format($return->refund_amount, 2, ',', '.') }}</h5>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Motivo del Reso -->
                    <h5 class="mb-3 mt-4">
                        <i class="bi bi-chat-left-text me-2"></i>
                        Motivo del Cliente
                    </h5>
                    <div class="alert alert-light">
                        <p class="mb-0">{{ $return->reason }}</p>
                    </div>

                    <!-- Note Admin -->
                    @if($return->admin_notes)
                        <h5 class="mb-3 mt-4">
                            <i class="bi bi-person-badge me-2"></i>
                            Note Amministrazione
                        </h5>
                        <div class="alert alert-info">
                            <p class="mb-0">{{ $return->admin_notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Colonna Destra: Azioni -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">
                        <i class="bi bi-gear me-2"></i>
                        Azioni
                    </h5>
                </div>
                <div class="card-body">
                    @if($return->status === 'pending')
                        <!-- Approva Reso -->
                        <form method="POST" action="{{ route('admin.returns.approve', $return->id) }}" class="mb-3">
                            @csrf
                            <label class="form-label">Note Approvazione (opzionale)</label>
                            <textarea name="admin_notes" class="form-control mb-3" rows="3" placeholder="Es: Reso approvato, spedire i prodotti a..."></textarea>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle me-2"></i>
                                Approva Reso
                            </button>
                        </form>

                        <hr>

                        <!-- Rifiuta Reso -->
                        <button class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="bi bi-x-circle me-2"></i>
                            Rifiuta Reso
                        </button>
                    @elseif($return->status === 'approved')
                        <!-- Completa Reso -->
                        <div class="alert alert-info">
                            <strong><i class="bi bi-info-circle me-2"></i>Reso Approvato</strong>
                            <p class="mb-0 mt-2">In attesa che il cliente spedisca i prodotti.</p>
                        </div>

                        <form method="POST" action="{{ route('admin.returns.complete', $return->id) }}" onsubmit="return confirm('Confermi di aver ricevuto i prodotti e di voler completare il rimborso?')">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-cash-coin me-2"></i>
                                Completa Rimborso
                            </button>
                        </form>

                        <div class="alert alert-warning mt-3">
                            <small>
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Cliccando "Completa Rimborso" verranno ripristinate le quantità in stock.
                            </small>
                        </div>
                    @elseif($return->status === 'completed')
                        <div class="alert alert-success">
                            <strong><i class="bi bi-check-circle me-2"></i>Reso Completato</strong>
                            <p class="mb-0 mt-2">Il rimborso è stato effettuato e lo stock è stato ripristinato.</p>
                        </div>
                    @else
                        <div class="alert alert-danger">
                            <strong><i class="bi bi-x-circle me-2"></i>Reso Rifiutato</strong>
                            <p class="mb-0 mt-2">Questa richiesta è stata rifiutata.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Info Ordine Originale -->
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt-cutoff me-2"></i>
                        Ordine Originale
                    </h5>
                </div>
                <div class="card-body">
                    <p><strong>ID Ordine:</strong> #{{ $return->order->id }}</p>
                    <p><strong>Data:</strong> {{ $return->order->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Totale:</strong> €{{ number_format($return->order->total, 2, ',', '.') }}</p>
                    <p><strong>Cliente:</strong> {{ $return->order->customer_name }}</p>
                    <p class="mb-0"><strong>Email:</strong> {{ $return->order->customer_email }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Rifiuta Reso -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.returns.reject', $return->id) }}">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-x-circle me-2"></i>
                        Rifiuta Reso
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Attenzione!</strong> Stai per rifiutare questa richiesta di reso.
                    </div>
                    <label class="form-label">Motivazione Rifiuto *</label>
                    <textarea name="admin_notes" class="form-control" rows="4" required placeholder="Es: Prodotti non restituibili, tempo scaduto, prodotto danneggiato dal cliente..."></textarea>
                    <small class="text-muted">Questa motivazione verrà mostrata al cliente.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-2"></i>
                        Rifiuta Reso
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection