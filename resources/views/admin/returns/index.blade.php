@extends('layouts.app')

@section('title', 'Gestione Resi')
@section('subtitle', 'Amministra le richieste di reso')

@section('content')

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="bi bi-arrow-return-left me-2"></i>
                Gestione Resi
            </h1>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card stats-warning">
                <div class="stats-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="stats-info">
                    <h3>{{ $stats['pending'] }}</h3>
                    <p>In Attesa</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-success">
                <div class="stats-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stats-info">
                    <h3>{{ $stats['approved'] }}</h3>
                    <p>Approvati</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-danger">
                <div class="stats-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div class="stats-info">
                    <h3>{{ $stats['rejected'] }}</h3>
                    <p>Rifiutati</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-info">
                <div class="stats-icon">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div class="stats-info">
                    <h3>{{ $stats['completed'] }}</h3>
                    <p>Completati</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabella Resi -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Tutte le Richieste di Reso
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Data</th>
                            <th>Cliente</th>
                            <th>Ordine</th>
                            <th>Prodotti</th>
                            <th>Rimborso</th>
                            <th>Stato</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $return)
                            <tr>
                                <td><strong>#{{ $return->id }}</strong></td>
                                <td>{{ $return->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <i class="bi bi-person-circle me-1"></i>
                                    {{ $return->user->name }}
                                </td>
                                <td>
                                    <span class="badge bg-secondary">#{{ $return->order_id }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $return->items->count() }} prodott{{ $return->items->count() > 1 ? 'i' : 'o' }}
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-success">€{{ number_format($return->refund_amount, 2, ',', '.') }}</strong>
                                </td>
                                <td>
                                    {!! $return->status_badge !!}
                                </td>
                                <td>
                                    <a href="{{ route('admin.returns.show', $return->id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                    <p class="text-muted mt-3">Nessuna richiesta di reso trovata</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($returns->hasPages())
            <div class="card-footer bg-white">
                {{ $returns->links() }}
            </div>
        @endif
    </div>
</div>

<style>
.stats-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.3s;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.stats-icon {
    width: 70px;
    height: 70px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
}

.stats-warning .stats-icon { background: linear-gradient(135deg, #ffc107, #ff9800); }
.stats-success .stats-icon { background: linear-gradient(135deg, #28a745, #20c997); }
.stats-danger .stats-icon { background: linear-gradient(135deg, #dc3545, #c82333); }
.stats-info .stats-icon { background: linear-gradient(135deg, #17a2b8, #138496); }

.stats-info h3 {
    font-size: 2rem;
    font-weight: 900;
    margin: 0;
    color: #2c3e50;
}

.stats-info p {
    margin: 0;
    color: #6c757d;
    font-weight: 600;
}
</style>

@endsection