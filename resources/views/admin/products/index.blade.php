@extends('layouts.admin')

@section('title', $viewData['title'])
@section('subtitle', $viewData['subtitle'])

@section('content')

{{-- Success Alert --}}
@if(session('success'))
    <div class="success-alert">
        <div class="success-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="success-content">
            <h6 class="mb-0">Operazione completata!</h6>
            <p class="mb-0">{{ session('success') }}</p>
        </div>
        <button type="button" class="btn-close-custom" data-bs-dismiss="alert">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
@endif

{{-- Products Header --}}
<div class="products-header mb-4">
    <div class="header-content">
        <div class="header-title">
            <div class="title-icon">
                <i class="bi bi-boxes"></i>
            </div>
            <div>
                <h2 class="mb-1">Inventario Equipaggiamento</h2>
                <p class="text-muted mb-0">
                    <i class="bi bi-graph-up me-1"></i>
                    Gestisci tutti i prodotti del catalogo
                </p>
            </div>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-add-product">
            <span class="btn-icon">
                <i class="bi bi-plus-circle"></i>
            </span>
            <span class="btn-text">Aggiungi Prodotto</span>
            <span class="btn-glow"></span>
        </a>
    </div>
</div>

{{-- Stats Cards --}}
<div class="stats-row mb-4">
    <div class="stat-mini">
        <div class="stat-mini-icon bg-gradient-orange">
            <i class="bi bi-box-seam"></i>
        </div>
        <div class="stat-mini-info">
            <h4>{{ count($viewData['products']) }}</h4>
            <span>Prodotti</span>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon bg-gradient-blue">
            <i class="bi bi-eye"></i>
        </div>
        <div class="stat-mini-info">
            <h4>{{ count($viewData['products']) }}</h4>
            <span>Visibili</span>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon bg-gradient-green">
            <i class="bi bi-currency-euro"></i>
        </div>
        <div class="stat-mini-info">
            <h4>€{{ number_format($viewData['products']->sum('price'), 2) }}</h4>
            <span>Valore Totale</span>
        </div>
    </div>
</div>

{{-- Products Table Card --}}
<div class="table-card">
    <div class="table-card-header">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchProducts" placeholder="Cerca prodotto..." class="search-input">
        </div>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">
                <i class="bi bi-grid-3x3-gap me-1"></i>Tutti
            </button>
            <button class="filter-btn" data-filter="recent">
                <i class="bi bi-clock me-1"></i>Recenti
            </button>
        </div>
    </div>

    <div class="table-container">
        @forelse ($viewData['products'] as $product)
        <div class="product-row" data-product-id="{{ $product->id }}">
            <div class="product-id">
                <span class="id-badge">#{{ $product->id }}</span>
            </div>

            <div class="product-image">
                @if($product->img)
                    <img src="{{ asset('images/products/' . $product->img) }}" 
                         alt="{{ $product->name }}"
                         class="product-thumb">
                @else
                    <div class="product-thumb-placeholder">
                        <i class="bi bi-image"></i>
                    </div>
                @endif
            </div>

            <div class="product-info">
                <h6 class="product-name">{{ $product->name }}</h6>
                <div class="product-meta">
                    <span class="price-tag">
                        <i class="bi bi-tag-fill me-1"></i>
                        €{{ number_format($product->price, 2) }}
                    </span>
                    @if($product->description)
                        <span class="has-description">
                            <i class="bi bi-file-text me-1"></i>
                            Con descrizione
                        </span>
                    @endif
                </div>
            </div>

            <div class="product-actions">
                <a href="{{ route('admin.products.edit', $product->id) }}" 
                   class="action-btn btn-edit"
                   title="Modifica prodotto">
                    <i class="bi bi-pencil-square"></i>
                    <span>Modifica</span>
                </a>

                <button type="button" 
                        class="action-btn btn-delete"
                        onclick="confirmDelete({{ $product->id }}, '{{ $product->name }}')"
                        title="Elimina prodotto">
                    <i class="bi bi-trash"></i>
                    <span>Elimina</span>
                </button>

                <form id="delete-form-{{ $product->id }}" 
                      action="{{ route('admin.products.destroy', $product->id) }}" 
                      method="POST" 
                      style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-icon">
                🏔️
            </div>
            <h4>Nessun Equipaggiamento</h4>
            <p>Il tuo inventario è vuoto. Inizia ad aggiungere prodotti!</p>
            <a href="{{ route('admin.products.create') }}" class="btn-empty-cta">
                <i class="bi bi-plus-circle me-2"></i>
                Aggiungi Primo Prodotto
            </a>
        </div>
        @endforelse
    </div>

    @if(count($viewData['products']) > 0)
    <div class="table-card-footer">
        <div class="footer-info">
            <i class="bi bi-info-circle me-2"></i>
            Mostrando <strong>{{ count($viewData['products']) }}</strong> prodotti
        </div>
        <div class="footer-actions">
            <button class="footer-btn">
                <i class="bi bi-download me-1"></i>
                Esporta CSV
            </button>
        </div>
    </div>
    @endif
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content delete-modal">
            <div class="modal-header border-0">
                <div class="delete-modal-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
            <div class="modal-body text-center pb-4">
                <h5 class="mb-3">Conferma Eliminazione</h5>
                <p class="text-muted mb-0">
                    Sei sicuro di voler eliminare <strong id="productNameToDelete"></strong>?
                    <br>Questa azione è irreversibile.
                </p>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>Annulla
                </button>
                <button type="button" class="btn-modal-delete" id="confirmDeleteBtn">
                    <i class="bi bi-trash me-2"></i>Elimina
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Success Alert */
.success-alert {
    background: linear-gradient(135deg, rgba(40,167,69,0.95), rgba(32,201,151,0.95));
    color: white;
    padding: 20px 25px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    box-shadow: 0 5px 20px rgba(40,167,69,0.3);
    animation: slideDown 0.5s ease;
}

@keyframes slideDown {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.success-icon {
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.success-content {
    flex: 1;
}

.success-content h6 {
    font-weight: bold;
    margin-bottom: 5px;
}

.btn-close-custom {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-close-custom:hover {
    background: rgba(255,255,255,0.3);
    transform: rotate(90deg);
}

/* Products Header */
.products-header {
    background: linear-gradient(135deg, rgba(255,107,53,0.1), rgba(255,140,90,0.05));
    padding: 25px;
    border-radius: 20px;
    border-left: 5px solid var(--climb-orange);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.header-title {
    display: flex;
    align-items: center;
    gap: 20px;
}

.title-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
    box-shadow: 0 8px 20px rgba(255,107,53,0.3);
}

/* Add Product Button */
.btn-add-product {
    position: relative;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    padding: 15px 30px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 10px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(40,167,69,0.4);
    transition: all 0.3s;
}

.btn-add-product:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(40,167,69,0.6);
    color: white;
}

.btn-icon {
    font-size: 1.3rem;
}

.btn-glow {
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
    transform: rotate(45deg);
    animation: glow 3s infinite;
}

@keyframes glow {
    0%, 100% { transform: translateX(-100%) rotate(45deg); }
    50% { transform: translateX(100%) rotate(45deg); }
}

/* Stats Mini Cards */
.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.stat-mini {
    background: white;
    border-radius: 15px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    transition: all 0.3s;
}

.stat-mini:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

.stat-mini-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.bg-gradient-orange {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
}

.bg-gradient-blue {
    background: linear-gradient(135deg, #007bff, #0056b3);
}

.bg-gradient-green {
    background: linear-gradient(135deg, #28a745, #20c997);
}

.stat-mini-info h4 {
    font-size: 1.8rem;
    font-weight: bold;
    color: #2c3e50;
    margin: 0;
}

.stat-mini-info span {
    color: #6c757d;
    font-size: 0.9rem;
}

/* Table Card */
.table-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.08);
    overflow: hidden;
}

.table-card-header {
    padding: 25px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

/* Search Box */
.search-box {
    flex: 1;
    max-width: 400px;
    position: relative;
}

.search-box i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1.1rem;
}

.search-input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    font-size: 0.95rem;
    transition: all 0.3s;
}

.search-input:focus {
    outline: none;
    border-color: var(--climb-orange);
    box-shadow: 0 0 0 4px rgba(255,107,53,0.1);
}

/* Filter Buttons */
.filter-buttons {
    display: flex;
    gap: 10px;
}

.filter-btn {
    padding: 10px 20px;
    border: 2px solid #e9ecef;
    background: white;
    border-radius: 20px;
    font-weight: 500;
    color: #6c757d;
    cursor: pointer;
    transition: all 0.3s;
}

.filter-btn:hover, .filter-btn.active {
    border-color: var(--climb-orange);
    background: var(--climb-orange);
    color: white;
}

/* Product Rows */
.table-container {
    padding: 0;
}

.product-row {
    display: grid;
    grid-template-columns: 80px 80px 1fr auto;
    gap: 20px;
    align-items: center;
    padding: 20px 25px;
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.3s;
}

.product-row:hover {
    background: #f8f9fa;
}

.id-badge {
    display: inline-block;
    background: linear-gradient(135deg, #2c3e50, #34495e);
    color: white;
    padding: 6px 12px;
    border-radius: 12px;
    font-weight: bold;
    font-size: 0.85rem;
}

/* Product Image */
.product-thumb {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.product-thumb-placeholder {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: linear-gradient(135deg, #e9ecef, #dee2e6);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #6c757d;
}

/* Product Info */
.product-name {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
}

.product-meta {
    display: flex;
    gap: 15px;
    font-size: 0.85rem;
}

.price-tag {
    color: #28a745;
    font-weight: 600;
}

.has-description {
    color: #007bff;
}

/* Product Actions */
.product-actions {
    display: flex;
    gap: 10px;
}

.action-btn {
    padding: 10px 20px;
    border: 2px solid;
    background: white;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    font-size: 0.9rem;
}

.btn-edit {
    border-color: #007bff;
    color: #007bff;
}

.btn-edit:hover {
    background: #007bff;
    color: white;
    transform: translateY(-2px);
}

.btn-delete {
    border-color: #dc3545;
    color: #dc3545;
}

.btn-delete:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
}

/* Empty State */
.empty-state {
    padding: 80px 40px;
    text-align: center;
}

.empty-icon {
    font-size: 100px;
    margin-bottom: 20px;
    opacity: 0.3;
}

.btn-empty-cta {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 30px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-empty-cta:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 20px rgba(255,107,53,0.4);
    color: white;
}

/* Table Footer */
.table-card-footer {
    padding: 20px 25px;
    background: #f8f9fa;
    border-top: 2px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.footer-info {
    color: #6c757d;
    font-size: 0.9rem;
}

.footer-btn {
    padding: 8px 20px;
    border: 2px solid #6c757d;
    background: white;
    color: #6c757d;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.footer-btn:hover {
    background: #6c757d;
    color: white;
}

/* Delete Modal */
.delete-modal {
    border-radius: 20px;
    border: none;
    overflow: hidden;
}

.delete-modal-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto;
    background: linear-gradient(135deg, rgba(220,53,69,0.1), rgba(220,53,69,0.05));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: #dc3545;
}

.btn-modal-cancel {
    padding: 12px 30px;
    border: 2px solid #6c757d;
    background: white;
    color: #6c757d;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-modal-cancel:hover {
    background: #6c757d;
    color: white;
}

.btn-modal-delete {
    padding: 12px 30px;
    background: linear-gradient(135deg, #dc3545, #c82333);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-modal-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220,53,69,0.4);
}

/* Responsive */
@media (max-width: 768px) {
    .product-row {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .header-content {
        flex-direction: column;
    }
}
</style>

<script>
// Search functionality
document.getElementById('searchProducts').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    document.querySelectorAll('.product-row').forEach(row => {
        const productName = row.querySelector('.product-name').textContent.toLowerCase();
        row.style.display = productName.includes(searchTerm) ? 'grid' : 'none';
    });
});

// Delete confirmation
let deleteProductId = null;

function confirmDelete(productId, productName) {
    deleteProductId = productId;
    document.getElementById('productNameToDelete').textContent = productName;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (deleteProductId) {
        document.getElementById(`delete-form-${deleteProductId}`).submit();
    }
});
</script>

@endsection