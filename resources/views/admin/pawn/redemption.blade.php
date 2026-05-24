@extends('layouts.admin')

@section('title', 'Pawn Redemption')
@section('page_title', 'Pawn Redemption (அடகு மீட்பு)')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .custom-dropdown-menu {
        position: absolute !important;
        top: 100% !important;
        left: 0 !important;
        right: 0 !important;
        z-index: 1000;
        background-color: #fff;
        border-radius: 12px !important;
        border: none !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    /* Flatpickr Custom Styling */
    .flatpickr-input[readonly] { background-color: transparent !important; }
    .pawn-option {
        cursor: pointer;
        transition: all 0.2s;
        border-bottom: 1px solid #f8f9fa;
    }
    .pawn-option:hover {
        background-color: #f0f7ff;
        padding-left: 1.25rem !important;
    }
    .pawn-option:last-child { border-bottom: none; }
    .bg-light { background-color: #f8fafc !important; }
    @media print {
        @page { size: A4 portrait; margin: 0; }
        body * { visibility: hidden; }
        #redemptionPrintReceipt, #redemptionPrintReceipt * { visibility: visible; }
        #redemptionPrintReceipt { 
            position: absolute; 
            left: 0; 
            top: 0; 
            width: 100%; 
            padding: 40px;
            display: block !important;
        }
        .print-container { 
            width: 100%; 
            max-width: 800px; 
            margin: 0 auto; 
            background: white; 
            min-height: 1000px;
            position: relative;
        }
        .header-section { border-bottom: 3px solid #1a202c; padding-bottom: 15px; }
        .premium-table { border: 2px solid #1a202c !important; width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .premium-table thead th { background: #1a202c !important; color: white !important; padding: 12px 8px; font-size: 11px; text-transform: uppercase; border: 1px solid #1a202c !important; -webkit-print-color-adjust: exact; }
        .premium-table tbody td { padding: 12px 8px; font-size: 12px; border: 1px solid #e2e8f0 !important; }
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="row g-4">
        <!-- Search Section -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-1">தேடுதல் <small class="ms-1 opacity-50">Search Portal</small></h5>
                <p class="text-muted small mb-4">Search Customer by Name, Phone or Ticket</p>
                <form action="{{ route('admin.pawn.redemption') }}" method="GET" id="searchForm">
                    <div class="mb-3 position-relative">
                        <label class="form-label x-small fw-bold text-muted text-uppercase">Enter Name / Mobile / Ticket</label>
                        <div class="input-group bg-light rounded-3 p-1 border shadow-sm" id="searchGroup">
                            <span class="input-group-text bg-transparent border-0"><i class="fa-solid fa-magnifying-glass text-primary"></i></span>
                            <input type="text" id="pawnSearchInput" name="ticket" class="form-control border-0 bg-transparent py-2 shadow-none fw-bold" placeholder="Start typing name or number..." value="{{ $search }}" autocomplete="off">
                            <button class="btn btn-primary rounded-3 px-4 fw-bold" type="submit">Search</button>
                        </div>
                        
                        <ul class="dropdown-menu w-100 border-0 shadow-lg mt-1 overflow-auto custom-dropdown-menu" id="pawnResults" style="max-height: 350px; display: none;">
                            @foreach($activePawns as $p)
                                <li class="pawn-option dropdown-item py-2 px-3" 
                                    data-ticket="{{ $p->ticket_no }}" 
                                    data-name="{{ $p->customer->name }}" 
                                    data-phone="{{ $p->customer->phone }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-bold text-dark">{{ $p->customer->name }}</div>
                                            <div class="x-small text-muted">
                                                <i class="fa-solid fa-receipt me-1 opacity-50"></i>{{ $p->ticket_no }} 
                                                <span class="mx-2 text-light opacity-25">|</span>
                                                <i class="fa-solid fa-phone me-1 opacity-50"></i>{{ $p->customer->phone }}
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold text-primary small">₹{{ number_format($p->total_amount, 0) }}</div>
                                            <div class="x-small text-muted opacity-75">{{ $p->pawn_date->format('d/m/y') }}</div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        
                        <div class="form-text x-small mt-2"><i class="fa-solid fa-bolt me-1 text-warning"></i> Results will appear automatically as you type.</div>
                    </div>
                </form>

                @if($search && !$pawn)
                    <div class="alert alert-danger border-0 small mt-4 rounded-4 shadow-sm">
                        <div class="d-flex">
                            <i class="fa-solid fa-triangle-exclamation fs-4 me-3 mt-1 opacity-50"></i>
                            <div>
                                <div class="fw-bold">No Active Pawn Found</div>
                                <div class="opacity-75">தேடப்பட்ட தகவலுக்கு அடகு ஏதும் இல்லை (No active record for "{{ $search }}").</div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mt-5">
                    <p class="small fw-bold text-muted text-uppercase mb-3">மீட்பு வழிகாட்டி <small class="ms-1 opacity-50">Redemption Guide</small></p>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0"><i class="fa-solid fa-circle-check text-success"></i></div>
                        <div class="ms-3 small text-muted">செயலாக்கத்திற்கு முன் வாடிக்கையாளர் அடையாளத்தையும் பொருளின் எடையையும் சரிபார்க்கவும் (Verify customer ID & weight before processing).</div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0"><i class="fa-solid fa-calculator text-info"></i></div>
                        <div class="ms-3 small text-muted">வட்டி அடகு தேதியிலிருந்து மாத அடிப்படையில் கணக்கிடப்படுகிறது (Interest is calculated monthly from pawn date).</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Redemption Details Section -->
    <div class="col-12 col-lg-8">
        @if($pawn)
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-primary text-white py-3 px-4 border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-receipt me-2"></i> Ticket: {{ $pawn->ticket_no }}</h6>
                        <span class="badge bg-white text-primary rounded-pill px-3">{{ $pawn->pawn_date->format('d M Y') }}</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase mb-2">Customer Information</label>
                            <div class="p-3 bg-light rounded-3">
                                <h6 class="fw-bold mb-1 text-dark">{{ $pawn->customer->name }}</h6>
                                <p class="small text-muted mb-0"><i class="fa-solid fa-phone me-2"></i> {{ $pawn->customer->phone }}</p>
                                <p class="small text-muted mb-0"><i class="fa-solid fa-id-card me-2"></i> {{ $pawn->customer->kyc_type }}: {{ $pawn->customer->kyc_no }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase mb-2">Payment Lifecycle</label>
                            <div class="p-3 bg-white border rounded-4 shadow-sm h-100 position-relative overflow-hidden">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="text-success">
                                        <h6 class="fw-bold mb-0" style="font-size: 0.95rem;">{{ $pawn->paid_months_count }} Months</h6>
                                        <p class="x-small text-muted text-uppercase fw-bold mb-0" style="font-size: 9px;">Paid</p>
                                    </div>
                                    <div class="text-end">
                                        <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.95rem;">{{ $pawn->tenure_months }} Months</h6>
                                        <p class="x-small text-muted text-uppercase fw-bold mb-0" style="font-size: 9px;">Total</p>
                                    </div>
                                </div>
                                
                                <div class="progress rounded-pill mb-2" style="height: 8px; background-color: #f0f2f5;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                                         role="progressbar" 
                                         style="width: {{ min(100, ($pawn->paid_months_count / $pawn->tenure_months) * 100) }}%">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    @php
                                        $isFullyPaid = $pawn->paid_months_count >= $pawn->tenure_months;
                                    @endphp
                                    <span class="badge {{ $isFullyPaid ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' }} rounded-pill px-2 py-1" style="font-size: 9px; font-weight: 800;">
                                        {{ $isFullyPaid ? 'FULLY SETTLED' : 'REMAINING' }}
                                    </span>
                                    <span class="text-muted font-monospace" style="font-size: 10px;">{{ number_format(min(100, ($pawn->paid_months_count / $pawn->tenure_months) * 100), 1) }}%</span>
                                </div>

                                <!-- Subtle Decorative Background Icon -->
                                <i class="fa-solid fa-file-invoice-dollar position-absolute end-0 bottom-0 opacity-10 mb-n2 me-n2" style="font-size: 3.5rem;"></i>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="small fw-bold text-muted text-uppercase mb-2">Pawned Items</label>
                            <div class="table-responsive rounded-3 border">
                                <table class="table table-sm table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                            <th class="ps-3 py-2" width="60">Select</th>
                                            <th class="py-2">Item Name</th>
                                            <th class="text-center py-2">Qty (pcs)</th>
                                            <th class="text-center py-2">Weight (g)</th>
                                            <th class="text-center py-2">Rate (₹/g)</th>
                                            <th class="text-center py-2">Interest (%)</th>
                                            <th class="text-end py-2">Total (₹)</th>
                                            <th class="text-center py-2">Tenure (M)</th>
                                            <th class="pe-3 text-end py-2">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pawn->items as $item)
                                            <tr class="{{ $item->status === 'redeemed' ? 'bg-light opacity-75' : '' }}">
                                                <td class="ps-3 py-2 text-center">
                                                    @if($item->status === 'redeemed')
                                                        <i class="fa-solid fa-check text-success"></i>
                                                    @else
                                                        <input type="checkbox" class="form-check-input item-select-cb" value="{{ $item->id }}" data-principal="{{ $item->total }}">
                                                    @endif
                                                </td>
                                                <td class="py-2 fw-medium text-dark">{{ $item->product_name }}</td>
                                                <td class="text-center py-2 text-muted">{{ (int)$item->quantity }}</td>
                                                <td class="text-center py-2 text-muted">{{ number_format($item->weight, 3) }}</td>
                                                <td class="text-center py-2 text-muted">₹{{ number_format($item->rate, 2) }}</td>
                                                <td class="text-center py-2">
                                                    <div class="input-group input-group-sm justify-content-center mx-auto" style="width: 80px;">
                                                        <input type="number" class="form-control form-control-sm border-0 bg-light text-info fw-bold text-center item-interest-input" value="{{ $pawn->interest_rate }}" step="0.1" {{ $item->status === 'redeemed' ? 'disabled' : '' }}>
                                                        <span class="input-group-text bg-white border-0 text-info x-small px-1">%</span>
                                                    </div>
                                                </td>
                                                <td class="text-end py-2 fw-bold text-dark">₹{{ number_format($item->total, 2) }}</td>
                                                <td class="text-center py-2">
                                                    <div class="input-group input-group-sm justify-content-center mx-auto" style="width: 80px;">
                                                        <input type="number" class="form-control form-control-sm border-0 bg-light text-secondary fw-bold text-center item-tenure-input" value="{{ $pawn->tenure_months }}" {{ $item->status === 'redeemed' ? 'disabled' : '' }}>
                                                        <span class="input-group-text bg-white border-0 text-secondary x-small px-1">M</span>
                                                    </div>
                                                </td>
                                                <td class="pe-3 text-end py-2">
                                                    @if($item->status === 'redeemed')
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle small px-2">REDEEMED</span>
                                                    @else
                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle small px-2">ACTIVE</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Financial Panel Outside Table -->
                        <div class="col-12 mt-4">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: #f8fafc;">
                                <div class="row g-0">
                                    <!-- Left Section: Loan Parameters -->
                                    <div class="col-md-7 p-4 bg-white border-end border-light">
                                        <h6 class="text-muted small fw-bold text-uppercase mb-4 ls-1">Loan Parameters / கடன் விவரங்கள்</h6>
                                        
                                        <div class="row g-3">
                                            <!-- Pawn Date -->
                                            <div class="col-sm-6">
                                                <div class="p-3 rounded-3 border border-light bg-light h-100">
                                                    <label class="d-block small text-muted mb-1">Product Add Date <br><small>அடகு தேதி</small></label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" class="form-control border-0 bg-transparent text-dark fw-bold p-0" id="pawnDateInput" value="{{ $pawn->pawn_date->format('Y-m-d') }}">
                                                        <span class="input-group-text bg-transparent border-0 text-muted p-0"><i class="fa-solid fa-calendar-day"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Tenure & Remaining -->
                                            <div class="col-sm-6">
                                                <div class="p-3 rounded-3 border border-light bg-light h-100">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <label class="d-block small text-muted mb-1">Cycle Tenure <br><small>கால அளவு</small></label>
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" class="form-control border-0 bg-transparent text-dark fw-bold p-0 w-50" id="pawnTenure" value="{{ $pawn->tenure_months }}">
                                                                <span class="input-group-text bg-transparent border-0 text-muted p-0 small">Months</span>
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            <label class="d-block small text-primary mb-1">Remaining <br><small>மீதமுள்ளவை</small></label>
                                                            <span class="h5 fw-bold text-primary mb-0" id="remainingMonthsDisplay">{{ $pawn->contract_remaining }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Interest Rate -->
                                            <div class="col-sm-12">
                                                <div class="p-3 rounded-3 border border-primary border-opacity-10 bg-primary bg-opacity-5 d-flex justify-content-between align-items-center">
                                                    <div class="flex-grow-1">
                                                        <h6 class="fw-bold text-dark mb-0" style="letter-spacing: 0.5px; font-size: 0.95rem;">Monthly Interest Rate (%)</h6>
                                                        <small class="text-muted d-block mt-1">மாதாந்திர வட்டி விகிதம்</small>
                                                    </div>
                                                    <div class="bg-white rounded-3 px-3 py-2 shadow-sm border d-flex align-items-center" style="min-width: 130px;">
                                                        <input type="number" class="form-control border-0 bg-transparent text-primary fw-bold text-end p-0 pe-2 shadow-none" id="pawnInterestRate" value="{{ $pawn->interest_rate }}" step="0.1" style="font-size: 1.25rem;">
                                                        <span class="fw-bold text-primary fs-4">%</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Due Date -->
                                            <div class="col-sm-12">
                                                <div class="p-3 rounded-3 border border-light bg-white shadow-sm">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <label class="small text-muted mb-0">Redemption Date <br><small>மீட்பு தேதி</small></label>
                                                        <div class="input-group input-group-sm w-50">
                                                            <input type="text" class="form-control border-0 bg-transparent text-dark fw-bold text-end" id="pawnDueDate" value="{{ now()->format('Y-m-d') }}">
                                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="fa-solid fa-calendar-check text-primary"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Total Days -->
                                            <div class="col-sm-12">
                                                <div class="p-3 rounded-3 border border-light bg-white shadow-sm">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <label class="small text-muted mb-0">Total Days <br><small>மொத்த நாட்கள்</small></label>
                                                        <div class="d-flex align-items-center justify-content-end w-50">
                                                            <input type="number" class="form-control border-0 bg-light text-dark fw-bold text-end py-1 px-2 rounded w-50 shadow-none" id="pawnTotalDays" value="365">
                                                            <span class="ms-2 text-muted small fw-bold">Days</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Section: Settlement Analysis -->
                                    <div class="col-md-5 p-4 d-flex flex-column justify-content-between" style="background: #fdfdfd;">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start mb-4 border-bottom pb-2">
                                                <h6 class="text-muted small fw-bold text-uppercase ls-1 mb-0">Analysis / ஆய்வு</h6>
                                                <div class="text-end">
                                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 border border-primary border-opacity-10" id="totalDurationBadge">0 Months</span>
                                                </div>
                                            </div>
                                            
                                            <h6 class="text-muted small fw-bold text-uppercase mb-4 ls-1 text-md-end">Settlement Summary / தீர்வு சுருக்கம்</h6>
                                            
                                            <!-- Current Principal -->
                                            <div class="mb-4 text-md-end">
                                                <label class="d-block small text-muted mb-1">Adaku Principal (அசல்)</label>
                                                <div id="displayPrincipal" class="h4 fw-bold text-dark mb-0">₹{{ number_format($pawn->total_amount, 0) }}</div>
                                                <input type="hidden" id="pawnPrincipal" value="{{ $pawn->total_amount }}">
                                            </div>

                                            <!-- Outstanding Interest -->
                                            <div class="mb-4 text-md-end">
                                                <label class="d-block small text-primary fw-bold mb-1">Outstanding Interest (வட்டி)</label>
                                                <div id="displayInterest" class="h4 fw-bold text-primary mb-0">₹{{ number_format(round($pawn->interest_due), 0) }}</div>
                                                <input type="hidden" id="pawnInterestDue" value="{{ round($pawn->interest_due, 0) }}">
                                            </div>
                                        </div>

                                        <!-- Final Redemption CTA -->
                                        <div class="bg-primary p-4 rounded-4 shadow-lg text-white mt-auto">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span class="small opacity-75 fw-bold text-uppercase ls-1">Final Redemption <br><small>மீட்புத் தொகை</small></span>
                                                <i class="fa-solid fa-shield-check fs-4 opacity-50"></i>
                                            </div>
                                            <div class="input-group mb-4">
                                                <span class="input-group-text bg-transparent border-0 text-white fw-bold h3 mb-0 p-0 pe-2">₹</span>
                                                <input type="number" class="form-control border-0 bg-transparent text-white fw-black h1 mb-0 p-0" id="pawnFinalAmount" value="{{ round($pawn->grand_total, 0) }}" style="font-size: 2.5rem;">
                                            </div>
                                            <button class="btn btn-white btn-lg w-100 py-3 fw-bold rounded-3 shadow-sm border-0 text-primary" id="btnRedeem" data-id="{{ $pawn->id }}" style="background: white;">
                                                <i class="fa-solid fa-check-double me-2"></i> Confirm Settlement
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 d-flex align-items-center justify-content-center p-5">
                <div class="text-center py-5">
                    <i class="fa-solid fa-search-dollar text-primary opacity-25 mb-4" style="font-size: 5rem;"></i>
                    <h4 class="fw-bold text-dark">Ready for Redemption</h4>
                    <p class="text-muted">Enter a ticket number to begin the release process.</p>
                </div>
            </div>
        @endif
    </div>
</div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="successToast" class="toast border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex bg-success text-white rounded-3">
            <div class="toast-body p-3">
                <i class="fa-solid fa-circle-check me-2"></i> Pawn redeemed successfully!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@endsection

@section('modals')
<!-- Professional Printable Redemption Receipt -->
<div id="redemptionPrintReceipt" class="d-none">
    <div class="print-container">
        <!-- Header Section -->
        <div class="header-section mb-3">
            <div class="row align-items-center">
                <div class="col-7">
                    <div class="business-branding d-flex align-items-center mb-2">
                        @php $settings = App\Models\Setting::pluck('value', 'key')->toArray(); @endphp
                        @if(isset($settings['business_logo']) && $settings['business_logo'])
                            <img src="{{ asset('storage/' . $settings['business_logo']) }}" class="me-3" style="max-height: 45px;">
                        @endif
                        <h2 class="fw-bold text-primary mb-0" style="font-size: 18px;">{{ $settings['business_name'] ?? 'GOLDPRO ERP' }}</h2>
                    </div>
                    <div class="business-contact small">
                        <p class="mb-0 fw-bold">{{ $settings['business_address'] ?? 'Business Address Not Configured' }}</p>
                        <p class="mb-0"><i class="fa-solid fa-phone me-1"></i> {{ $settings['business_mobile'] ?? 'Contact Not Set' }}</p>
                    </div>
                </div>
                <div class="col-5 text-end">
                    <div class="invoice-label-box">
                        <h1 class="display-6 fw-bold text-uppercase mb-0" style="letter-spacing: 1px; font-size: 20px;">REDEMPTION RECEIPT</h1>
                        <p class="mt-1 mb-0 x-small text-muted fw-bold">அடகு மீட்பு சீட்டு</p>
                        <div class="mt-2">
                            <span class="badge bg-dark px-3 py-1 fs-6"># {{ $pawn->ticket_no ?? '' }}</span>
                        </div>
                        <p class="mt-2 mb-0 fw-bold small">Date: {{ now()->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Client & Summary Section -->
        <div class="row mb-4 mt-4">
            <div class="col-6">
                <div class="info-block">
                    <h6 class="text-uppercase text-muted fw-bold mb-2 border-bottom pb-1" style="font-size: 9px;">Customer Details</h6>
                    <h5 class="fw-bold mb-1" style="font-size: 14px;">{{ $pawn->customer->name ?? '' }}</h5>
                    <p class="mb-1 small"><i class="fa-solid fa-phone me-2 opacity-50"></i>{{ $pawn->customer->phone ?? 'N/A' }}</p>
                    <p class="mb-0 small"><i class="fa-solid fa-id-card me-2 opacity-50"></i>{{ $pawn->customer->kyc_type ?? '' }}: {{ $pawn->customer->kyc_no ?? '' }}</p>
                </div>
            </div>
            <div class="col-6 text-end">
                <div class="summary-box p-3 rounded-4 bg-light border">
                    <h6 class="text-uppercase text-muted fw-bold mb-2" style="font-size: 10px;">Final Redemption Amount</h6>
                    <h2 class="fw-bold text-primary mb-0" id="printFinalAmount">₹{{ number_format($pawn->grand_total ?? 0, 2) }}</h2>
                    <p class="mb-0 x-small fw-bold text-success">ACCOUNT CLOSED / RELEASED</p>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="table-section mb-4">
            <h6 class="text-uppercase text-muted fw-bold mb-2" style="font-size: 10px;">Released Collateral Items</h6>
            <table class="table table-bordered premium-table">
                <thead>
                    <tr>
                        <th class="text-center" width="50">#</th>
                        <th>ITEM DESCRIPTION</th>
                        <th class="text-center">QTY</th>
                        <th class="text-center">WEIGHT (g)</th>
                        <th class="text-end">VALUATION (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @if($pawn)
                    @foreach($pawn->items as $index => $item)
                    <tr data-id="{{ $item->id }}" class="print-item-row">
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $item->product_name }}</td>
                        <td class="text-center">{{ (int)$item->quantity }}</td>
                        <td class="text-center">{{ number_format($item->weight, 3) }}</td>
                        <td class="text-end fw-bold">₹{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Settlement Summary -->
        <div class="row">
            <div class="col-7">
                <div class="p-3 border rounded-4 bg-light-subtle h-100">
                    <h6 class="fw-bold text-uppercase border-bottom pb-2 mb-2" style="font-size: 10px;">Redemption Declaration</h6>
                    <p class="mb-0" style="font-size: 10px; line-height: 1.6;">
                        I, <strong>{{ $pawn->customer->name ?? '' }}</strong>, hereby acknowledge the receipt of all pawned items mentioned above in good condition. All financial obligations regarding Ticket #{{ $pawn->ticket_no ?? '' }} are settled in full.
                    </p>
                </div>
            </div>
            <div class="col-5">
                <table class="table table-sm table-borderless small mb-0">
                    <tr>
                        <td class="text-muted">Principal Amount:</td>
                        <td class="text-end fw-bold">₹{{ number_format($pawn->total_amount ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Interest Paid:</td>
                        <td class="text-end fw-bold" id="printInterestTotal">₹{{ number_format(($pawn->total_paid_interest ?? 0) + ($pawn->interest_due ?? 0), 2) }}</td>
                    </tr>
                    <tr class="border-top">
                        <td class="fw-bold">Total Settled:</td>
                        <td class="text-end fw-bold text-primary fs-5" id="printSettledTotal">₹{{ number_format($pawn->grand_total ?? 0, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Footer Signatures -->
        <div class="footer-section mt-5 pt-5">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; text-align: center; padding: 0 40px;">
                <div style="width: 200px;">
                    <div style="border-top: 2px solid #1a202c; margin-bottom: 8px;"></div>
                    <p class="fw-bold small mb-0">Customer Signature</p>
                    <p class="x-small text-muted" style="font-size: 8px;">(Sign on Receipt of Items)</p>
                </div>
                <div style="width: 200px;">
                    <div style="border-top: 2px solid #1a202c; margin-bottom: 8px;"></div>
                    <p class="fw-bold small mb-0">Authorized Signatory</p>
                    <p class="text-muted x-small" style="font-size: 9px; margin-top: 2px;">For {{ $settings['business_name'] ?? 'GOLDPRO ERP' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('pawnSearchInput');
    const resultsMenu = document.getElementById('pawnResults');
    const options = document.querySelectorAll('.pawn-option');
    const searchForm = document.getElementById('searchForm');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            let hasResults = false;
            
            const existingNoResults = resultsMenu.querySelector('.no-results');
            if (existingNoResults) existingNoResults.remove();

            if (query.length > 0) {
                resultsMenu.style.display = 'block';
                options.forEach(opt => {
                    const name = opt.dataset.name.toLowerCase();
                    const phone = opt.dataset.phone.toLowerCase();
                    const ticket = opt.dataset.ticket.toLowerCase();
                    
                    if (name.includes(query) || phone.includes(query) || ticket.includes(query)) {
                        opt.style.display = 'block';
                        hasResults = true;
                    } else {
                        opt.style.display = 'none';
                    }
                });
                
                if (!hasResults) {
                    const noResults = document.createElement('li');
                    noResults.className = 'dropdown-item py-3 text-center text-muted small no-results';
                    noResults.innerHTML = '<i class="fa-solid fa-search-minus d-block mb-1 fs-4 opacity-25"></i> No active pawns found';
                    resultsMenu.appendChild(noResults);
                }
            } else {
                resultsMenu.style.display = 'none';
            }
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !resultsMenu.contains(e.target)) {
                resultsMenu.style.display = 'none';
            }
        });
    }

    options.forEach(opt => {
        opt.addEventListener('click', function() {
            const ticket = this.dataset.ticket;
            searchInput.value = ticket;
            resultsMenu.style.display = 'none';
            searchForm.submit();
        });
    });

    // --- Redemption Calculation Logic ---
    const dateInp = document.getElementById('pawnDateInput');
    const rateInp = document.getElementById('pawnInterestRate');
    const tenureInp = document.getElementById('pawnTenure');
    const dueDateInp = document.getElementById('pawnDueDate');
    const totalDaysInp = document.getElementById('pawnTotalDays');
    const remainingDisplay = document.getElementById('remainingMonthsDisplay');
    const interestInp = document.getElementById('pawnInterestDue');
    const finalInp = document.getElementById('pawnFinalAmount');

    // Initialize Flatpickr for Pawn Date
    const fpPawnDate = flatpickr("#pawnDateInput", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d/m/Y",
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            updateRedemptionTotals('date');
        }
    });

    // Initialize Flatpickr for Due Date
    const fpDueDate = flatpickr("#pawnDueDate", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d/m/Y",
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            updateRedemptionTotals('dueDate');
        }
    });

    function parseLocalDate(dateStr) {
        if (!dateStr) return new Date();
        const parts = dateStr.split('-');
        if (parts.length === 3) {
            return new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
        }
        return new Date(dateStr);
    }

    function formatLocalDate(date) {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function isLeapYearIncluded(startDate, endDate) {
        let start = parseLocalDate(formatLocalDate(new Date(startDate)));
        let end = parseLocalDate(formatLocalDate(new Date(endDate)));
        if (start > end) {
            let temp = start;
            start = end;
            end = temp;
        }
        for (let y = start.getFullYear(); y <= end.getFullYear(); y++) {
            if ((y % 4 === 0 && y % 100 !== 0) || (y % 400 === 0)) {
                return true;
            }
        }
        return false;
    }

    function updateRedemptionTotals(source) {
        if (!dateInp || !rateInp || !interestInp || !finalInp) return;

        const start = parseLocalDate(dateInp.value);
        let rate = parseFloat(rateInp.value) || 0;
        let due = parseLocalDate(dueDateInp.value);
        
        let selectedPrincipal = 0;
        let anySelected = false;
        document.querySelectorAll('.item-select-cb:checked').forEach(cb => {
            selectedPrincipal += parseFloat(cb.dataset.principal) || 0;
            anySelected = true;
        });
        
        const originalPrincipal = anySelected ? selectedPrincipal : (parseFloat(document.getElementById('pawnPrincipal')?.value) || 0);
        
        // If partial redemption, scale the paid interest proportional to principal
        let totalPaidInterestBefore = parseFloat("{{ $pawn->total_paid_interest ?? 0 }}") || 0;
        if (anySelected && parseFloat(document.getElementById('pawnPrincipal')?.value) > 0) {
            totalPaidInterestBefore = totalPaidInterestBefore * (selectedPrincipal / parseFloat(document.getElementById('pawnPrincipal')?.value));
        }
        const cycleMonths = 12;

        if (source === 'date' || source === 'tenure') {
            let inputTenure = parseInt(tenureInp?.value) || 0;
            due = new Date(start);
            due.setMonth(due.getMonth() + inputTenure);
            // Update Flatpickr value
            fpDueDate.setDate(formatLocalDate(due));
        } else if (source === 'dueDate') {
            let monthsDiff = (due.getFullYear() - start.getFullYear()) * 12 + (due.getMonth() - start.getMonth());
            if (due.getDate() < start.getDate()) monthsDiff--;
            tenureInp.value = Math.max(0, monthsDiff);
        } else if (source === 'totalDays') {
            let inputDays = parseInt(totalDaysInp?.value) || 0;
            due = new Date(start);
            due.setDate(due.getDate() + inputDays);
            fpDueDate.setDate(formatLocalDate(due));
            
            let monthsDiff = (due.getFullYear() - start.getFullYear()) * 12 + (due.getMonth() - start.getMonth());
            if (due.getDate() < start.getDate()) monthsDiff--;
            tenureInp.value = Math.max(0, monthsDiff);
        }

        // Sync Total Days input if not the source of change
        if (source !== 'totalDays') {
            const diffMs = due - start;
            const computedDays = Math.max(0, Math.ceil(diffMs / (1000 * 60 * 60 * 24)));
            if (totalDaysInp) {
                totalDaysInp.value = computedDays;
            }
        }

        const currentTotalDays = parseInt(totalDaysInp?.value) || 0;

        // --- Granular Interest Calculation (Day-by-Day with 365-day Compounding) ---
        
        const totalDays = currentTotalDays;
        const daysInYear = 365;
        
        // 1. Calculate Full Months for UI Helpers
        let totalMonthsElapsed = (due.getFullYear() - start.getFullYear()) * 12 + (due.getMonth() - start.getMonth());
        if (due.getDate() < start.getDate()) totalMonthsElapsed--;
        
        // 2. Capitalize Principal every 365 days (1 Year)
        const cycles = Math.floor(Math.max(0, totalDays) / daysInYear);
        let compoundedPrincipal = originalPrincipal;
        
        // Yearly interest rate is Monthly Rate * 12
        const yearlyInterestRate = rate * 12;
        
        for (let i = 0; i < cycles; i++) {
            compoundedPrincipal += (compoundedPrincipal * yearlyInterestRate) / 100;
        }

        // 3. Calculate remaining days after full 365-day cycles
        const remainingDays = Math.max(0, totalDays % daysInYear);
        
        // 4. Daily Prorated Interest on the new compounded principal
        const dailyRate = yearlyInterestRate / daysInYear;
        const currentCycleInterest = (compoundedPrincipal * (dailyRate * remainingDays)) / 100;
        
        // 5. Total Accrued Interest (Compounded Cycles + Current Cycle)
        const totalAccruedInterest = (compoundedPrincipal - originalPrincipal) + currentCycleInterest;
        
        // 6. Net Interest Due (Subtract already paid interest)
        // Total amount required to close the loan
        const finalSettlementAmount = originalPrincipal + totalAccruedInterest - totalPaidInterestBefore;
        
        // The displayed interest should be whatever makes `compoundedPrincipal + displayedInterest = finalSettlementAmount`
        let interestDueValue = finalSettlementAmount - compoundedPrincipal;

        const displayPrincipalSpan = document.getElementById('displayPrincipal');
        if (displayPrincipalSpan) {
            displayPrincipalSpan.innerHTML = `₹${Math.round(compoundedPrincipal).toLocaleString()} ${cycles > 0 ? '<small class="text-primary fw-normal ms-2">(New Principal)</small>' : ''}`;
        }

        // UI Helpers
        const remainderMonths = totalMonthsElapsed % cycleMonths;
        if (remainingDisplay) {
            remainingDisplay.textContent = Math.max(0, cycleMonths - remainderMonths);
        }
        
        if (source === 'rate' || source === 'date' || source === 'tenure' || source === 'dueDate' || source === 'totalDays' || source === 'init') {
            interestInp.value = Math.round(Math.max(0, interestDueValue));
            finalInp.value = Math.round(finalSettlementAmount);
        } else if (source === 'interest') {
            let customInterest = parseFloat(interestInp.value) || 0;
            finalInp.value = Math.round(compoundedPrincipal + customInterest);
        } else if (source === 'final') {
            let customFinal = parseFloat(finalInp.value) || 0;
            interestInp.value = Math.round(Math.max(0, customFinal - compoundedPrincipal));
        }

        const displayInterestSpan = document.getElementById('displayInterest');
        if (displayInterestSpan && interestInp) {
            const currentInterestVal = parseFloat(interestInp.value) || 0;
            displayInterestSpan.textContent = `₹${Math.round(currentInterestVal).toLocaleString()}`;
        }

        // Duration Analysis (Years & Months & Days)
        const totalYears = Math.floor(Math.max(0, totalMonthsElapsed) / 12);
        const remMonths = Math.max(0, totalMonthsElapsed % 12);
        let durationText = "";
        if (totalYears > 0) {
            durationText += `${totalYears} Year${totalYears > 1 ? 's' : ''}`;
            if (remMonths > 0) durationText += `, ${remMonths} Month${remMonths > 1 ? 's' : ''}`;
        } else {
            durationText = `${Math.max(0, totalMonthsElapsed)} Month${totalMonthsElapsed !== 1 ? 's' : ''}`;
        }
        durationText += ` (${currentTotalDays} Days)`;
        const durationBadge = document.getElementById('totalDurationBadge');
        if (durationBadge) durationBadge.textContent = durationText;

        const updatedInterestDue = parseFloat(interestInp.value) || 0;
        const updatedFinal = parseFloat(finalInp.value) || 0;

        document.getElementById('printFinalAmount').textContent = '₹' + Math.round(updatedFinal).toLocaleString();
        document.getElementById('printSettledTotal').textContent = '₹' + Math.round(updatedFinal).toLocaleString();
        document.getElementById('printInterestTotal').textContent = '₹' + Math.round(totalPaidInterestBefore + updatedInterestDue).toLocaleString();
    }

    if (rateInp) rateInp.addEventListener('input', () => updateRedemptionTotals('rate'));
    if (tenureInp) tenureInp.addEventListener('input', () => updateRedemptionTotals('tenure'));
    if (interestInp) interestInp.addEventListener('input', () => updateRedemptionTotals('interest'));
    if (finalInp) finalInp.addEventListener('input', () => updateRedemptionTotals('final'));
    if (totalDaysInp) totalDaysInp.addEventListener('input', () => updateRedemptionTotals('totalDays'));

    // --- Pre-select product from URL item_id parameter ---
    const urlParams = new URLSearchParams(window.location.search);
    const targetItemId = urlParams.get('item_id');
    if (targetItemId) {
        const checkbox = document.querySelector(`.item-select-cb[value="${targetItemId}"]`);
        if (checkbox) {
            checkbox.checked = true;
        }
    }

    updateRedemptionTotals('init');

    // --- Checkbox Selection Logic ---
    document.querySelectorAll('.item-select-cb').forEach(cb => {
        cb.addEventListener('change', function() {
            updateRedemptionTotals('init');
        });
    });

    // --- Sync Table Inputs with Global Inputs ---
    document.querySelectorAll('.item-interest-input').forEach(inp => {
        inp.addEventListener('input', function() {
            if (rateInp) {
                rateInp.value = this.value;
                updateRedemptionTotals('rate');
                document.querySelectorAll('.item-interest-input').forEach(other => { if(other !== this) other.value = this.value; });
            }
        });
    });

    document.querySelectorAll('.item-tenure-input').forEach(inp => {
        inp.addEventListener('input', function() {
            if (tenureInp) {
                tenureInp.value = this.value;
                updateRedemptionTotals('tenure');
                document.querySelectorAll('.item-tenure-input').forEach(other => { if(other !== this) other.value = this.value; });
            }
        });
    });

    const btnRedeem = document.getElementById('btnRedeem');
    const successToast = new bootstrap.Toast(document.getElementById('successToast'));

    if (btnRedeem) {
        btnRedeem.addEventListener('click', function() {
            const id = this.dataset.id;
            if (confirm('Are you sure you want to process this redemption?')) {
                this.disabled = true;
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

                fetch("{{ route('admin.pawn.redeem', ['id' => ':id']) }}".replace(':id', id), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ 
                        pawn_date: document.getElementById('pawnDateInput').value,
                        tenure_months: document.getElementById('pawnTenure').value,
                        interest_rate: document.getElementById('pawnInterestRate').value,
                        interest_due: document.getElementById('pawnInterestDue').value,
                        final_amount: document.getElementById('pawnFinalAmount').value,
                        item_ids: Array.from(document.querySelectorAll('.item-select-cb:checked')).map(cb => cb.value)
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        successToast.show();
                        
                        // Filter printed items if partial redemption
                        const checkedIds = Array.from(document.querySelectorAll('.item-select-cb:checked')).map(cb => cb.value);
                        if (checkedIds.length > 0) {
                            const printRows = document.querySelectorAll('.print-item-row');
                            printRows.forEach(row => {
                                if (!checkedIds.includes(row.dataset.id)) {
                                    row.style.display = 'none';
                                }
                            });
                        }

                        setTimeout(() => {
                            window.print();
                            window.location.reload();
                        }, 800);
                    } else {
                        alert('Error: ' + data.message);
                        this.disabled = false;
                        this.innerHTML = '<i class="fa-solid fa-check-double me-2"></i> Confirm Settlement';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Network Error occurred.');
                    this.disabled = false;
                    this.innerHTML = '<i class="fa-solid fa-check-double me-2"></i> Confirm Settlement';
                });
            }
        });
    }
});
</script>
@endsection
