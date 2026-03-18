@extends('layouts.admin')

@section('title', $viewData['title'])

@section('content')

<!-- Stats Hero -->
<div class="stats-hero mb-4">
    <div class="hero-content">
        <div class="hero-icon">
            <i class="bi bi-graph-up-arrow"></i>
        </div>
        <div>
            <h2 class="mb-1">Dashboard Statistiche</h2>
            <p class="text-muted mb-0">
                <i class="bi bi-calendar-event me-1"></i>
                Panoramica completa delle performance del negozio
            </p>
        </div>
    </div>
    <div class="stats-period">
        <select class="period-select">
            <option>Ultimi 30 giorni</option>
            <option>Ultimi 6 mesi</option>
            <option>Quest'anno</option>
        </select>
    </div>
</div>

<!-- KPI Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="kpi-card kpi-orange">
            <div class="kpi-icon">
                <i class="bi bi-cart-check-fill"></i>
            </div>
            <div class="kpi-content">
                <h3 class="kpi-value">{{ $viewData['totalOrders'] }}</h3>
                <p class="kpi-label">Ordini Totali</p>
                <div class="kpi-trend positive">
                    <i class="bi bi-arrow-up"></i>
                    <span>+12% vs mese scorso</span>
                </div>
            </div>
            <div class="kpi-wave"></div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="kpi-card kpi-green">
            <div class="kpi-icon">
                <i class="bi bi-currency-euro"></i>
            </div>
            <div class="kpi-content">
                <h3 class="kpi-value">€{{ number_format($viewData['totalRevenue'], 2) }}</h3>
                <p class="kpi-label">Fatturato Totale</p>
                <div class="kpi-trend positive">
                    <i class="bi bi-arrow-up"></i>
                    <span>+8.5% vs mese scorso</span>
                </div>
            </div>
            <div class="kpi-wave"></div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="kpi-card kpi-blue">
            <div class="kpi-icon">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="kpi-content">
                <h3 class="kpi-value">{{ $viewData['totalCustomers'] }}</h3>
                <p class="kpi-label">Clienti Totali</p>
                <div class="kpi-trend positive">
                    <i class="bi bi-arrow-up"></i>
                    <span>+15 nuovi clienti</span>
                </div>
            </div>
            <div class="kpi-wave"></div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="kpi-card kpi-purple">
            <div class="kpi-icon">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="kpi-content">
                <h3 class="kpi-value">€{{ number_format($viewData['avgOrderValue'], 2) }}</h3>
                <p class="kpi-label">Valore Medio Ordine</p>
                <div class="kpi-trend positive">
                    <i class="bi bi-arrow-up"></i>
                    <span>+5.2% vs media</span>
                </div>
            </div>
            <div class="kpi-wave"></div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Revenue Chart -->
    <div class="col-lg-8 mb-4">
        <div class="chart-card">
            <div class="chart-header">
                <h5>
                    <i class="bi bi-bar-chart-fill me-2"></i>
                    Andamento Vendite
                </h5>
                <div class="chart-actions">
                    <button class="chart-btn active">Fatturato</button>
                    <button class="chart-btn">Ordini</button>
                </div>
            </div>
            <div class="chart-body">
                <canvas id="revenueChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="col-lg-4 mb-4">
        <div class="chart-card">
            <div class="chart-header">
                <h5>
                    <i class="bi bi-credit-card me-2"></i>
                    Metodi di Pagamento
                </h5>
            </div>
            <div class="chart-body">
                <div class="payment-stats">
                    @foreach($viewData['paymentMethods'] as $method)
                    <div class="payment-item">
                        <div class="payment-info">
                            <div class="payment-icon-small">
                                @if($method->payment_method == 'card')
                                    <i class="bi bi-credit-card-fill"></i>
                                @elseif($method->payment_method == 'paypal')
                                    <i class="bi bi-paypal"></i>
                                @else
                                    <i class="bi bi-bank"></i>
                                @endif
                            </div>
                            <div>
                                <strong>
                                    @if($method->payment_method == 'card')
                                        Carta di Credito
                                    @elseif($method->payment_method == 'paypal')
                                        PayPal
                                    @else
                                        Bonifico
                                    @endif
                                </strong>
                                <span>{{ $method->count }} ordini</span>
                            </div>
                        </div>
                        <div class="payment-percentage">
                            {{ round(($method->count / $viewData['totalOrders']) * 100) }}%
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Products -->
    <div class="col-lg-6 mb-4">
        <div class="chart-card">
            <div class="chart-header">
                <h5>
                    <i class="bi bi-trophy-fill me-2"></i>
                    Top 5 Prodotti Più Venduti
                </h5>
            </div>
            <div class="chart-body">
                <div class="top-products">
                    @foreach($viewData['topProducts'] as $index => $product)
                    <div class="product-rank-item">
                        <div class="rank-badge rank-{{ $index + 1 }}">
                            #{{ $index + 1 }}
                        </div>
                        <div class="product-rank-info">
                            <strong>{{ $product->name }}</strong>
                            <div class="product-rank-bar">
                                <div class="rank-bar-fill" 
                                     style="width: {{ ($product->total_sold / $viewData['topProducts']->max('total_sold')) * 100 }}%">
                                </div>
                            </div>
                        </div>
                        <div class="product-rank-value">
                            {{ $product->total_sold }} venduti
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-lg-6 mb-4">
        <div class="chart-card">
            <div class="chart-header">
                <h5>
                    <i class="bi bi-clock-history me-2"></i>
                    Ultimi Ordini
                </h5>
                <a href="{{ route('admin.stats') }}" class="view-all">
                    Vedi tutti <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="chart-body">
                <div class="recent-orders-list">
                    @forelse($viewData['recentOrders'] as $order)
                    <div class="order-item-mini">
                        <div class="order-icon">
                            <i class="bi bi-bag-check"></i>
                        </div>
                        <div class="order-info-mini">
                            <strong>{{ $order->customer->name }}</strong>
                            <small>{{ $order->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="order-amount">
                            €{{ number_format($order->total, 2) }}
                        </div>
                        <span class="order-status status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    @empty
                    <div class="empty-state-mini">
                        <i class="bi bi-inbox"></i>
                        <p>Nessun ordine ancora</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Performance -->
<div class="row">
    <div class="col-12">
        <div class="chart-card">
            <div class="chart-header">
                <h5>
                    <i class="bi bi-calendar3 me-2"></i>
                    Performance Mensile
                </h5>
            </div>
            <div class="chart-body">
                <div class="table-responsive">
                    <table class="table-stats">
                        <thead>
                            <tr>
                                <th>Mese</th>
                                <th>Ordini</th>
                                <th>Fatturato</th>
                                <th>Crescita</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($viewData['monthlyOrders'] as $month)
                            <tr>
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($month->month)->format('F Y') }}</strong>
                                </td>
                                <td>
                                    <span class="badge-mini bg-blue">{{ $month->count }}</span>
                                </td>
                                <td>
                                    <strong class="text-success">€{{ number_format($month->revenue, 2) }}</strong>
                                </td>
                                <td>
                                    <span class="trend-badge positive">
                                        <i class="bi bi-arrow-up"></i> +12%
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Stats Hero */
.stats-hero {
    background: linear-gradient(135deg, rgba(111,66,193,0.1), rgba(142,84,233,0.05));
    padding: 25px;
    border-radius: 20px;
    border-left: 5px solid #6f42c1;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.hero-content {
    display: flex;
    align-items: center;
    gap: 20px;
}

.hero-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #6f42c1, #8e54e9);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
    box-shadow: 0 8px 20px rgba(111,66,193,0.3);
}

.period-select {
    padding: 10px 20px;
    border: 2px solid #e9ecef;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
}

/* KPI Cards */
.kpi-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s;
}

.kpi-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.kpi-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
    margin-bottom: 15px;
}

.kpi-orange .kpi-icon { background: linear-gradient(135deg, var(--climb-orange), #ff8c5a); }
.kpi-green .kpi-icon { background: linear-gradient(135deg, #28a745, #20c997); }
.kpi-blue .kpi-icon { background: linear-gradient(135deg, #007bff, #0056b3); }
.kpi-purple .kpi-icon { background: linear-gradient(135deg, #6f42c1, #8e54e9); }

.kpi-value {
    font-size: 2rem;
    font-weight: bold;
    margin: 0 0 5px 0;
    color: #2c3e50;
}

.kpi-label {
    color: #6c757d;
    margin: 0 0 10px 0;
    font-size: 0.9rem;
}

.kpi-trend {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.85rem;
    font-weight: 600;
}

.kpi-trend.positive { color: #28a745; }
.kpi-trend.negative { color: #dc3545; }

.kpi-wave {
    position: absolute;
    bottom: -20px;
    right: -20px;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    opacity: 0.1;
}

.kpi-orange .kpi-wave { background: var(--climb-orange); }
.kpi-green .kpi-wave { background: #28a745; }
.kpi-blue .kpi-wave { background: #007bff; }
.kpi-purple .kpi-wave { background: #6f42c1; }

/* Chart Card */
.chart-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
    overflow: hidden;
}

.chart-header {
    padding: 20px 25px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chart-header h5 {
    margin: 0;
    color: #2c3e50;
    font-weight: 600;
}

.chart-actions {
    display: flex;
    gap: 10px;
}

.chart-btn {
    padding: 8px 15px;
    border: 2px solid #e9ecef;
    background: white;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.chart-btn.active {
    border-color: var(--climb-orange);
    background: var(--climb-orange);
    color: white;
}

.chart-body {
    padding: 25px;
}

.view-all {
    color: var(--climb-orange);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
}

/* Payment Stats */
.payment-stats {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.payment-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 12px;
    transition: all 0.3s;
}

.payment-item:hover {
    background: #e9ecef;
}

.payment-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.payment-icon-small {
    width: 45px;
    height: 45px;
    background: white;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: var(--climb-orange);
}

.payment-info strong {
    display: block;
    color: #2c3e50;
}

.payment-info span {
    font-size: 0.85rem;
    color: #6c757d;
}

.payment-percentage {
    font-size: 1.2rem;
    font-weight: bold;
    color: var(--climb-orange);
}

/* Top Products */
.top-products {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.product-rank-item {
    display: flex;
    align-items: center;
    gap: 15px;
}

.rank-badge {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: white;
    flex-shrink: 0;
}

.rank-1 { background: linear-gradient(135deg, #ffd700, #ffed4e); color: #856404; }
.rank-2 { background: linear-gradient(135deg, #c0c0c0, #e0e0e0); color: #383d41; }
.rank-3 { background: linear-gradient(135deg, #cd7f32, #e6a056); color: white; }
.rank-4, .rank-5 { background: #6c757d; }

.product-rank-info {
    flex: 1;
}

.product-rank-info strong {
    display: block;
    margin-bottom: 8px;
    color: #2c3e50;
}

.product-rank-bar {
    height: 8px;
    background: #e9ecef;
    border-radius: 10px;
    overflow: hidden;
}

.rank-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--climb-orange), #ff8c5a);
    border-radius: 10px;
    transition: width 0.5s;
}

.product-rank-value {
    font-weight: 600;
    color: #28a745;
    white-space: nowrap;
}

/* Recent Orders */
.recent-orders-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.order-item-mini {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 10px;
    transition: all 0.3s;
}

.order-item-mini:hover {
    background: #e9ecef;
    transform: translateX(5px);
}

.order-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
}

.order-info-mini {
    flex: 1;
}

.order-info-mini strong {
    display: block;
    color: #2c3e50;
    font-size: 0.9rem;
}

.order-info-mini small {
    color: #6c757d;
    font-size: 0.8rem;
}

.order-amount {
    font-weight: bold;
    color: #28a745;
}

.order-status {
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-completed { background: rgba(40,167,69,0.1); color: #28a745; }
.status-pending { background: rgba(255,193,7,0.1); color: #ffc107; }
.status-processing { background: rgba(0,123,255,0.1); color: #007bff; }
.status-cancelled { background: rgba(220,53,69,0.1); color: #dc3545; }

/* Table Stats */
.table-stats {
    width: 100%;
}

.table-stats thead tr {
    background: #f8f9fa;
}

.table-stats th {
    padding: 15px;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    font-size: 0.85rem;
}

.table-stats td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.badge-mini {
    padding: 5px 12px;
    border-radius: 15px;
    color: white;
    font-weight: 600;
    font-size: 0.85rem;
}

.bg-blue { background: #007bff; }

.trend-badge {
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: 600;
}

.trend-badge.positive { background: rgba(40,167,69,0.1); color: #28a745; }

.empty-state-mini {
    text-align: center;
    padding: 40px;
    color: #6c757d;
}

.empty-state-mini i {
    font-size: 3rem;
    display: block;
    margin-bottom: 10px;
    opacity: 0.3;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Revenue Chart
const ctx = document.getElementById('revenueChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: [
            @foreach($viewData['monthlyOrders'] as $month)
                '{{ \Carbon\Carbon::parse($month->month)->format("M Y") }}',
            @endforeach
        ],
        datasets: [{
            label: 'Fatturato (€)',
            data: [
                @foreach($viewData['monthlyOrders'] as $month)
                    {{ $month->revenue }},
                @endforeach
            ],
            borderColor: '#ff6b35',
            backgroundColor: 'rgba(255,107,53,0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

@endsection