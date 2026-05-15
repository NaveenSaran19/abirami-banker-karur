@extends('layouts.admin')

@section('title', 'Customer Audit - ' . $customer->name)
@section('page_title', 'Customer Transaction Audit')

@section('content')
<div class="row g-4 no-print">
    <!-- Institutional Management Header -->
    <div class="col-12">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold text-dark mb-0">Transaction Audit: <span class="text-primary">{{ $customer->name }}</span></h4>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-bold">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Registry
            </a>
        </div>
    </div>
    </div>

    <!-- Customer Analysis Profile -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-white">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="avatar-xl bg-primary text-white rounded-circle shadow-lg mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold fs-1" style="width: 100px; height: 100px;">
                        {{ substr($customer->name, 0, 1) }}
                    </div>
                    <h4 class="fw-bold text-dark mb-1">{{ $customer->name }}</h4>
                    <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3">Customer ID: #{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>

                <div class="space-y-3">
                    <!-- Contact Hub -->
                    <div class="p-3 bg-light rounded-4 border border-light-subtle mb-3">
                        <label class="x-small fw-bold text-muted text-uppercase mb-3 d-block">Communication Suite</label>
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white shadow-sm rounded-3 p-2 me-3 text-primary">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <div class="x-small text-muted mb-0">Primary Contact</div>
                                <div class="fw-bold text-dark">{{ $customer->phone }}</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <div class="bg-white shadow-sm rounded-3 p-2 me-3 text-primary">
                                <i class="fa-solid fa-house-chimney"></i>
                            </div>
                            <div>
                                <div class="x-small text-muted mb-0">Registered Residence</div>
                                <div class="fw-bold text-dark small" style="line-height: 1.4;">{{ $customer->address ?? 'No physical address recorded' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Identity Hub -->
                    <div class="p-3 bg-white border rounded-4 mb-3 shadow-sm">
                        <label class="x-small fw-bold text-muted text-uppercase mb-3 d-block">Verified KYC Identity</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="p-2 bg-light rounded-3 text-center">
                                    <div class="x-small text-muted text-uppercase mb-1" style="font-size: 8px;">Document Type</div>
                                    <div class="fw-bold text-dark small">{{ $customer->kyc_type ?? 'N/A' }}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded-3 text-center">
                                    <div class="x-small text-muted text-uppercase mb-1" style="font-size: 8px;">Identification No.</div>
                                    <div class="fw-bold text-primary small font-monospace">{{ $customer->kyc_no ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Summary -->
                    <div class="p-3 bg-dark rounded-4 shadow-lg overflow-hidden position-relative">
                        <div class="position-relative z-1">
                            <label class="x-small fw-bold text-white text-opacity-50 text-uppercase mb-3 d-block">Lifetime Portfolio Value</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="bg-white bg-opacity-10 p-2 rounded-3 text-center border border-white border-opacity-10">
                                        <div class="x-small text-white text-opacity-50 text-uppercase mb-1" style="font-size: 8px;">Total Sales</div>
                                        <div class="fw-bold text-white small"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>{{ number_format($totalSaleAmount, 0) }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-white bg-opacity-10 p-2 rounded-3 text-center border border-white border-opacity-10">
                                        <div class="x-small text-white text-opacity-50 text-uppercase mb-1" style="font-size: 8px;">Pawn Value</div>
                                        <div class="fw-bold text-white small"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>{{ number_format($totalPawnAmount, 0) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Ledger -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-4 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-receipt me-2 text-primary"></i> Transaction Ledger</h5>
                    <div class="btn-group btn-group-sm rounded-pill border p-1 bg-light">
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'all', 'page' => 1]) }}" class="btn rounded-pill px-3 {{ $status === 'all' ? 'btn-white shadow-sm fw-bold' : 'btn-light border-0' }}">All</a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'active', 'page' => 1]) }}" class="btn rounded-pill px-3 {{ $status === 'active' ? 'btn-white shadow-sm fw-bold' : 'btn-light border-0' }}">Active</a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'redeemed', 'page' => 1]) }}" class="btn rounded-pill px-3 {{ $status === 'redeemed' ? 'btn-white shadow-sm fw-bold' : 'btn-light border-0' }}">Redeemed</a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 small text-muted text-uppercase fw-bold">Date</th>
                                <th class="py-3 small text-muted text-uppercase fw-bold">Reference</th>
                                <th class="py-3 small text-muted text-uppercase fw-bold">Type</th>
                                <th class="py-3 small text-muted text-uppercase fw-bold">Status</th>
                                <th class="py-3 text-end small text-muted text-uppercase fw-bold">Amount</th>
                                <th class="pe-4 py-3 text-end small text-muted text-uppercase fw-bold">Audit Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trans)
                            <!-- Parent Row with Custom Hover -->
                            <tr class="border-bottom bg-white transaction-parent-row">
                                <td class="ps-4 py-3 align-top">
                                    <div class="fw-bold text-dark">{{ $trans->date->format('d M, Y') }}</div>
                                    <div class="small text-muted">{{ $trans->date->format('h:i A') }}</div>
                                </td>
                                <td class="align-top"><span class="font-monospace fw-bold text-secondary">{{ $trans->reference }}</span></td>
                                <td class="align-top">
                                    <span class="badge {{ $trans->type === 'Sale' ? 'bg-success-subtle text-success' : 'bg-info-subtle text-info' }} rounded-pill px-3">
                                        {{ $trans->type }}
                                    </span>
                                </td>
                                <td class="align-top">
                                    @if($trans->type === 'Pawn')
                                        <span class="badge {{ $trans->pawn_status === 'active' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-secondary-subtle text-secondary' }} rounded-pill px-2" style="font-size: 9px;">
                                            {{ strtoupper($trans->pawn_status) }}
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2" style="font-size: 9px;">FINALIZED</span>
                                    @endif
                                </td>
                                <td class="text-end align-top">
                                    <div class="fw-bold text-dark"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>{{ number_format($trans->amount, 2) }}</div>
                                    @if($trans->type === 'Pawn')
                                    <div class="small text-primary mt-1" style="font-size: 10px;">
                                        <i class="fa-solid fa-percent me-1"></i>{{ $trans->interest_rate }}% Monthly
                                    </div>
                                    @if(($trans->months_due ?? 0) > 0 && $trans->pawn_status === 'active')
                                        <div class="mt-2">
                                            <span class="badge bg-danger rounded-pill pulse-red shadow-sm" style="font-size: 9px;">
                                                <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $trans->months_due }} MONTHS OVERDUE
                                            </span>
                                        </div>
                                    @endif
                                    @endif
                                </td>
                                <td class="pe-4 text-end align-top">
                                    <span class="text-muted small italic"><i class="fa-solid fa-lock me-1"></i> Read Only</span>
                                </td>
                            </tr>
                            <!-- Unified Professional Audit Module -->
                            <tr class="bg-light bg-opacity-25 border-bottom transaction-detail-row">
                                <td colspan="6" class="ps-4 pe-4 py-4">
                                    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                                        <div class="row g-0">
                                            <!-- Column 1: Tenure & EMI Progress -->
                                            <div class="col-md-3 border-end bg-light bg-opacity-50 p-4">
                                                <label class="text-muted x-small text-uppercase fw-bold d-block mb-3">Audit: Tenure Lifecycle</label>
                                                @if($trans->type === 'Pawn' && $trans->pawn_status === 'active')
                                                    <div class="mb-4">
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="small fw-bold text-dark">Contract Progress</span>
                                                            <span class="small fw-bold text-primary">{{ $trans->paid_count }} / {{ $trans->tenure }} M</span>
                                                        </div>
                                                        <div class="progress rounded-pill" style="height: 8px;">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: {{ $trans->tenure > 0 ? ($trans->paid_count / $trans->tenure) * 100 : 0 }}%"></div>
                                                        </div>
                                                    </div>
                                                    <div class="row g-2">
                                                        <div class="col-6">
                                                            <div class="p-2 border rounded-3 bg-white">
                                                                <div class="x-small text-muted mb-1 text-uppercase fw-bold" style="font-size: 8px;">Paid Months</div>
                                                                <div class="fw-bold text-success small">{{ $trans->paid_count }}m</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="p-2 border rounded-3 bg-white">
                                                                <div class="x-small text-muted mb-1 text-uppercase fw-bold" style="font-size: 8px;">Remaining</div>
                                                                <div class="fw-bold text-danger small">{{ $trans->remaining_months }}m</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="p-2 border rounded-3 bg-white">
                                                                <div class="x-small text-muted mb-1 text-uppercase fw-bold" style="font-size: 8px;">Monthly Int.</div>
                                                                <div class="fw-bold text-info small"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($trans->monthly_interest, 0) }}</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="p-2 border rounded-3 bg-white">
                                                                <div class="x-small text-muted mb-1 text-uppercase fw-bold" style="font-size: 8px;">Total Settle</div>
                                                                <div class="fw-bold text-primary small"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($trans->final_redemption, 0) }}</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 mt-3">
                                                            <a href="{{ route('admin.pawn.redemption', ['ticket' => $trans->ticket_no]) }}" class="btn btn-danger btn-sm w-100 rounded-pill fw-bold py-2 shadow-sm">
                                                                <i class="fa-solid fa-hand-holding-dollar me-2"></i> Final Settlement
                                                            </a>
                                                        </div>
                                                    </div>
                                                @elseif($trans->type === 'Pawn' && $trans->pawn_status === 'redeemed')
                                                    <div class="text-center py-4">
                                                        <i class="fa-solid fa-handshake-angle text-success fs-1 mb-2"></i>
                                                        <p class="small fw-bold text-dark mb-0">Account Settled</p>
                                                        <p class="x-small text-muted">Full Redemption Confirmed</p>
                                                        <span class="badge bg-success text-white rounded-pill mt-2">CLOSED</span>
                                                    </div>
                                                @else
                                                    <div class="text-center py-4">
                                                        <i class="fa-solid fa-circle-check text-success fs-1 mb-2"></i>
                                                        <p class="small fw-bold text-dark mb-0">Direct Sale</p>
                                                        <p class="x-small text-muted">No Interest Accrual</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Column 2: Itemized Collateral Audit -->
                                            <div class="col-md-6 p-4">
                                                <label class="text-muted x-small text-uppercase fw-bold d-block mb-3">Audit: Collateral Inventory</label>
                                                <table class="table table-sm table-borderless mb-0">
                                                    <thead class="bg-light rounded-3">
                                                        <tr>
                                                            <th class="ps-2 py-2 x-small text-muted text-uppercase">Item Description</th>
                                                            <th class="text-center py-2 x-small text-muted text-uppercase">Qty</th>
                                                            <th class="text-center py-2 x-small text-muted text-uppercase">Weight</th>
                                                            <th class="text-end pe-2 py-2 x-small text-muted text-uppercase">Valuation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($trans->items as $item)
                                                        <tr class="border-bottom border-light">
                                                            <td class="ps-2 py-2">
                                                                <div class="fw-bold text-dark small">{{ $item->product_name ?? ($item->product->name ?? 'Collateral') }}</div>
                                                            </td>
                                                            <td class="text-center py-2 small text-muted">{{ (int)$item->quantity }} pcs</td>
                                                            <td class="text-center py-2 small text-muted">{{ number_format($item->weight, 3) }}g</td>
                                                            <td class="text-end pe-2 py-2 fw-bold text-dark small"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($item->total ?? ($item->net_amount ?? $item->valuation), 2) }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            <!-- Column 3: Financial Liability Summary -->
                                            <div class="col-md-3 bg-primary bg-opacity-10 p-4 border-start border-primary border-opacity-10">
                                                <label class="text-muted x-small text-uppercase fw-bold d-block mb-3">Audit: Financial Liability</label>
                                                @if($trans->type === 'Pawn' && $trans->pawn_status === 'active')
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="x-small text-muted">Monthly ({{ $trans->interest_rate }}%)</span>
                                                        <span class="small fw-bold text-dark"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($trans->monthly_interest, 2) }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="x-small text-muted">Total Tenure ({{ $trans->tenure }}m)</span>
                                                        <span class="small fw-bold text-dark"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($trans->total_interest, 2) }}</span>
                                                    </div>
                                                    <hr class="my-3 opacity-10">
                                                    <div class="text-center p-3 bg-white rounded-4 shadow-sm border border-primary border-opacity-25">
                                                        <div class="x-small text-primary fw-bold text-uppercase mb-1">Final Redemption Value</div>
                                                        <div class="h5 fw-bold text-primary mb-0"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>{{ number_format($trans->final_redemption, 2) }}</div>
                                                    </div>
                                                @elseif($trans->type === 'Pawn' && $trans->pawn_status === 'redeemed')
                                                    <div class="h-100 d-flex flex-column justify-content-center text-center">
                                                        <div class="x-small text-success fw-bold text-uppercase mb-1">Total Settled Value</div>
                                                        <div class="h4 fw-bold text-success mb-0"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>{{ number_format($trans->final_redemption, 2) }}</div>
                                                        <span class="badge bg-success-subtle text-success rounded-pill mt-2 mx-auto px-3">REDEEMED IN FULL</span>
                                                    </div>
                                                @else
                                                    <div class="h-100 d-flex flex-column justify-content-center text-center">
                                                        <div class="x-small text-success fw-bold text-uppercase mb-1">Total Transaction Value</div>
                                                        <div class="h4 fw-bold text-success mb-0"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>{{ number_format($trans->amount, 2) }}</div>
                                                        <span class="badge bg-success-subtle text-success rounded-pill mt-2 mx-auto px-3">PAID IN FULL</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted bg-white">
                                    <i class="fa-solid fa-folder-open d-block fs-1 mb-3 opacity-25"></i>
                                    No transaction history found for this customer.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($transactions->hasPages())
            <div class="card-footer bg-white border-0 py-4 px-4 border-top">
                <div class="d-flex justify-content-center">
                    {{ $transactions->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Printable Statement -->
<div class="d-none d-print-block p-5">
    <div class="d-flex justify-content-between mb-5">
        <div>
            <h2 class="fw-bold">JEWELRY PRO</h2>
            <p>Customer Transaction Statement</p>
        </div>
        <div class="text-end">
            <h1 class="fw-bold">AUDIT REPORT</h1>
            <p>{{ $customer->name }} | {{ date('d/m/Y') }}</p>
        </div>
    </div>
    <hr>
    <div class="row my-4">
        <div class="col-6">
            <strong>Customer Details:</strong><br>
            {{ $customer->name }}<br>
            {{ $customer->phone }}<br>
            {{ $customer->address }}
        </div>
        <div class="col-6 text-end">
            <strong>Statement Period:</strong><br>
            All Time Transactions
        </div>
    </div>
    <table class="table w-100">
        <thead>
            <tr>
                <th>Date</th>
                <th>Reference</th>
                <th>Type</th>
                <th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $trans)
            <tr>
                <td>{{ $trans->date->format('d/m/Y') }}</td>
                <td>{{ $trans->reference }}</td>
                <td>{{ $trans->type }}</td>
                <td class="text-end">₹{{ number_format($trans->amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function updateClock() {
        const now = new Date();
        const options = { 
            day: '2-digit', 
            month: 'long', 
            year: 'numeric', 
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit', 
            hour12: true 
        };
        const timeString = now.toLocaleString('en-GB', options).replace(',', ' |');
        const clockElement = document.getElementById('auditClock');
        if (clockElement) {
            clockElement.innerText = timeString;
        }
    }
    setInterval(updateClock, 1000);
    updateClock();
});
</script>
@endsection
