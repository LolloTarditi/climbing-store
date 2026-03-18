@extends('layouts.admin')

@section('title', $viewData['title'])
@section('subtitle', $viewData['subtitle'])

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-box-seam me-2"></i>Gestione Prodotti
        </h5>
        <button class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Nuovo Prodotto
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th scope="col" class="text-center" style="width: 10%;">ID</th>
                        <th scope="col" style="width: 50%;">Nome Prodotto</th>
                        <th scope="col" class="text-center" style="width: 20%;">Modifica</th>
                        <th scope="col" class="text-center" style="width: 20%;">Elimina</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($viewData['products'] as $product)
                        <tr>
                            <td class="text-center fw-bold text-muted">#{{ $product->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="bi bi-box text-primary"></i>
                                    </div>
                                    <span class="fw-semibold">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i>Modifica
                                </a>
                            </td>
                            <td class="text-center">
                                <form action="#" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash me-1"></i>Elimina
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    <p class="mb-0">Nessun prodotto trovato</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-muted bg-light">
        <small>Totale prodotti: <strong>{{ count($viewData['products']) }}</strong></small>
    </div>
</div>
@endsection