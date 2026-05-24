@extends('layouts.admin')

@section('title', 'Dashboard (முகப்பு)')
@section('page_title', 'Dashboard Overview (முகப்பு மேலோட்டம்)')

@section('styles')
<style>
    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 1.25rem;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .icon-shape {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
    .chart-container {
        position: relative;
        height: 300px;
    }
    .quick-action-btn {
        transition: all 0.2s ease;
        border-radius: 12px;
        border: 1px solid #eee;
    }
    .quick-action-btn:hover {
        background-color: #f8f9fa;
        border-color: var(--bs-primary);
        color: var(--bs-primary);
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-0">
    <!-- Welcome Header & Quick Filters -->
    <div class="row mb-4 align-items-center">
        <div class="col-xl-6">
            <h2 class="fw-bold mb-1">மீண்டும் வருக, நிர்வாகி! <br><small class="fs-5 text-muted fw-normal">Welcome back, Admin!</small></h2>
            <div class="d-flex align-items-center">
                <p class="text-muted mb-0 me-3">இன்று உங்கள் கடையின் நிலை விவரம் (Overview of your shop today).</p>
                <span class="badge bg-white text-dark shadow-sm rounded-pill border py-2 px-3 fw-bold d-inline-flex align-items-center">
                    <div class="bg-primary-subtle rounded-circle p-1 me-2 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                        <i class="fa-solid fa-users text-primary" style="font-size: 0.75rem;"></i>
                    </div>
                    <span class="text-primary fs-6 me-1">{{ number_format($stats['total_customers']) }}</span>
                    <span class="fw-medium">வாடிக்கையாளர்கள் <small class="text-muted opacity-75 ms-1">(Customers)</small></span>
                </span>
            </div>
        </div>
        <div class="col-xl-6 mt-3 mt-xl-0">
            <div class="d-flex flex-wrap justify-content-xl-end gap-2">
                <div class="btn-group rounded-pill border p-1 bg-white shadow-sm" style="height: 38px;">
                    <a href="{{ route('admin.dashboard', ['period' => 'daily']) }}" class="btn btn-sm rounded-pill px-2 d-flex align-items-center {{ request('period', 'daily') === 'daily' ? 'active btn-primary' : '' }}" style="font-size: 0.75rem;">நாள்வாரி (Daily)</a>
                    <a href="{{ route('admin.dashboard', ['period' => 'weekly']) }}" class="btn btn-sm rounded-pill px-2 d-flex align-items-center {{ request('period') === 'weekly' ? 'active btn-primary' : '' }}" style="font-size: 0.75rem;">வாரவாரி (Weekly)</a>
                    <a href="{{ route('admin.dashboard', ['period' => 'monthly']) }}" class="btn btn-sm rounded-pill px-2 d-flex align-items-center {{ request('period') === 'monthly' ? 'active btn-primary' : '' }}" style="font-size: 0.75rem;">மாதவாரி (Monthly)</a>
                    <a href="{{ route('admin.dashboard', ['period' => 'yearly']) }}" class="btn btn-sm rounded-pill px-2 d-flex align-items-center {{ request('period') === 'yearly' ? 'active btn-primary' : '' }}" style="font-size: 0.75rem;">வருடவாரி (Yearly)</a>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-white shadow-sm border rounded-pill px-3 dropdown-toggle h-100 fw-bold" data-bs-toggle="dropdown" style="font-size: 0.75rem;">
                        <i class="fa-solid fa-calendar-range me-1 text-primary"></i> கால வரம்பு (Range)
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-3 shadow border-0 mt-2" style="min-width: 300px;">
                        <form action="{{ route('admin.dashboard') }}" method="GET">
                            <input type="hidden" name="period" value="custom">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="x-small fw-bold text-muted text-uppercase mb-1">Start Date</label>
                                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-6">
                                    <label class="x-small fw-bold text-muted text-uppercase mb-1">End Date</label>
                                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-12 mt-2">
                                    <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Apply Filter</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card stat-card h-100 shadow-sm border-0 border-start border-primary border-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="icon-shape bg-primary-subtle text-primary">
                            <i class="fa-solid fa-gem fs-4"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary align-self-start">Top 3</span>
                    </div>
                    <h6 class="text-muted fw-medium small text-uppercase mb-2">Product Portfolio</h6>
                    <div class="d-flex flex-column gap-1">
                        @forelse($top_products as $p)
                            <div class="d-flex justify-content-between x-small">
                                <span class="text-dark fw-bold">{{ Str::limit($p->name, 15) }}</span>
                                <span class="text-muted">{{ number_format($p->weight, 2) }}g</span>
                            </div>
                        @empty
                            <div class="x-small text-muted italic">No assets registered</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card stat-card h-100 shadow-sm border-0 border-start border-success border-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="icon-shape bg-success-subtle text-success">
                            <i class="fa-solid fa-hand-holding-dollar fs-4"></i>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-success small">{{ $stats['active_pawns'] + $stats['redeemed_pawns'] }} Total</div>
                        </div>
                    </div>
                    <h6 class="text-muted fw-medium small text-uppercase mb-2">Pawn Summary</h6>
                    <div class="row g-0 mt-2">
                        <div class="col-6 border-end">
                            <div class="text-center">
                                <div class="h5 fw-bold text-success mb-0">{{ $stats['active_pawns'] }}</div>
                                <div class="x-small text-muted text-uppercase fw-bold" style="font-size: 8px;">Active</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h5 fw-bold text-muted mb-0">{{ $stats['redeemed_pawns'] }}</div>
                                <div class="x-small text-muted text-uppercase fw-bold" style="font-size: 8px;">Redeemed</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card stat-card h-100 shadow-sm border-0 border-start border-warning border-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="icon-shape bg-warning-subtle text-warning">
                            <i class="fa-solid fa-chart-line fs-4"></i>
                        </div>
                        <span class="badge bg-warning-subtle text-warning align-self-start">Revenue Metrics</span>
                    </div>
                    <h6 class="text-muted fw-medium small text-uppercase mb-3">Financial Performance</h6>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="x-small text-muted text-uppercase fw-bold d-block" style="font-size: 8px;">Total Cash Inflow</span>
                                <span class="fw-bold text-success"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($stats['total_sales_revenue'], 0) }}</span>
                            </div>
                            <div class="text-end">
                                <span class="x-small text-muted text-uppercase fw-bold d-block" style="font-size: 8px;">Out Amt (Pawn)</span>
                                <span class="fw-bold text-danger"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($stats['in_product_value'], 0) }}</span>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="bg-light p-2 rounded-3 border-start border-warning border-3 h-100">
                                    <span class="x-small text-muted text-uppercase fw-bold d-block" style="font-size: 7px;">அசல் செலுத்துகை (Pay Principal)</span>
                                    <span class="fw-bold text-dark small">₹{{ number_format($stats['total_principal_paid'], 0) }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light p-2 rounded-3 border-start border-danger border-3 h-100">
                                    <span class="x-small text-muted text-uppercase fw-bold d-block" style="font-size: 7px;">Aduku Dues</span>
                                    <span class="fw-bold text-dark small">₹{{ number_format($stats['total_interest_due'], 0) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-2 border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="x-small text-muted text-uppercase fw-bold" style="font-size: 8px;">Total Network</span>
                                <span class="badge bg-light text-dark rounded-pill fw-bold" style="font-size: 10px;">{{ number_format($stats['total_customers']) }} Customers</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('admin.sales.index') }}" class="text-decoration-none">
                <div class="card stat-card h-100 shadow-sm border-0 border-start border-info border-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <div class="icon-shape bg-info-subtle text-info">
                                <i class="fa-solid fa-coins fs-4"></i>
                            </div>
                            <span class="badge bg-info-subtle text-info align-self-start">Total</span>
                        </div>
                        <h6 class="text-muted fw-medium small text-uppercase mb-1">Activity Registry</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $stats['total_count'] }} <span class="small text-muted fs-6 fw-normal">Transactions</span></h2>
                        <div class="x-small text-primary fw-bold mt-2"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($stats['total_sales_revenue'], 0) }} Total Revenue</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Sales Chart -->
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-transparent border-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Sales Analytics</h5>
                    <select class="form-select form-select-sm w-auto border-0 bg-light">
                        <option>Last 7 Days</option>
                        <option>Last 30 Days</option>
                    </select>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-12 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-transparent border-0 p-4">
                    <h5 class="fw-bold mb-0">Quick Actions</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="d-grid gap-3">
                        <a href="{{ route('admin.sales.create') }}" class="btn quick-action-btn text-start p-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-shape bg-primary-subtle text-primary me-3">
                                    <i class="fa-solid fa-file-invoice-dollar"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">New Billing</div>
                                    <div class="small text-muted">Create a new sale invoice</div>
                                </div>
                            </div>
                        </a>
                        <a href="{{ route('admin.pawn.redemption') }}" class="btn quick-action-btn text-start p-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-shape bg-info-subtle text-info me-3">
                                    <i class="fa-solid fa-hand-holding-hand"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Pawn Redemption</div>
                                    <div class="small text-muted">Release pawned items</div>
                                </div>
                            </div>
                        </a>
                        <a href="{{ route('admin.customers.index') }}" class="btn quick-action-btn text-start p-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-shape bg-success-subtle text-success me-3">
                                    <i class="fa-solid fa-user-plus"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Add Customer</div>
                                    <div class="small text-muted">Register a new client</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions Table -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent Transactions</h5>
                    <a href="{{ route('admin.sales.index') }}" class="btn btn-sm btn-light rounded-pill px-3">View Registry</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="bg-light text-muted x-small text-uppercase fw-bold">
                                <tr>
                                    <th class="ps-4 py-3">Reference</th>
                                    <th class="py-3">Type</th>
                                    <th class="py-3">Customer</th>
                                    <th class="py-3">Date</th>
                                    <th class="py-3">Amount</th>
                                    <th class="pe-4 py-3 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_transactions as $trans)
                                <tr>
                                    <td class="ps-4 fw-bold text-dark x-small">{{ $trans->reference }}</td>
                                    <td>
                                        <span class="badge {{ $trans->type === 'Sale' ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info' }} px-3 rounded-pill fw-bold" style="font-size: 10px;">
                                            {{ $trans->type }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary-subtle text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 10px;">
                                                {{ substr($trans->customer->name ?? 'W', 0, 1) }}
                                            </div>
                                            <div class="fw-bold text-dark small">{{ $trans->customer->name ?? 'Walk-in Customer' }}</div>
                                        </div>
                                    </td>
                                    <td class="small text-muted">{{ $trans->date_raw->format('d M, Y') }}</td>
                                    <td class="fw-bold text-dark small"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($trans->net_amount ?? $trans->total_amount, 2) }}</td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.sales.show', ['id' => $trans->id, 'type' => $trans->type]) }}" class="btn btn-sm btn-icon hover-primary shadow-sm" title="View Audit">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <div class="py-3">
                                            <i class="fa-solid fa-inbox fs-1 d-block mb-3 opacity-25"></i>
                                            <div class="fw-bold">No recent transactions found</div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // Gradient for chart
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(13, 110, 253, 0.2)');
    gradient.addColorStop(1, 'rgba(13, 110, 253, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Sales Revenue',
                data: [12000, 19000, 15000, 25000, 22000, 30000, 28000],
                borderColor: '#0d6efd',
                borderWidth: 3,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#0d6efd',
                pointHoverRadius: 6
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
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: '#f0f0f0'
                    },
                    ticks: {
                        callback: function(value) {
                            return '₹' + value/1000 + 'k';
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endsection
