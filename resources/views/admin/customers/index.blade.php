@extends('layouts.admin')

@section('title', $viewData['title'])

@section('content')

<!-- Customers Hero -->
<div class="customers-hero mb-4">
    <div class="hero-content">
        <div class="hero-icon">
            <i class="bi bi-people-fill"></i>
        </div>
        <div>
            <h2 class="mb-1">Database Clienti</h2>
            <p class="text-muted mb-0">
                <i class="bi bi-person-check me-1"></i>
                Gestisci e monitora tutti i tuoi clienti
            </p>
        </div>
    </div>
    <div class="hero-stats">
        <div class="hero-stat-item">
            <span class="stat-number">{{ count($viewData['customers']) }}</span>
            <span class="stat-label">Clienti Totali</span>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="quick-stat-card stat-blue">
            <div class="stat-icon-circle">
                <i class="bi bi-person-plus"></i>
            </div>
            <div>
                <h4>{{ $viewData['customers']->where('created_at', '>=', now()->subDays(30))->count() }}</h4>
                <p>Nuovi (30gg)</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="quick-stat-card stat-green">
            <div class="stat-icon-circle">
                <i class="bi bi-bag-check"></i>
            </div>
            <div>
                <h4>{{ $viewData['customers']->where('orders_count', '>', 0)->count() }}</h4>
                <p>Clienti Attivi</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="quick-stat-card stat-orange">
            <div class="stat-icon-circle">
                <i class="bi bi-star-fill"></i>
            </div>
            <div>
                <h4>{{ $viewData['customers']->where('orders_count', '>=', 3)->count() }}</h4>
                <p>VIP (3+ ordini)</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="quick-stat-card stat-purple">
            <div class="stat-icon-circle">
                <i class="bi bi-currency-euro"></i>
            </div>
            <div>
                <h4>€{{ number_format($viewData['customers']->sum('orders_sum_total'), 0) }}</h4>
                <p>Valore Totale</p>
            </div>
        </div>
    </div>
</div>

<!-- Customers Table -->
<div class="customers-table-card">
    <div class="table-header">
        <div class="search-filter-group">
            <div class="search-box-customers">
                <i class="bi bi-search"></i>
                <input type="text" 
                       id="searchCustomers" 
                       placeholder="Cerca cliente per nome o email..." 
                       class="search-input-customers">
            </div>
            <div class="filter-group">
                <button class="filter-btn-customers active" data-filter="all">
                    <i class="bi bi-people me-1"></i>Tutti
                </button>
                <button class="filter-btn-customers" data-filter="vip">
                    <i class="bi bi-star me-1"></i>VIP
                </button>
                <button class="filter-btn-customers" data-filter="new">
                    <i class="bi bi-clock me-1"></i>Nuovi
                </button>
            </div>
        </div>
        <div class="table-actions">
            <button class="export-btn">
                <i class="bi bi-download me-2"></i>Esporta CSV
            </button>
        </div>
    </div>

    <div class="customers-grid">
        @forelse($viewData['customers'] as $customer)
        <div class="customer-card" data-customer-type="{{ $customer->orders_count >= 3 ? 'vip' : ($customer->created_at >= now()->subDays(30) ? 'new' : 'regular') }}">
            <!-- Customer Avatar -->
            <div class="customer-avatar">
                <div class="avatar-circle" style="background: linear-gradient(135deg, {{ sprintf('#%06X', mt_rand(0, 0xFFFFFF)) }}, {{ sprintf('#%06X', mt_rand(0, 0xFFFFFF)) }});">
                    {{ strtoupper(substr($customer->name, 0, 2)) }}
                </div>
                @if($customer->orders_count >= 3)
                    <div class="vip-badge">
                        <i class="bi bi-star-fill"></i>
                    </div>
                @endif
            </div>

            <!-- Customer Info -->
            <div class="customer-info">
                <h5 class="customer-name">{{ $customer->name }}</h5>
                <p class="customer-email">
                    <i class="bi bi-envelope me-1"></i>
                    {{ $customer->email }}
                </p>
                <p class="customer-location">
                    <i class="bi bi-geo-alt me-1"></i>
                    {{ $customer->city }}, {{ $customer->zip }}
                </p>
            </div>

            <!-- Customer Stats -->
            <div class="customer-stats-mini">
                <div class="stat-mini-item">
                    <div class="stat-mini-icon bg-blue">
                        <i class="bi bi-cart"></i>
                    </div>
                    <div>
                        <strong>{{ $customer->orders_count }}</strong>
                        <span>Ordini</span>
                    </div>
                </div>
                <div class="stat-mini-item">
                    <div class="stat-mini-icon bg-green">
                        <i class="bi bi-cash"></i>
                    </div>
                    <div>
                        <strong>€{{ number_format($customer->orders_sum_total ?? 0, 2) }}</strong>
                        <span>Speso</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="customer-actions">
                <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn-view-customer">
                    <i class="bi bi-eye me-1"></i>
                    Visualizza Dettagli
                </a>
            </div>

            <!-- Join Date -->
            <div class="customer-join-date">
                <i class="bi bi-calendar-plus me-1"></i>
                Cliente dal {{ $customer->created_at->format('d/m/Y') }}
            </div>
        </div>
        @empty
        <div class="empty-customers">
            <div class="empty-icon">👥</div>
            <h4>Nessun Cliente Ancora</h4>
            <p>I clienti appariranno qui dopo il primo acquisto</p>
        </div>
        @endforelse
    </div>
</div>

<style>
/* Customers Hero */
.customers-hero {
    background: linear-gradient(135deg, rgba(0,123,255,0.1), rgba(0,86,179,0.05));
    padding: 25px;
    border-radius: 20px;
    border-left: 5px solid #007bff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.hero-stats {
    display: flex;
    gap: 30px;
}

.hero-stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: bold;
    color: #007bff;
}

.stat-label {
    font-size: 0.85rem;
    color: #6c757d;
}

/* Quick Stats */
.quick-stat-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    transition: all 0.3s;
}

.quick-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

.stat-icon-circle {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-blue .stat-icon-circle { background: linear-gradient(135deg, #007bff, #0056b3); }
.stat-green .stat-icon-circle { background: linear-gradient(135deg, #28a745, #20c997); }
.stat-orange .stat-icon-circle { background: linear-gradient(135deg, var(--climb-orange), #ff8c5a); }
.stat-purple .stat-icon-circle { background: linear-gradient(135deg, #6f42c1, #8e54e9); }

.quick-stat-card h4 {
    margin: 0;
    font-size: 1.8rem;
    font-weight: bold;
    color: #2c3e50;
}

.quick-stat-card p {
    margin: 0;
    color: #6c757d;
    font-size: 0.9rem;
}

/* Customers Table Card */
.customers-table-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
    overflow: hidden;
}

.table-header {
    padding: 25px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.search-filter-group {
    display: flex;
    gap: 15px;
    flex: 1;
    flex-wrap: wrap;
}

.search-box-customers {
    flex: 1;
    min-width: 300px;
    position: relative;
}

.search-box-customers i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1.1rem;
}

.search-input-customers {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    transition: all 0.3s;
}

.search-input-customers:focus {
    outline: none;
    border-color: var(--climb-orange);
    box-shadow: 0 0 0 4px rgba(255,107,53,0.1);
}

.filter-group {
    display: flex;
    gap: 10px;
}

.filter-btn-customers {
    padding: 10px 20px;
    border: 2px solid #e9ecef;
    background: white;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.9rem;
}

.filter-btn-customers:hover,
.filter-btn-customers.active {
    border-color: var(--climb-orange);
    background: var(--climb-orange);
    color: white;
}

.export-btn {
    padding: 12px 25px;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.export-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40,167,69,0.4);
}

/* Customers Grid */
.customers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
    padding: 25px;
}

.customer-card {
    background: #f8f9fa;
    border-radius: 20px;
    padding: 25px;
    transition: all 0.3s;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
}

.customer-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--climb-orange), #ff8c5a);
    transform: scaleX(0);
    transition: transform 0.3s;
}

.customer-card:hover {
    border-color: var(--climb-orange);
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.customer-card:hover::before {
    transform: scaleX(1);
}

/* Customer Avatar */
.customer-avatar {
    position: relative;
    width: fit-content;
    margin-bottom: 15px;
}

.avatar-circle {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    color: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.vip-badge {
    position: absolute;
    bottom: -5px;
    right: -5px;
    width: 30px;
    height: 30px;
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #856404;
    border: 3px solid #f8f9fa;
    animation: pulse 2s infinite;
}

/* Customer Info */
.customer-name {
    font-size: 1.2rem;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 8px;
}

.customer-email,
.customer-location {
    font-size: 0.9rem;
    color: #6c757d;
    margin-bottom: 5px;
}

/* Customer Stats Mini */
.customer-stats-mini {
    display: flex;
    gap: 15px;
    margin: 15px 0;
}

.stat-mini-item {
    flex: 1;
    background: white;
    padding: 12px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.stat-mini-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
}

.bg-blue { background: linear-gradient(135deg, #007bff, #0056b3); }
.bg-green { background: linear-gradient(135deg, #28a745, #20c997); }

.stat-mini-item strong {
    display: block;
    color: #2c3e50;
    font-size: 1.1rem;
}

.stat-mini-item span {
    display: block;
    font-size: 0.75rem;
    color: #6c757d;
}

/* Customer Actions */
.btn-view-customer {
    display: block;
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    text-align: center;
    border-radius: 20px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
    margin-bottom: 10px;
}

.btn-view-customer:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,107,53,0.4);
    color: white;
}

/* Join Date */
.customer-join-date {
    text-align: center;
    font-size: 0.8rem;
    color: #6c757d;
    padding-top: 10px;
    border-top: 1px solid #dee2e6;
}

/* Empty State */
.empty-customers {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 20px;
}

.empty-icon {
    font-size: 100px;
    margin-bottom: 20px;
    opacity: 0.3;
}

/* Responsive */
@media (max-width: 768px) {
    .customers-grid {
        grid-template-columns: 1fr;
    }
    
    .search-filter-group {
        flex-direction: column;
    }
    
    .search-box-customers {
        min-width: 100%;
    }
}
</style>

<script>
// Search functionality
document.getElementById('searchCustomers').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    document.querySelectorAll('.customer-card').forEach(card => {
        const name = card.querySelector('.customer-name').textContent.toLowerCase();
        const email = card.querySelector('.customer-email').textContent.toLowerCase();
        card.style.display = (name.includes(searchTerm) || email.includes(searchTerm)) ? 'block' : 'none';
    });
});

// Filter functionality
document.querySelectorAll('.filter-btn-customers').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn-customers').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        const filter = this.dataset.filter;
        document.querySelectorAll('.customer-card').forEach(card => {
            if (filter === 'all') {
                card.style.display = 'block';
            } else {
                card.style.display = card.dataset.customerType === filter ? 'block' : 'none';
            }
        });
    });
});
</script>

@endsection