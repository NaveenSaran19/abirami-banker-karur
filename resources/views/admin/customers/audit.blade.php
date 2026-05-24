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
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-body p-4">
                <div class="row g-4 align-items-center">
                    <!-- Column 1: Profile & ID -->
                    <div class="col-12 col-md-3 border-end text-center text-md-start">
                        <div class="d-flex flex-column flex-md-row align-items-center gap-3">
                            <div class="avatar-lg bg-primary text-white rounded-circle shadow d-flex align-items-center justify-content-center fw-bold fs-2" style="width: 70px; height: 70px; flex-shrink: 0;">
                                {{ substr($customer->name, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="fw-bold text-dark mb-1">{{ $customer->name }}</h4>
                                <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3">ID: #{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Communication Suite -->
                    <div class="col-12 col-md-3 border-end">
                        <div class="ps-md-2">
                            <label class="x-small fw-bold text-muted text-uppercase mb-2 d-block" style="font-size: 9px; letter-spacing: 0.05em;">Communication Suite</label>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fa-solid fa-phone text-primary me-2" style="font-size: 11px;"></i>
                                <span class="fw-bold text-dark small">{{ $customer->phone }}</span>
                            </div>
                            <div class="d-flex align-items-start">
                                <i class="fa-solid fa-house-chimney text-primary me-2 mt-1" style="font-size: 11px;"></i>
                                <span class="text-muted small" style="line-height: 1.3;">{{ $customer->address ?? 'No physical address' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Column 3: Verified KYC Identity -->
                    <div class="col-12 col-md-3 border-end">
                        <div class="ps-md-2">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="x-small fw-bold text-muted text-uppercase mb-0 d-block" style="font-size: 9px; letter-spacing: 0.05em;">Verified KYC Identity</label>
                                <button type="button" class="btn btn-link p-0 text-primary fw-bold x-small shadow-none border-0 text-decoration-none" id="editKycBtn" style="font-size: 10px;">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit KYC / Profile
                                </button>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="p-2 bg-light rounded-3 text-center">
                                        <div class="x-small text-muted text-uppercase mb-1" style="font-size: 7px;">Doc Type</div>
                                        <div class="fw-bold text-dark small" style="font-size: 11px;">{{ $customer->kyc_type ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 bg-light rounded-3 text-center">
                                        <div class="x-small text-muted text-uppercase mb-1" style="font-size: 7px;">Doc No.</div>
                                        <div class="fw-bold text-primary small font-monospace" style="font-size: 11px;">{{ $customer->kyc_no ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 4: Lifetime Portfolio Value -->
                    <div class="col-12 col-md-3">
                        <div class="ps-md-2">
                            <label class="x-small fw-bold text-muted text-uppercase mb-2 d-block" style="font-size: 9px; letter-spacing: 0.05em;">Lifetime Portfolio Value</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="bg-dark p-2 rounded-3 text-center text-white border border-secondary border-opacity-25">
                                        <div class="text-white text-opacity-50 mb-1" style="font-size: 7px; text-transform: uppercase;">Sales Value</div>
                                        <div class="fw-bold small" style="font-size: 11px;">₹{{ number_format($totalSaleAmount, 0) }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-dark p-2 rounded-3 text-center text-white border border-secondary border-opacity-25">
                                        <div class="text-white text-opacity-50 mb-1" style="font-size: 7px; text-transform: uppercase;">Pawn Value</div>
                                        <div class="fw-bold small" style="font-size: 11px;">₹{{ number_format($totalPawnAmount, 0) }}</div>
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
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-4 px-4">
                <div class="row align-items-center g-3">
                    <div class="col-md-5">
                        <h5 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-receipt me-2 text-primary"></i> Transaction Ledger</h5>
                    </div>
                    <div class="col-md-7">
                        <div class="row g-2 justify-content-md-end">
                            <div class="col-6 col-md-4">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="small text-muted fw-bold text-nowrap">Status:</span>
                                    <select id="pawnStatusSearch" class="form-select border-0 bg-light rounded-3 py-1 shadow-none small">
                                        <option value="active" selected>Active</option>
                                        <option value="redeemed">Redeemed</option>
                                        <option value="all">All</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6 col-md-5">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="small text-muted fw-bold text-nowrap">Product:</span>
                                    <select id="pawnProductSearch" class="form-select border-0 bg-light rounded-3 py-1 shadow-none small">
                                        <option value="">All Products</option>
                                        @php
                                            $uniqueProducts = $customer->pawns->flatMap(fn($p) => $p->items->pluck('product_name'))->unique()->sort();
                                        @endphp
                                        @foreach($uniqueProducts as $name)
                                            <option value="{{ strtolower($name) }}">{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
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
                            <tr class="border-bottom bg-white transaction-parent-row"
                                data-type="{{ $trans->type }}"
                                data-status="{{ $trans->type === 'Pawn' ? strtolower($trans->pawn_status) : 'active' }}"
                                data-product="{{ $trans->type === 'Pawn' && isset($trans->product_name) ? strtolower($trans->product_name) : '' }}">
                                <td class="ps-4 py-3 align-top">
                                    <div class="fw-bold text-dark">{{ $trans->date->format('d M, Y') }}</div>
                                    <div class="small text-muted">{{ $trans->date->format('h:i A') }}</div>
                                </td>
                                <td class="align-top"><span class="font-monospace fw-bold text-secondary">{{ $trans->reference }}</span></td>
                                <td class="align-top">
                                    <span class="badge {{ $trans->type === 'Sale' ? 'bg-success-subtle text-success' : 'bg-info-subtle text-info' }} rounded-pill px-3">
                                        {{ $trans->type }}
                                    </span>
                                    @if($trans->type === 'Pawn' && isset($trans->product_name))
                                        <div class="x-small text-muted mt-1"><i class="fa-solid fa-gem me-1 text-primary"></i>{{ $trans->product_name }}</div>
                                    @endif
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
                            <tr class="bg-light bg-opacity-25 border-bottom transaction-detail-row"
                                data-type="{{ $trans->type }}"
                                data-status="{{ $trans->type === 'Pawn' ? strtolower($trans->pawn_status) : 'active' }}"
                                data-product="{{ $trans->type === 'Pawn' && isset($trans->product_name) ? strtolower($trans->product_name) : '' }}">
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
                                                            <a href="{{ route('admin.pawn.redemption', ['ticket' => $trans->ticket_no, 'item_id' => $trans->pawn_item_id]) }}" class="btn btn-danger btn-sm w-100 rounded-pill fw-bold py-2 shadow-sm">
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
                                                <table class="table table-sm table-borderless align-middle mb-0" style="table-layout: fixed; width: 100%;">
                                                    <thead>
                                                        <tr class="bg-light text-muted x-small text-uppercase fw-bold border-bottom">
                                                            <th class="ps-2 py-2" style="width: 45%;">Item Description</th>
                                                            <th class="text-center py-2" style="width: 15%;">Qty</th>
                                                            <th class="text-center py-2" style="width: 20%;">Weight</th>
                                                            <th class="text-end pe-2 py-2" style="width: 20%;">Valuation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($trans->items as $item)
                                                        <tr class="border-bottom border-light">
                                                            <td class="ps-2 py-2" style="width: 45%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                                <div class="fw-bold text-dark small">{{ $item->product_name ?? ($item->product->name ?? 'Collateral') }}</div>
                                                            </td>
                                                            <td class="text-center py-2 small text-muted" style="width: 15%;">{{ (int)$item->quantity }} pcs</td>
                                                            <td class="text-center py-2 small text-muted" style="width: 20%;">{{ number_format($item->weight, 3) }}g</td>
                                                            <td class="text-end pe-2 py-2 fw-bold text-dark small" style="width: 20%;"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($item->total ?? ($item->net_amount ?? $item->valuation), 2) }}</td>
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
                                                        <span class="small fw-bold text-dark"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($trans->monthly_interest, 0) }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="x-small text-muted">Total Tenure ({{ $trans->tenure }}m)</span>
                                                        <span class="small fw-bold text-dark"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($trans->total_interest, 0) }}</span>
                                                    </div>
                                                    <hr class="my-3 opacity-10">
                                                    <div class="text-center p-3 bg-white rounded-4 shadow-sm border border-primary border-opacity-25">
                                                        <div class="x-small text-primary fw-bold text-uppercase mb-1">Final Redemption Value</div>
                                                        <div class="h5 fw-bold text-primary mb-0"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>{{ number_format($trans->final_redemption, 0) }}</div>
                                                    </div>
                                                @elseif($trans->type === 'Pawn' && $trans->pawn_status === 'redeemed')
                                                    <div class="h-100 d-flex flex-column justify-content-center text-center">
                                                        <div class="x-small text-success fw-bold text-uppercase mb-1">Total Settled Value</div>
                                                        <div class="h4 fw-bold text-success mb-0"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>{{ number_format($trans->final_redemption, 0) }}</div>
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
                            <tr id="noMatchingTransactions" style="display: none;">
                                <td colspan="6" class="text-center py-5 text-muted bg-white">
                                    <i class="fa-solid fa-magnifying-glass d-block fs-1 mb-3 opacity-25 text-warning"></i>
                                    No matching transactions found for the selected filter.
                                </td>
                            </tr>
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

<!-- Edit Customer Modal -->
<div class="modal fade" id="newCustomerModal" tabindex="-1" aria-labelledby="newCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0 py-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 p-2 rounded-3 me-3">
                        <i class="fa-solid fa-user-pen fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold" id="newCustomerModalLabel">Edit Profile & KYC</h5>
                        <p class="mb-0 small text-white-50">Customer ID: #{{ str_pad($customer->id, 5, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="newCustomerForm" novalidate>
                    <input type="hidden" id="modal_id" name="id" value="{{ $customer->id }}">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Full Name</label>
                            <input type="text" class="form-control bg-light border-0 py-2 rounded-3" id="modal_name" name="name" required placeholder="Enter customer full name" value="{{ $customer->name }}">
                            <div class="invalid-feedback x-small">Please enter customer full name.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Mobile Number</label>
                            <input type="tel" class="form-control bg-light border-0 py-2 rounded-3" id="modal_phone" name="phone" required placeholder="Enter 10-digit mobile number" maxlength="10" pattern="[0-9]{10}" value="{{ $customer->phone }}">
                            <div class="invalid-feedback x-small">Please enter a valid 10-digit mobile number.</div>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">KYC Type</label>
                            <select class="form-select bg-light border-0 py-2 rounded-3" id="modal_kyc_type" name="kyc_type">
                                <option value="Aadhar" {{ $customer->kyc_type == 'Aadhar' ? 'selected' : '' }}>Aadhar Card</option>
                                <option value="PAN" {{ $customer->kyc_type == 'PAN' ? 'selected' : '' }}>PAN Card</option>
                                <option value="VoterID" {{ $customer->kyc_type == 'VoterID' ? 'selected' : '' }}>Voter ID</option>
                                <option value="DrivingLicense" {{ $customer->kyc_type == 'DrivingLicense' ? 'selected' : '' }}>Driving License</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">KYC Number</label>
                            <input type="text" class="form-control bg-light border-0 py-2 rounded-3" id="modal_kyc_no" name="kyc_no" placeholder="Enter KYC number" value="{{ $customer->kyc_no }}">
                            <div class="invalid-feedback x-small" id="kycFeedback">Please enter a valid ID format.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Full Address</label>
                            <textarea class="form-control bg-light border-0 py-2 rounded-3" id="modal_address" name="address" rows="3" placeholder="Enter residential address">{{ $customer->address }}</textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light px-4 fw-bold text-muted border" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary px-4 fw-bold" id="saveModalCustomer">
                    <i class="fa-solid fa-save me-2"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- KYC Editing Logic ---
    const customerForm = document.getElementById('newCustomerForm');
    const modalEl = document.getElementById('newCustomerModal');
    const saveBtn = document.getElementById('saveModalCustomer');
    const editBtn = document.getElementById('editKycBtn');

    if (editBtn) {
        editBtn.addEventListener('click', function() {
            new bootstrap.Modal(modalEl).show();
        });
    }

    // Reset validation when modal opens
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function() {
            if (customerForm) {
                customerForm.classList.remove('was-validated');
            }
            updateKycValidation();
        });
    }

    if (saveBtn) {
        saveBtn.addEventListener('click', function(e) {
            customerForm.classList.add('was-validated');
            if (!customerForm.checkValidity()) {
                customerForm.reportValidity();
                return;
            }

            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';

            const formData = new FormData(customerForm);
            const data = {};
            formData.forEach((value, key) => data[key] = value);

            fetch("{{ route('admin.customers.store') }}", {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            })
            .then(async response => {
                const result = await response.json();
                if (response.ok && result.success) {
                    window.location.reload();
                } else {
                    let errorMsg = result.message || 'Error saving customer';
                    if (result.errors) {
                        errorMsg = Object.values(result.errors).flat().join('\n');
                    }
                    alert(errorMsg);
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = '<i class="fa-solid fa-save me-2"></i> Save Changes';
                }
            })
            .catch(error => {
                alert('Error: ' + error.message);
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="fa-solid fa-save me-2"></i> Save Changes';
            });
        });
    }

    // --- KYC Pattern Logic ---
    const kycTypeSelect = document.getElementById('modal_kyc_type');
    const kycNumberInput = document.getElementById('modal_kyc_no');

    const kycPatterns = {
        'Aadhar': { pattern: '^[0-9]{4}[ -]?[0-9]{4}[ -]?[0-9]{4}$', placeholder: '12-digit Number', hint: '12 digits (Ex: 1234 5678 9012)' },
        'PAN': { pattern: '^[A-Za-z]{5}[0-9]{4}[A-Za-z]{1}$', placeholder: 'ABCDE1234F', hint: 'Format: ABCDE1234F' },
        'VoterID': { pattern: '^[A-Za-z]{3}[0-9]{7}$', placeholder: 'ABC1234567', hint: 'Format: ABC1234567' },
        'DrivingLicense': { pattern: '.*', placeholder: 'Enter DL number', hint: 'Enter valid DL number' }
    };

    function updateKycValidation() {
        if (!kycTypeSelect || !kycNumberInput) return;
        const type = kycTypeSelect.value;
        const config = kycPatterns[type] || { pattern: '.*', placeholder: 'Enter number', hint: 'Please enter a valid format' };
        
        kycNumberInput.setAttribute('pattern', config.pattern);
        kycNumberInput.setAttribute('placeholder', config.placeholder);
        
        const feedback = document.getElementById('kycFeedback');
        if (feedback) feedback.textContent = config.hint;
    }

    if (kycTypeSelect) {
        kycTypeSelect.addEventListener('change', updateKycValidation);
        updateKycValidation(); // Init
    }

    // --- Transaction Filter Logic ---
    const productSearch = document.getElementById('pawnProductSearch');
    const statusSearch = document.getElementById('pawnStatusSearch');
    const parentRows = document.querySelectorAll('.transaction-parent-row');
    const detailRows = document.querySelectorAll('.transaction-detail-row');

    function filterAuditRows() {
        const productFilter = productSearch ? productSearch.value.toLowerCase() : '';
        const statusFilter = statusSearch ? statusSearch.value : 'active';

        let visibleCount = 0;
        parentRows.forEach((pRow, index) => {
            const dRow = detailRows[index];
            const status = pRow.dataset.status || 'active';
            const product = pRow.dataset.product || '';

            const matchesProduct = !productFilter || product.includes(productFilter);
            
            let matchesStatus = false;
            if (statusFilter === 'all') {
                matchesStatus = true;
            } else {
                matchesStatus = (status === statusFilter);
            }

            if (matchesProduct && matchesStatus) {
                pRow.style.display = '';
                if (dRow) dRow.style.display = '';
                visibleCount++;
            } else {
                pRow.style.display = 'none';
                if (dRow) dRow.style.display = 'none';
            }
        });

        const noMatchRow = document.getElementById('noMatchingTransactions');
        if (noMatchRow) {
            noMatchRow.style.display = (visibleCount === 0 && parentRows.length > 0) ? '' : 'none';
        }
    }

    if (productSearch) {
        productSearch.addEventListener('change', filterAuditRows);
    }
    if (statusSearch) {
        statusSearch.addEventListener('change', filterAuditRows);
    }

    // Run on initial load to default select active products
    filterAuditRows();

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
