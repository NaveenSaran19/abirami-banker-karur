@extends('layouts.admin')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .flatpickr-input {
        background-color: transparent !important;
        cursor: pointer;
    }
</style>
@endsection

@section('title', 'Financial Settlement Control - ' . $customer->name)
@section('page_title', 'Financial Settlement Control (நிதிக் கட்டுப்பாடு)')

@section('content')
<div class="row g-4 no-print mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold text-dark mb-0">Financial Settlement Control: <span class="text-primary">{{ $customer->name }}</span></h4>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-bold">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Registry
            </a>
        </div>
    </div>
</div>

<div class="container-fluid px-0">
    <div class="row g-4">
        <!-- Top Row: Customer Info, Portfolio Summary, Audit Filters (Side-by-Side) -->
        <div class="col-12 no-print mb-4">
            <div class="row g-4">
                <!-- 1. Customer Info -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold text-muted text-uppercase small mb-0">வாடிக்கையாளர் விவரம் <br><small class="opacity-50">Customer Info</small></h6>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold" id="editKycBtn" style="font-size: 10px;">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit KYC / Profile
                                </button>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm bg-primary-subtle text-primary rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark fs-5">{{ $customer->name }}</div>
                                    <div class="small text-muted">{{ $customer->phone }}</div>
                                </div>
                            </div>
                            <div class="small text-muted mb-2">
                                <i class="fa-solid fa-location-dot me-2 text-danger"></i> {{ $customer->address }}
                            </div>
                            <div class="d-flex gap-2 mt-2 pt-2 border-top border-light align-items-center">
                                <span class="x-small text-muted fw-bold" style="font-size: 10px;">KYC Status:</span>
                                @if($customer->kyc_no)
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2 fw-bold font-monospace" style="font-size: 9px;">
                                        {{ $customer->kyc_type }}: {{ $customer->kyc_no }}
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2 fw-bold" style="font-size: 9px;">
                                        Pending KYC
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Portfolio Summary -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 bg-primary text-white h-100 overflow-hidden position-relative">
                        <div class="card-body p-4 position-relative z-1">
                            <h6 class="text-white-50 text-uppercase small fw-bold mb-3">தொகுப்பு சுருக்கம் <br><small class="opacity-50">Portfolio Summary</small></h6>
                            <div class="mb-3">
                                <label class="d-block small text-white-50 mb-1" style="font-size: 11px;">மொத்த தற்போதைய அசல் (Total Current Principal)</label>
                                <h3 class="fw-bold mb-0" style="font-size: 24px;">₹{{ number_format(round($totalPrincipal), 0) }}</h3>
                            </div>
                            <div class="mb-0">
                                <label class="d-block small text-white-50 mb-1" style="font-size: 11px;">மீதமுள்ள வட்டி (Remaining Interest Due)</label>
                                <h3 class="fw-bold mb-0 text-warning" style="font-size: 24px;">₹{{ number_format(round($totalRemainingInterest), 0) }}</h3>
                            </div>
                        </div>
                        <i class="fa-solid fa-indian-rupee-sign position-absolute bottom-0 end-0 me-n2 mb-n2 opacity-10" style="font-size: 5rem;"></i>
                    </div>
                </div>

                <!-- 3. Audit Filters -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-muted text-uppercase small mb-3">தணிக்கை வடிகட்டிகள் <br><small class="opacity-50">Audit Filters</small></h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-muted mb-1">Status</label>
                                    <select id="pawnStatusSearch" class="form-select border-0 bg-light rounded-3 py-2 shadow-none">
                                        <option value="active" selected>Active</option>
                                        <option value="redeemed">Redeemed</option>
                                        <option value="all">All</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-muted mb-1">Product</label>
                                    <select id="pawnProductSearch" class="form-select border-0 bg-light rounded-3 py-2 shadow-none">
                                        <option value="">All Items</option>
                                        @php
                                            $uniqueProducts = $pawns->flatMap(fn($p) => $p->items->pluck('product_name'))->unique()->sort();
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
        </div>

        <!-- Main Content: Full-Width Pawn Cards List -->
        <div class="col-12">
            <div id="interestContent">
                @forelse($pawns as $index => $pawn)
                @php
                    $cardAccents = ['primary', 'info', 'success', 'warning', 'danger'];
                    $accent = $cardAccents[$index % count($cardAccents)];
                    $remainingTenure = $pawn->tenure - count($pawn->paid_months);
                    $remainingInterest = $pawn->remaining_interest_custom;
                    $itemNames = $pawn->items->pluck('product_name')->join(', ');
                    $isRedeemed = strtolower($pawn->status) === 'redeemed';
                    
                    $displayRemainingInterest = $isRedeemed ? 0 : $remainingInterest;
                    $displayRemainingTenure = $isRedeemed ? 0 : $remainingTenure;
                    
                    $isTenureComplete = $pawn->months >= $pawn->tenure;
                    $activePrincipal = $isTenureComplete ? $pawn->compounded_principal : $pawn->principal;
                    $activeMonthlyInterest = $isTenureComplete ? (($activePrincipal * $pawn->rate) / 100) : $pawn->monthly_interest;
                    
                    $displayRemainingPrincipal = $isRedeemed ? 0 : $activePrincipal;
                    $displayPrincipalCollected = $isRedeemed ? $pawn->original_principal : $pawn->principal_paid;
                @endphp
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden border-start border-5 border-{{ $accent }} pawn-analysis-card" 
                    data-items="{{ strtolower($itemNames) }}" 
                    data-status="{{ $isRedeemed ? 'redeemed' : 'active' }}"
                    data-ticket="{{ $pawn->ticket_no }}"
                    data-paid-months="{{ json_encode($pawn->paid_months) }}"
                    data-monthly-interest="{{ $activeMonthlyInterest }}"
                    data-monthly-schedule="{{ json_encode($pawn->monthly_schedule) }}"
                    data-original-principal="{{ $displayRemainingPrincipal }}"
                    data-principal-paid="{{ $displayPrincipalCollected }}"
                    data-remaining-interest="{{ $displayRemainingInterest }}">
                    <div class="card-header bg-white border-0 py-3 px-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-dark fs-5"><i class="fa-solid fa-ticket me-2 text-{{ $accent }}"></i>{{ $pawn->ticket_no }}</span>
                                @if(strtolower($pawn->status) === 'redeemed')
                                    <span class="badge bg-success text-white ms-2 rounded-pill shadow-sm">REDEEMED</span>
                                @else
                                    <span class="badge bg-{{ $accent }}-subtle text-{{ $accent }} ms-2 rounded-pill">Active</span>
                                @endif
                            </div>
                            <div class="text-end">
                                <div class="x-small text-muted text-uppercase fw-bold ls-1" style="font-size: 9px;">Product Add Date <br><small>அடகு தேதி</small></div>
                                <span class="text-dark fw-bold">{{ $pawn->pawn_date->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-4 py-3">
                        <div class="row g-4 mb-4">
                            <!-- Financial Summary -->
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 bg-light h-100 border border-light shadow-xs">
                                    <h6 class="text-muted text-uppercase small fw-bold mb-3">அடகு பொருட்கள் <br><small class="opacity-50">Collateral Items</small></h6>
                                    @foreach($pawn->items as $item)
                                    <div class="bg-white rounded-3 p-3 mb-3 border shadow-sm item-detail-card">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="fw-bold text-dark d-flex align-items-center">
                                                <i class="fa-solid fa-gem text-{{ $accent }} me-2 opacity-75"></i> 
                                                <span>{{ $item->product_name }}</span>
                                            </div>
                                            <span class="badge bg-light text-dark border px-2 py-1">{{ (int)$item->quantity }} pcs</span>
                                        </div>
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <div class="p-2 bg-light rounded-3 text-center">
                                                    <div class="x-small text-muted text-uppercase fw-bold mb-1" style="font-size: 9px;">Weight</div>
                                                    <div class="fw-bold text-dark small">{{ number_format($item->weight, 3) }}g</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="p-2 bg-light rounded-3 text-center">
                                                    <div class="x-small text-muted text-uppercase fw-bold mb-1" style="font-size: 9px;">Rate (₹/g)</div>
                                                    <div class="fw-bold text-dark small">₹{{ number_format($item->rate, 2) }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top border-light">
                                            <span class="text-muted x-small text-uppercase fw-bold">Item Value</span>
                                            <span class="fw-bold text-primary">₹{{ number_format($item->total, 2) }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                    <div class="mt-3 pt-2 border-top border-white">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="small text-muted">அசல் தொகை (Current Principal)</span>
                                            <span class="fw-bold text-dark">₹{{ number_format($displayRemainingPrincipal, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-1">
                                            <span class="small text-muted">மாதாந்திர வட்டி (Monthly Interest Rate)</span>
                                            <span class="fw-bold text-primary">{{ $pawn->rate }}% / month</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Stats -->
                            <div class="col-md-3">
                                @php
                                    $principalCollected = max(0, $pawn->original_principal - $pawn->principal);
                                @endphp
                                <div class="d-flex flex-column gap-3">
                                    <!-- Interest Group Container -->
                                    <div class="p-3 bg-white rounded-4 border shadow-xs">
                                        <div class="x-small text-muted text-uppercase fw-extrabold mb-2 pb-1 border-bottom" style="font-size: 8.5px; letter-spacing: 0.5px; font-weight: 800;"><i class="fa-solid fa-percent me-1 text-success"></i>வட்டி விவரம் (Interest Details)</div>
                                        <div class="d-flex flex-column gap-2">
                                            <!-- Interest Collected -->
                                            <div class="p-2 px-3 rounded-3 bg-success-subtle border border-success-subtle shadow-sm">
                                                <div class="x-small text-success text-uppercase fw-bold mb-1" style="font-size: 9px; line-height: 1.1; font-weight: 700;">வசூலிக்கப்பட்ட வட்டி <br><small style="font-size: 7.8px; font-weight: 700;">Interest Collected</small></div>
                                                <div class="fw-bold text-success mb-1" style="font-size: 16px; font-weight: 800;">₹{{ number_format(round($pawn->paid_amount), 0) }}</div>
                                                <div class="x-small text-success-emphasis animate__animated animate__fadeIn" style="font-size: 8.5px; font-weight: 700;">{{ count($pawn->paid_months) }} Months Settled</div>
                                            </div>
                                            <!-- Remaining Interest -->
                                            <div class="p-2 px-3 rounded-3 bg-{{ ($remainingInterest > 0 && !$isRedeemed) ? 'danger' : 'light' }}-subtle border border-{{ ($remainingInterest > 0 && !$isRedeemed) ? 'danger' : 'light' }}-subtle shadow-sm">
                                                <div class="x-small text-{{ ($remainingInterest > 0 && !$isRedeemed) ? 'danger' : 'muted' }} text-uppercase fw-bold mb-1" style="font-size: 9px; line-height: 1.1; font-weight: 700;">மீதமுள்ள வட்டி <br><small style="font-size: 7.8px; font-weight: 700;">Remaining Interest</small></div>
                                                <div class="fw-bold text-{{ ($remainingInterest > 0 && !$isRedeemed) ? 'danger' : 'dark' }} mb-1 remaining-interest-box-display animate__animated animate__fadeIn" style="font-size: 16px; font-weight: 800;">₹{{ number_format(round($displayRemainingInterest), 0) }}</div>
                                                <div class="x-small text-{{ ($remainingInterest > 0 && !$isRedeemed) ? 'danger' : 'muted' }}-emphasis" style="font-size: 8.5px; font-weight: 700;">{{ $displayRemainingTenure }} Months Pending</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Principal Group Container -->
                                    <div class="p-3 bg-white rounded-4 border shadow-xs">
                                        <div class="x-small text-muted text-uppercase fw-extrabold mb-2 pb-1 border-bottom" style="font-size: 8.5px; letter-spacing: 0.5px; font-weight: 800;"><i class="fa-solid fa-coins me-1 text-warning"></i>அசல் விவரம் (Principal Details)</div>
                                        <div class="d-flex flex-column gap-2">
                                            <!-- Principal Collected -->
                                            <div class="p-2 px-3 rounded-3 bg-info-subtle border border-info-subtle shadow-sm">
                                                <div class="x-small text-info text-uppercase fw-bold mb-1" style="font-size: 9px; line-height: 1.1; font-weight: 700;">வசூலிக்கப்பட்ட அசல் <br><small style="font-size: 7.8px; font-weight: 700;">Principal Collected</small></div>
                                                <div class="fw-bold text-info mb-1 principal-collected-display animate__animated animate__fadeIn" style="font-size: 16px; font-weight: 800;">₹{{ number_format($displayPrincipalCollected, 2) }}</div>
                                                <div class="x-small text-info-emphasis" style="font-size: 8.5px; font-weight: 700;">Paid to Date</div>
                                            </div>
                                            <!-- Remaining Principal -->
                                            <div class="p-2 px-3 rounded-3 bg-{{ $isRedeemed ? 'success' : 'warning' }}-subtle border border-{{ $isRedeemed ? 'success' : 'warning' }}-subtle shadow-sm">
                                                <div class="x-small text-{{ $isRedeemed ? 'success' : 'warning-emphasis' }} text-uppercase fw-bold mb-1" style="font-size: 9px; line-height: 1.1; font-weight: 700;">மீதமுள்ள அசல் <br><small style="font-size: 7.8px; font-weight: 700;">Remaining Principal</small></div>
                                                <div class="fw-bold text-{{ $isRedeemed ? 'success' : 'warning-emphasis' }} mb-1 principal-remaining-display animate__animated animate__fadeIn" style="font-size: 16px; font-weight: 800;">₹{{ number_format($displayRemainingPrincipal, 2) }}</div>
                                                <div class="x-small text-{{ $isRedeemed ? 'success' : 'warning-emphasis' }}" style="font-size: 8.5px; font-weight: 700;">Outstanding Bal</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Monthly Aduku List -->
                            <div class="col-md-5">
                                <div class="p-3 bg-white rounded-4 border shadow-xs h-100 d-flex flex-column">
                                    <h6 class="text-muted text-uppercase small fw-bold mb-3 pb-1 border-bottom" style="font-size: 11px; letter-spacing: 0.5px;"><i class="fa-solid fa-calendar-days me-1 text-primary"></i>மாதாந்திர அட்டவணை (Monthly Schedule - Aduku)</h6>
                                    <div class="pawn-schedule overflow-auto pe-2 flex-grow-1" style="max-height: 420px;" data-tenure="{{ $pawn->tenure }}">
                                    @for($i = 1; $i <= $pawn->tenure; $i++)
                                    @php
                                        $isPaid = in_array($i, $pawn->paid_months);
                                        $isOverdue = $i <= $pawn->months;
                                        $targetDate = $pawn->pawn_date->copy()->addMonths($i);
                                    @endphp
                                    <div class="p-2 mb-2 rounded-3 border-start border-4 border-{{ $isPaid ? 'success' : ($isOverdue ? 'danger' : $accent) }} shadow-xs bg-white" style="font-size: 11px;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                            <div class="mb-1">
                                                <div class="no-print">
                                                    <input type="text" class="form-control form-control-sm border-0 p-0 fw-bold bg-transparent text-dark schedule-date-input" 
                                                        value="{{ $targetDate->format('d/m/Y') }}" 
                                                        style="font-size: 12px; width: 105px; cursor: pointer;">
                                                </div>
                                                <span class="d-none d-print-inline fw-bold text-dark schedule-date-print-label" style="font-size: 11px;">
                                                    {{ $targetDate->format('d/m/Y') }}
                                                </span>
                                            </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge {{ $isPaid ? 'bg-success' : ($isOverdue ? 'bg-danger' : 'bg-light text-muted') }} rounded-pill" style="font-size: 9px;">Month {{ $i }}</span>
                                                    <span class="fw-bold text-primary schedule-month-interest">₹{{ number_format(round($pawn->monthly_schedule[$i] ?? $pawn->monthly_interest), 0) }}</span>
                                                </div>
                                            </div>
                                            @if($isPaid || $isRedeemed)
                                                <div class="d-flex align-items-center gap-2 no-print">
                                                    <span class="badge bg-success-subtle text-success px-2 py-1" style="font-size: 9px;"><i class="fa-solid fa-check-circle me-1"></i> {{ $isRedeemed ? 'SETTLED' : 'PAID' }}</span>
                                                    @if(!$isRedeemed)
                                                        <button class="btn btn-link p-0 x-small text-danger undo-month-btn" 
                                                            data-ticket="{{ $pawn->ticket_no }}" 
                                                            data-month="{{ $i }}" 
                                                            data-item-id="{{ $pawn->items->first()->id }}" title="Undo Payment">
                                                            <i class="fa-solid fa-rotate-left"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            @else
                                                <button class="btn btn-{{ $isOverdue ? 'danger' : 'outline-primary' }} btn-xs px-2 py-0 fw-bold rounded-pill pay-month-btn no-print" 
                                                    data-ticket="{{ $pawn->ticket_no }}" 
                                                    data-month="{{ $i }}" 
                                                    data-amount="{{ $pawn->monthly_schedule[$i] ?? $pawn->monthly_interest }}" data-item-id="{{ $pawn->items->first()->id }}"
                                                    @if($isTenureComplete) disabled style="opacity: 0.5; cursor: not-allowed;" @endif>
                                                    {{ $isOverdue ? 'PAY DUE' : 'PAY EARLY' }}
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        </div>

                        <!-- Dedicated Full-Width Settlement Matrix -->
                        <div class="mb-4">
                            <div class="p-3 rounded-4 bg-white border border-light shadow-sm pawn-principal-box" data-principal="{{ $displayRemainingPrincipal }}" data-rate="{{ $pawn->rate }}">
                                <div class="row g-3 align-items-center text-center">
                                    <!-- Current Principal -->
                                    <div class="col-md-2 text-md-start border-md-end border-light">
                                        <span class="x-small text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 8.5px; letter-spacing: 0.5px;">அசல் தொகை (Current Principal)</span>
                                        <span class="fw-bold text-dark fs-5">₹{{ number_format($displayRemainingPrincipal, 2) }}</span>
                                    </div>
                                    
                                    <!-- Pay Principal Input Box -->
                                    <div class="col-md-3 border-md-end border-light no-print">
                                        <span class="x-small text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 8.5px; letter-spacing: 0.5px;">அசல் செலுத்துகை (Pay Principal)</span>
                                        @if($isRedeemed)
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-bold animate__animated animate__fadeIn" style="font-size: 11px;">
                                                <i class="fa-solid fa-circle-check me-1"></i> FULLY SETTLED
                                            </span>
                                        @else
                                            <div class="d-flex align-items-center justify-content-center gap-2 mx-auto" style="max-width: 250px;">
                                                <div class="input-group shadow-xs" style="width: 135px; height: 32px;">
                                                    <span class="input-group-text bg-light text-muted border-0 fw-bold fs-6 py-0 px-2">₹</span>
                                                    <input type="number" class="form-control border-0 bg-light text-end fw-bold shadow-none pay-principal-input fs-6 py-0" placeholder="0" value="">
                                                </div>
                                                
                                                <button class="btn btn-success btn-sm rounded-pill fw-bold text-white save-principal-btn shadow-sm flex-shrink-0" 
                                                    data-ticket="{{ $pawn->ticket_no }}" 
                                                    data-item-id="{{ $pawn->items->first() ? $pawn->items->first()->id : '' }}" 
                                                    title="Save Principal Payment"
                                                    style="display: none; height: 32px; width: 32px; padding: 0; line-height: 32px; text-align: center;">
                                                    <i class="fa-solid fa-floppy-disk"></i>
                                                </button>
                                                
                                                @if($pawn->principal_paid > 0)
                                                <button class="btn btn-outline-danger btn-sm rounded-pill fw-bold undo-principal-btn shadow-sm flex-shrink-0" 
                                                    data-ticket="{{ $pawn->ticket_no }}" 
                                                    data-item-id="{{ $pawn->items->first() ? $pawn->items->first()->id : '' }}" 
                                                    title="Undo Last Principal Payment"
                                                    style="height: 32px; width: 32px; padding: 0; line-height: 32px; text-align: center;">
                                                    <i class="fa-solid fa-rotate-left"></i>
                                                </button>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Additional Loan Input Box -->
                                    <div class="col-md-3 border-md-end border-light no-print">
                                        <span class="x-small text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 8.5px; letter-spacing: 0.5px;">கூடுதல் கடன் (Additional Loan)</span>
                                        @if($isRedeemed)
                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2 fw-bold" style="font-size: 11px;">
                                                N/A
                                            </span>
                                        @else
                                            <div class="d-flex align-items-center justify-content-center gap-2 mx-auto" style="max-width: 250px;">
                                                <div class="input-group shadow-xs" style="width: 135px; height: 32px;">
                                                    <span class="input-group-text bg-light text-muted border-0 fw-bold fs-6 py-0 px-2">₹</span>
                                                    <input type="number" class="form-control border-0 bg-light text-end fw-bold shadow-none add-loan-input fs-6 py-0" placeholder="0" value="">
                                                </div>
                                                
                                                <button class="btn btn-primary btn-sm rounded-pill fw-bold text-white save-additional-btn shadow-sm flex-shrink-0" 
                                                    data-ticket="{{ $pawn->ticket_no }}" 
                                                    data-item-id="{{ $pawn->items->first() ? $pawn->items->first()->id : '' }}" 
                                                    title="Save Additional Loan Amount"
                                                    style="display: none; height: 32px; width: 32px; padding: 0; line-height: 32px; text-align: center;">
                                                    <i class="fa-solid fa-floppy-disk"></i>
                                                </button>
                                                
                                                @php
                                                    $hasAdditionalLoan = \App\Models\PawnPayment::where('pawn_id', $pawn->id)
                                                        ->where('payment_type', 'principal')
                                                        ->where('notes', 'like', 'Additional Loan / கூடுதல் கடன்%')
                                                        ->exists();
                                                @endphp
                                                @if($hasAdditionalLoan)
                                                <button class="btn btn-outline-danger btn-sm rounded-pill fw-bold undo-additional-btn shadow-sm flex-shrink-0" 
                                                    data-ticket="{{ $pawn->ticket_no }}" 
                                                    data-item-id="{{ $pawn->items->first() ? $pawn->items->first()->id : '' }}" 
                                                    title="Undo Last Additional Loan"
                                                    style="height: 32px; width: 32px; padding: 0; line-height: 32px; text-align: center;">
                                                    <i class="fa-solid fa-rotate-left"></i>
                                                </button>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Remaining Principal -->
                                    <div class="col-md-2 border-md-end border-light">
                                        <span class="x-small text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 8.5px; letter-spacing: 0.5px;">மீதமுள்ள அசல் (Remaining Principal)</span>
                                        <span class="fw-bold text-success remaining-principal-display fs-5">₹{{ number_format($displayRemainingPrincipal, 2) }}</span>
                                    </div>
                                    
                                    <!-- Monthly Interest Rate -->
                                    <div class="col-md-2 text-md-end">
                                        <span class="x-small text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 8.5px; letter-spacing: 0.5px;">மாதாந்திர வட்டி (Monthly Interest Rate)</span>
                                        <span class="fw-bold text-primary fs-5">{{ $pawn->rate }}% / month</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($pawn->months >= $pawn->tenure && !$isRedeemed)
                        <!-- Settlement Summary / தீர்வு சுருக்கம் -->
                        <div class="mt-3 p-3 bg-light rounded-4 border border-light d-flex flex-wrap align-items-center justify-content-between gap-3 shadow-xs mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-xs bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 12px; flex-shrink: 0;">
                                    <i class="fa-solid fa-calculator"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-0" style="font-size: 13px !important; font-weight: 800 !important;">Settlement Summary / தீர்வு சுருக்கம்</h6>
                                    <span class="text-muted" style="font-size: 10px; font-weight: 600;">compounded rollover principal calculation</span>
                                </div>
                            </div>
                            <div class="d-flex gap-4">
                                <div>
                                    <div class="small text-muted text-uppercase fw-bold" style="font-size: 9px; letter-spacing: 0.5px; font-weight: 700;">Adaku Principal (அசல்) <small class="text-primary fw-bold">(New Principal)</small></div>
                                    <div class="fw-bold text-primary fs-5 adaku-new-principal-display" style="font-weight: 800 !important;">₹{{ number_format(round($activePrincipal), 0) }}</div>
                                </div>
                                <div>
                                    <div class="small text-muted text-uppercase fw-bold mb-1" style="font-size: 9px; letter-spacing: 0.5px; font-weight: 700;">Outstanding Interest (வட்டி)</div>
                                    <div class="fw-bold text-danger fs-5 outstanding-interest-box-display animate__animated animate__fadeIn" style="font-weight: 800 !important;">₹{{ number_format(round($displayRemainingInterest), 0) }}</div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Card Footer Actions -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top no-print">
                            <div class="d-flex gap-4">
                                <div>
                                    <div class="small text-muted text-uppercase fw-bold" style="font-size: 9px;">மாதாந்திர வட்டி <br><small>Monthly Interest</small></div>
                                    <div class="fw-bold text-dark monthly-interest-display">₹{{ number_format(round($activeMonthlyInterest), 0) }}</div>
                                </div>
                                <div>
                                    <div class="small text-muted text-uppercase fw-bold" style="font-size: 9px;">நிலுவைத் தொகை <br><small>Outstanding</small></div>
                                    <div class="fw-bold text-{{ $isRedeemed ? 'success' : 'danger' }} outstanding-interest-display">₹{{ number_format(round($displayRemainingInterest), 0) }}</div>
                                </div>
                            </div>
                            @if(!$isRedeemed)
                                <div class="d-flex gap-2">
                                    @php
                                        $unpaidOverdueMonths = [];
                                        for($i = 1; $i <= $pawn->months; $i++) {
                                            if(!in_array($i, $pawn->paid_months)) { $unpaidOverdueMonths[] = $i; }
                                        }
                                        $overdueTotal = count($unpaidOverdueMonths) * $pawn->monthly_interest;
                                    @endphp
                                    
                                    @php
                                        $targetItemId = $pawn->items->first() ? $pawn->items->first()->id : '';
                                    @endphp
                                    <a href="{{ route('admin.pawn.redemption', ['ticket' => $pawn->ticket_no, 'item_id' => $targetItemId]) }}" class="btn btn-success btn-xs px-3 py-1 rounded-pill fw-bold text-white">
                                        <i class="fa-solid fa-unlock-keyhole me-1"></i> அடகு மீட்பு (Redeem)
                                    </a>

                                    <!-- <button class="btn btn-danger btn-xs px-3 py-1 rounded-pill fw-bold overdue-settlement-btn" 
                                        data-ticket="{{ $pawn->ticket_no }}" 
                                        data-manual-months="{{ json_encode(empty($unpaidOverdueMonths) ? [count($pawn->paid_months)+1] : $unpaidOverdueMonths) }}"
                                        data-base-interest="{{ $pawn->monthly_interest }}" data-item-id="{{ $targetItemId }}">
                                        Manual
                                    </button> -->

                                    @if(count($unpaidOverdueMonths) > 0)
                                        <button class="btn btn-warning btn-xs px-3 py-1 rounded-pill fw-bold pay-all-due-btn" 
                                            data-ticket="{{ $pawn->ticket_no }}" 
                                            data-months="{{ json_encode($unpaidOverdueMonths) }}" 
                                            data-amount="{{ $overdueTotal }}" data-item-id="{{ $targetItemId }}"
                                            @if($isTenureComplete) disabled style="opacity: 0.6; cursor: not-allowed;" @endif>
                                            Pay Due (₹{{ number_format($overdueTotal, 0) }})
                                        </button>
                                    @endif
                                </div>
                            @else
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-bold shadow-sm animate__animated animate__fadeIn" style="font-size: 11px;">
                                        <i class="fa-solid fa-lock me-1"></i> REDEEMED / மீட்கப்பட்டது
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="card border-0 shadow-sm rounded-4 text-center py-5 px-4 bg-white mb-4">
                    <div class="card-body py-5 d-flex flex-column align-items-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 80px; height: 80px; font-size: 32px;">
                            <i class="fa-solid fa-calculator"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-1">அடகு விவரம் ஏதுமில்லை</h4>
                        <h5 class="fw-bold text-muted mb-3" style="font-size: 1.1rem;">No Active Pawns Found</h5>
                        <p class="text-secondary mb-4 mx-auto" style="max-width: 460px; line-height: 1.6;">
                            This customer does not have any active pawn transactions in our registry. You can create a new pawn ticket instantly to start managing interest calculations and payments.
                        </p>
                        <a href="{{ route('admin.pawn.create', ['customer_id' => $customer->id]) }}" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-md hover-scale transition-all" style="font-size: 1rem;">
                            <i class="fa-solid fa-plus me-2"></i> அடகு வரவு / Create New Pawn Entry
                        </a>
                    </div>
                </div>
                @endforelse

                <!-- Dynamic Filter Empty State -->
                <div id="noMatchingItems" class="card border-0 shadow-sm rounded-4 text-center py-5 px-4 bg-white mb-4" style="display: none;">
                    <div class="card-body py-5 d-flex flex-column align-items-center">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 80px; height: 80px; font-size: 32px;">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-1">பொருந்தும் தகவல்கள் இல்லை</h4>
                        <h5 class="fw-bold text-muted mb-3" style="font-size: 1.1rem;">No Matching Products Found</h5>
                        <p class="text-secondary mb-0 mx-auto" style="max-width: 460px; line-height: 1.6;">
                            There are no active or redeemed products for this customer that match your search filters. Try selecting a different filter.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .shadow-xs { shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.05); }
    .btn-xs { padding: 0.1rem 0.5rem; font-size: 0.75rem; }
    .pawn-analysis-card { transition: all 0.3s ease; }
    .pawn-schedule::-webkit-scrollbar { width: 4px; }
    .pawn-schedule::-webkit-scrollbar-thumb { background: #e0e0e0; border-radius: 10px; }
    
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; }
    }
</style>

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

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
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

    const productSearch = document.getElementById('pawnProductSearch');
    const statusSearch = document.getElementById('pawnStatusSearch');
    const pawnCards = document.querySelectorAll('.pawn-analysis-card');

    function filterPawnCards() {
        const productFilter = productSearch ? productSearch.value.toLowerCase() : '';
        const statusFilter = statusSearch ? statusSearch.value : 'active';

        let visibleCount = 0;
        pawnCards.forEach(card => {
            const items = card.dataset.items || '';
            const status = card.dataset.status || 'active';

            const matchesProduct = !productFilter || items.includes(productFilter);
            
            let matchesStatus = false;
            if (statusFilter === 'all') {
                matchesStatus = true;
            } else {
                matchesStatus = (status === statusFilter);
            }

            if (matchesProduct && matchesStatus) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const noMatchDiv = document.getElementById('noMatchingItems');
        if (noMatchDiv) {
            noMatchDiv.style.display = (visibleCount === 0 && pawnCards.length > 0) ? 'block' : 'none';
        }
    }

    if (productSearch) {
        productSearch.addEventListener('change', filterPawnCards);
    }
    if (statusSearch) {
        statusSearch.addEventListener('change', filterPawnCards);
    }

    // Run on initial load to default select active products
    filterPawnCards();

    // Handlers
    document.querySelectorAll('.pay-month-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ticket = this.dataset.ticket;
            const month = parseInt(this.dataset.month);
            const amount = parseFloat(this.dataset.amount);
            const itemId = this.dataset.itemId;
            const card = this.closest('.pawn-analysis-card');
            const items = card ? card.dataset.items : '';
            const paidAlready = JSON.parse(card.dataset.paidMonths || '[]');
            const cumulativeMonths = [...new Set([...paidAlready, month])].sort((a,b) => a-b);
            
            const monthlySchedule = card ? JSON.parse(card.dataset.monthlySchedule || '{}') : {};
            let cumulativeAmount = 0;
            cumulativeMonths.forEach(m => {
                cumulativeAmount += parseFloat(monthlySchedule[m]) || parseFloat(card.dataset.monthlyInterest) || 0;
            });

            if(confirm(`Record payment of ₹${amount} for Month ${month}?`)) {
                processPayment(ticket, [month], amount, items, cumulativeMonths, cumulativeAmount, itemId);
            }
        });
    });

    document.querySelectorAll('.pay-all-due-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ticket = this.dataset.ticket;
            const months = JSON.parse(this.dataset.months || '[]');
            const amount = parseFloat(this.dataset.amount);
            const itemId = this.dataset.itemId;
            const card = this.closest('.pawn-analysis-card');
            const items = card ? card.dataset.items : '';
            const paidAlready = JSON.parse(card.dataset.paidMonths || '[]');
            const cumulativeMonths = [...new Set([...paidAlready, ...months])].sort((a,b) => a-b);
            
            const monthlySchedule = card ? JSON.parse(card.dataset.monthlySchedule || '{}') : {};
            let cumulativeAmount = 0;
            cumulativeMonths.forEach(m => {
                cumulativeAmount += parseFloat(monthlySchedule[m]) || parseFloat(card.dataset.monthlyInterest) || 0;
            });

            if(confirm(`Record payment of ₹${amount} for ${months.length} months?`)) {
                processPayment(ticket, months, amount, items, cumulativeMonths, cumulativeAmount, itemId);
            }
        });
    });

    document.querySelectorAll('.undo-month-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ticket = this.dataset.ticket;
            const month = this.dataset.month;
            const itemId = this.dataset.itemId;
            if(confirm(`Undo payment for Month ${month}?`)) {
                fetch("{{ route('admin.pawn.undo_interest') }}", {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    body: JSON.stringify({ticket_no: ticket, month_number: month, item_id: itemId})
                }).then(res => res.json()).then(data => {
                    if(data.success) window.location.reload();
                    else alert(data.message);
                }).catch(err => alert('Undo failed.'));
            }
        });
    });

    function processPayment(ticket, currentMonths, currentAmount, items, cumulativeMonths, cumulativeAmount, itemId) {
        fetch("{{ route('admin.pawn.record_interest') }}", {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({ticket_no: ticket, month_number: currentMonths, amount: currentAmount, item_id: itemId})
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                const tbody = document.getElementById('printItemsTableBody');
                if (tbody) {
                    tbody.innerHTML = '';
                    const today = new Date().toLocaleDateString('en-GB');
                    const card = document.querySelector(`.pawn-analysis-card[data-ticket="${ticket}"]`);
                    const rateVal = (card ? card.dataset.rate || '1.5' : '1.5') + '%';
                    
                    const monthlySchedule = card ? JSON.parse(card.dataset.monthlySchedule || '{}') : {};
                    const fallbackInterest = card ? parseFloat(card.dataset.monthlyInterest) : 0;

                    cumulativeMonths.forEach(m => {
                        const monthAmount = parseFloat(monthlySchedule[m]) || fallbackInterest || 0;
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td class="text-center">Month ${m}</td>
                            <td class="text-center">${today}</td>
                            <td class="text-end">₹${monthAmount.toLocaleString(undefined, {minimumFractionDigits: 2})}</td>
                            <td class="text-center">${rateVal}</td>
                            <td class="text-end fw-bold">₹${monthAmount.toLocaleString(undefined, {minimumFractionDigits: 2})}</td>
                            <td class="text-center"><span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">PAID</span></td>
                        `;
                        tbody.appendChild(tr);
                    });
                }

                document.getElementById('printLoanIDTop').innerText = ticket;
                document.getElementById('printTotalSummary').innerText = `₹${parseFloat(cumulativeAmount).toLocaleString(undefined, {minimumFractionDigits: 2})}`;
                document.getElementById('printGrandTotal').innerText = `₹${parseFloat(cumulativeAmount).toLocaleString(undefined, {minimumFractionDigits: 2})}`;
                
                const lastMonth = cumulativeMonths[cumulativeMonths.length - 1];
                populateNextDue(ticket, lastMonth);

                setTimeout(() => { window.print(); window.location.reload(); }, 400);
            } else alert(data.message);
        });
    }

    function populateNextDue(ticket, lastMonth) {
        const table = document.getElementById('printNextDueTable');
        if (!table) return;
        table.innerHTML = '';
        const card = document.querySelector(`.pawn-analysis-card[data-ticket="${ticket}"]`);
        const monthlySchedule = card ? JSON.parse(card.dataset.monthlySchedule || '{}') : {};
        const fallbackInterest = card ? parseFloat(card.dataset.monthlyInterest) : 0;
        
        let d = new Date(); d.setMonth(d.getMonth() + 1);
        for (let i = 1; i <= 2; i++) {
            const nextM = parseInt(lastMonth) + i;
            const monthAmount = parseFloat(monthlySchedule[nextM]) || fallbackInterest || 0;
            const row = document.createElement('tr');
            row.innerHTML = `<td>Month ${nextM}</td><td>${d.toLocaleDateString('en-GB')}</td><td class="text-end">₹${parseFloat(monthAmount).toLocaleString(undefined, {minimumFractionDigits: 2})}</td><td class="text-center"><span class="badge bg-danger text-white">DUE</span></td>`;
            table.appendChild(row);
            d.setMonth(d.getMonth() + 1);
        }
    }

    const overdueModalEl = document.getElementById('overdueModal');
    const overdueModal = overdueModalEl ? new bootstrap.Modal(overdueModalEl) : null;
    const overdueContainer = document.getElementById('overdueScheduleContainer');
    let currentTicket = '';
    let currentCard = null;

    document.querySelectorAll('.overdue-settlement-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            currentTicket = this.dataset.ticket;
            currentCard = this.closest('.pawn-analysis-card');
            const months = JSON.parse(this.dataset.manualMonths || '[]');
            const base = parseFloat(this.dataset.baseInterest);
            if (overdueContainer) {
                overdueContainer.innerHTML = `<tr><td class="ps-4"><input type="number" class="form-control form-control-sm m-input" value="${months[months.length-1]}" style="width:70px"></td><td>DUE</td><td><input type="number" class="form-control form-control-sm b-input" value="${(base*months.length).toFixed(2)}"></td><td><input type="number" class="form-control form-control-sm r-input" value="1.5" step="0.1"></td><td class="text-end pe-4"><div class="fw-bold t-disp">₹0.00</div></td></tr>`;
                calculateTotals();
                overdueModal?.show();
            }
        });
    });

    if(overdueContainer) overdueContainer.addEventListener('input', calculateTotals);

    function calculateTotals() {
        let tb = 0, ta = 0;
        document.querySelectorAll('#overdueScheduleContainer tr').forEach(row => {
            const b = parseFloat(row.querySelector('.b-input')?.value) || 0;
            const r = parseFloat(row.querySelector('.r-input')?.value) || 0;
            const adj = (b * r) / 100;
            row.querySelector('.t-disp').innerText = `₹${(b+adj).toFixed(2)}`;
            tb += b; ta += adj;
        });
        document.getElementById('grandTotalDisplay').innerText = `₹${(tb+ta).toFixed(2)}`;
    }

    document.getElementById('confirmOverdueBtn')?.addEventListener('click', function() {
        const total = document.getElementById('grandTotalDisplay').innerText.replace(/[₹,]/g, '');
        const card = currentCard;
        const items = card ? card.dataset.items : '';
        const m = parseInt(document.querySelector('.m-input')?.value || '1');
        const paidAlready = JSON.parse(card.dataset.paidMonths || '[]');
        const cumulativeMonths = [...new Set([...paidAlready, m])].sort((a,b) => a-b);
        const cumulativeAmount = cumulativeMonths.length * parseFloat(card.dataset.monthlyInterest);
        const itemId = card ? card.querySelector('.overdue-settlement-btn')?.dataset.itemId : '';
        
        processPayment(currentTicket, [m], total, items, cumulativeMonths, cumulativeAmount, itemId);
    });

    // --- Dynamic Principal Reduction & Interest Recalculation ---
    // --- Dynamic Principal Reduction & Interest Recalculation Helper ---
    function updateCardCalculations(card) {
        const principalBox = card.querySelector('.pawn-principal-box');
        const originalPrincipal = parseFloat(principalBox.dataset.principal) || 0;
        const rate = parseFloat(principalBox.dataset.rate) || 0;
        
        const payInput = card.querySelector('.pay-principal-input');
        const payVal = parseFloat(payInput.value) || 0;
        
        const addInput = card.querySelector('.add-loan-input');
        const addVal = parseFloat(addInput ? addInput.value : 0) || 0;
        
        const remainingPrincipal = Math.max(0, originalPrincipal - payVal + addVal);
        
        // Show/hide save button for principal payment
        const saveBtn = card.querySelector('.save-principal-btn');
        if (saveBtn) {
            if (payVal > 0) {
                saveBtn.style.setProperty('display', 'inline-block', 'important');
            } else {
                saveBtn.style.setProperty('display', 'none', 'important');
            }
        }

        // Show/hide save button for additional loan
        const saveAddBtn = card.querySelector('.save-additional-btn');
        if (saveAddBtn) {
            if (addVal > 0) {
                saveAddBtn.style.setProperty('display', 'inline-block', 'important');
            } else {
                saveAddBtn.style.setProperty('display', 'none', 'important');
            }
        }
        
        // 1. Update Remaining Principal Displays
        card.querySelector('.remaining-principal-display').textContent = '₹' + remainingPrincipal.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        
        const principalRemainingDisplay = card.querySelector('.principal-remaining-display');
        if (principalRemainingDisplay) {
            principalRemainingDisplay.textContent = '₹' + remainingPrincipal.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        // 1.1 Update Principal Collected Display
        const basePrincipalPaid = parseFloat(card.dataset.principalPaid) || 0;
        const newCollectedPrincipal = basePrincipalPaid + payVal - addVal;
        const principalCollectedDisplay = card.querySelector('.principal-collected-display');
        if (principalCollectedDisplay) {
            principalCollectedDisplay.textContent = '₹' + Math.max(0, newCollectedPrincipal).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
        
        // 2. Recalculate Monthly Interest
        const newMonthlyInterest = (remainingPrincipal * rate) / 100;
        
        // 3. Recalculate Outstanding Interest
        const paidAlreadyCount = JSON.parse(card.dataset.paidMonths || '[]').length;
        const totalTenure = parseInt(card.querySelector('.pawn-schedule')?.dataset.tenure) || 12;
        const remainingTenure = Math.max(0, totalTenure - paidAlreadyCount);
        const calculatedInterest = newMonthlyInterest * remainingTenure;
        
        // 4. Update Displays
        const monthlyInterestDisplay = card.querySelector('.monthly-interest-display');
        if (monthlyInterestDisplay) {
            monthlyInterestDisplay.textContent = '₹' + Math.round(newMonthlyInterest).toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0});
        }
        
        const outstandingDisplay = card.querySelector('.outstanding-interest-display');
        if (outstandingDisplay) {
            outstandingDisplay.textContent = '₹' + Math.round(calculatedInterest).toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0});
        }

        const remainingInterestBoxDisplay = card.querySelector('.remaining-interest-box-display');
        if (remainingInterestBoxDisplay) {
            remainingInterestBoxDisplay.textContent = '₹' + Math.round(calculatedInterest).toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0});
        }

        const outstandingInterestBoxDisplay = card.querySelector('.outstanding-interest-box-display');
        if (outstandingInterestBoxDisplay) {
            outstandingInterestBoxDisplay.textContent = '₹' + calculatedInterest.toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0});
        }

        // 5. Update Settlement Summary dynamically (Adaku New Principal = Remaining Principal + Calculated Interest)
        const adakuNewPrincipal = remainingPrincipal + calculatedInterest;
        const adakuNewPrincipalDisplay = card.querySelector('.adaku-new-principal-display');
        if (adakuNewPrincipalDisplay) {
            adakuNewPrincipalDisplay.textContent = '₹' + adakuNewPrincipal.toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0});
        }
    }

    document.querySelectorAll('.pay-principal-input, .add-loan-input').forEach(input => {
        input.addEventListener('input', function() {
            const card = this.closest('.pawn-analysis-card');
            updateCardCalculations(card);
        });
    });

    // Initialize Flatpickr on all schedule date inputs with DD/MM/YYYY format
    flatpickr('.schedule-date-input', {
        dateFormat: 'd/m/Y',
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            const printLabel = instance.element.closest('.mb-1').querySelector('.schedule-date-print-label');
            if (printLabel) {
                printLabel.textContent = dateStr;
            }
        }
    });

    // --- Save Principal Payment to Database ---
    document.querySelectorAll('.save-principal-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const card = this.closest('.pawn-analysis-card');
            const input = card.querySelector('.pay-principal-input');
            const ticket = this.dataset.ticket;
            const itemId = this.dataset.itemId;
            const payVal = parseFloat(input.value) || 0;

            if (payVal <= 0) return;

            if (confirm(`Record principal payment / அசல் செலுத்துகை of ₹${payVal.toLocaleString(undefined, {minimumFractionDigits: 2})} for Loan #${ticket}?`)) {
                fetch("{{ route('admin.pawn.record_principal') }}", {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    body: JSON.stringify({ticket_no: ticket, amount: payVal, item_id: itemId})
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(err => alert('Save failed.'));
            }
        });
    });

    // --- Save Additional Loan to Database ---
    document.querySelectorAll('.save-additional-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const card = this.closest('.pawn-analysis-card');
            const input = card.querySelector('.add-loan-input');
            const ticket = this.dataset.ticket;
            const itemId = this.dataset.itemId;
            const addVal = parseFloat(input.value) || 0;

            if (addVal <= 0) return;

            if (confirm(`Record additional loan / கூடுதல் கடன் of ₹${addVal.toLocaleString(undefined, {minimumFractionDigits: 2})} for Loan #${ticket}?`)) {
                fetch("{{ route('admin.pawn.record_additional') }}", {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    body: JSON.stringify({ticket_no: ticket, amount: addVal, item_id: itemId})
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(err => alert('Save failed.'));
            }
        });
    });

    // --- Undo Principal Payment & Sync Back to Input Box ---
    document.querySelectorAll('.undo-principal-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ticket = this.dataset.ticket;
            const itemId = this.dataset.itemId;

            if (confirm(`Undo the last principal payment / அசல் செலுத்துகை and restore balance for Loan #${ticket}?`)) {
                fetch("{{ route('admin.pawn.undo_principal') }}", {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    body: JSON.stringify({ticket_no: ticket, item_id: itemId})
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        const refundAmount = data.refund_amount || '';
                        window.location.href = window.location.pathname + `?restore_principal=${refundAmount}&ticket=${ticket}`;
                    } else {
                        alert(data.message);
                    }
                })
                .catch(err => alert('Undo failed.'));
            }
        });
    });

    // --- Undo Additional Loan & Sync Back to Input Box ---
    document.querySelectorAll('.undo-additional-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ticket = this.dataset.ticket;
            const itemId = this.dataset.itemId;

            if (confirm(`Undo the last additional loan / கூடுதல் கடன் and restore balance for Loan #${ticket}?`)) {
                fetch("{{ route('admin.pawn.undo_additional') }}", {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    body: JSON.stringify({ticket_no: ticket, item_id: itemId})
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        const refundAmount = data.refund_amount || '';
                        window.location.href = window.location.pathname + `?restore_additional=${refundAmount}&ticket=${ticket}`;
                    } else {
                        alert(data.message);
                    }
                })
                .catch(err => alert('Undo failed.'));
            }
        });
    });

    // Automatically restore undone principal payment amount back into the input box on load
    const urlParams = new URLSearchParams(window.location.search);
    const restoreVal = urlParams.get('restore_principal');
    const restoreAddVal = urlParams.get('restore_additional');
    const ticketVal = urlParams.get('ticket');
    if (restoreVal && ticketVal) {
        const card = document.querySelector(`.pawn-analysis-card[data-ticket="${ticketVal}"]`);
        if (card) {
            const input = card.querySelector('.pay-principal-input');
            if (input) {
                input.value = restoreVal;
                // Trigger input event to make the save button display immediately!
                input.dispatchEvent(new Event('input'));
                input.focus();
                input.select();
                
                // Clear the query parameters from the browser address bar immediately so it doesn't persist on F5/refresh!
                const newUrl = window.location.pathname;
                window.history.replaceState({}, document.title, newUrl);
            }
        }
    } else if (restoreAddVal && ticketVal) {
        const card = document.querySelector(`.pawn-analysis-card[data-ticket="${ticketVal}"]`);
        if (card) {
            const input = card.querySelector('.add-loan-input');
            if (input) {
                input.value = restoreAddVal;
                // Trigger input event to make the save button display immediately!
                input.dispatchEvent(new Event('input'));
                input.focus();
                input.select();
                
                // Clear the query parameters from the browser address bar immediately so it doesn't persist on F5/refresh!
                const newUrl = window.location.pathname;
                window.history.replaceState({}, document.title, newUrl);
            }
        }
    }
});
</script>

<style>
    @media print {
        @page { size: A4 portrait; margin: 0; }
        body * { visibility: hidden; }
        .invoice-printable, .invoice-printable * { visibility: visible; }
        .invoice-printable { 
            display: block !important; 
            background: white !important;
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 0 auto;
            position: absolute;
            left: 0;
            top: 0;
            box-sizing: border-box;
            color: #1a202c !important;
            font-family: 'Outfit', sans-serif !important;
        }
        
        .header-section { border-bottom: 3px solid #1a202c; padding-bottom: 15px; }
        .divider { height: 1px; background: #e2e8f0; width: 100%; margin-bottom: 20px; }
        
        .premium-table { border: 2px solid #1a202c !important; width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .premium-table thead th { background: #1a202c !important; color: white !important; padding: 12px 8px; font-size: 11px; text-transform: uppercase; border: 1px solid #1a202c !important; -webkit-print-color-adjust: exact; }
        .premium-table tbody td { padding: 12px 8px; font-size: 12px; border: 1px solid #e2e8f0 !important; }
        
        .total-highlight { background-color: #fff !important; color: #000 !important; font-weight: bold; }
        .bg-primary { background-color: #0284c7 !important; color: white !important; -webkit-print-color-adjust: exact; }
        .text-primary { color: #0284c7 !important; }
        .bg-light { background-color: #f8fafc !important; -webkit-print-color-adjust: exact; }
        
        .signature-line { border-top: 2px solid #1a202c; width: 80%; margin: 0 auto 10px auto; }
        
        /* Watermark */
        .print-container::after {
            content: "\f3a5";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 300px;
            color: rgba(0,0,0,0.02);
            z-index: -1;
        }
    }
</style>

@section('modals')
<!-- Professional Printable Version (Interest Receipt) -->
<div id="monthlyReceiptPrint" class="invoice-printable d-none">
    <div class="print-container">
        <!-- Header Section -->
        <div class="header-section mb-3">
            <div class="row align-items-center">
                <div class="col-7">
                    <div class="business-branding d-flex align-items-center mb-2">
                        @if(isset($settings['business_logo']) && $settings['business_logo'])
                            <img src="{{ asset('storage/' . $settings['business_logo']) }}" class="me-3" style="max-height: 45px;">
                        @endif
                        <h2 class="fw-bold text-primary mb-0" style="font-size: 18px;">{{ $settings['business_name'] ?? 'GOLDPRO ERP' }}</h2>
                    </div>
                    <div class="business-contact small">
                        <p class="mb-0 fw-bold">{{ $settings['business_address'] ?? 'Business Address Not Configured' }}</p>
                        <p class="mb-0"><i class="fa-solid fa-phone me-1"></i> {{ $settings['business_mobile'] ?? 'Contact Not Set' }}</p>
                        @if(isset($settings['gst_number']))
                            <p class="mb-0 fw-bold text-primary">GSTIN: {{ $settings['gst_number'] }}</p>
                        @endif
                    </div>
                </div>
                <div class="col-5 text-end">
                    <div class="invoice-label-box">
                        <h1 class="display-6 fw-bold text-uppercase mb-0" style="letter-spacing: 1px; font-size: 20px;">MONTHLY SCHEDULE</h1>
                        <div class="mt-2">
                            <span class="badge bg-dark px-3 py-2 fs-6"># <span id="printLoanIDTop"></span></span>
                        </div>
                        <p class="mt-2 mb-0 fw-bold small">Date: <span id="printDateTop">{{ now()->format('d/m/Y') }}</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="divider mb-3"></div>

        <!-- Client & Summary Section -->
        <div class="row mb-3">
            <div class="col-6">
                <div class="info-block">
                    <h6 class="text-uppercase text-muted fw-bold mb-2 border-bottom pb-1" style="font-size: 9px;">Billed To / Customer Details</h6>
                    <h5 class="fw-bold mb-1" style="font-size: 14px;">{{ $customer->name }}</h5>
                    <p class="mb-1 small"><i class="fa-solid fa-phone me-2 opacity-50"></i>{{ $customer->phone ?? 'N/A' }}</p>
                    <p class="mb-0 small"><i class="fa-solid fa-location-dot me-2 opacity-50"></i>{{ $customer->address ?? 'No Address Provided' }}</p>
                </div>
            </div>
            <div class="col-6">
                <div class="summary-box p-3 rounded-4 bg-light text-end border">
                    <h6 class="text-uppercase text-muted fw-bold mb-2" style="font-size: 10px;">Total Settlement Amount</h6>
                    <h2 class="fw-bold text-primary mb-0" id="printTotalSummary">₹0.00</h2>
                    <p class="mb-0 x-small fw-bold text-muted">Status: PAID & VERIFIED</p>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="table-section mb-3">
            <table class="table table-bordered premium-table">
                <thead>
                    <tr>
                        <th class="text-center" width="100">Month</th>
                        <th class="text-center">Payment Date</th>
                        <th class="text-end">Base Amount(₹)</th>
                        <th class="text-center">Rate(%)</th>
                        <th class="text-end total-highlight" width="140">Total</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody id="printItemsTableBody">
                    <!-- Dynamic Cumulative Rows -->
                </tbody>
            </table>
        </div>

        <!-- Next Due Schedule -->
        <div class="next-due-section mb-3">
            <h6 class="text-uppercase text-success fw-bold mb-2 border-bottom pb-1" style="font-size: 10px;">MONTHLY SCHEDULE (ADUKU) - UPCOMING</h6>
            <table class="table table-sm table-bordered premium-table">
                <thead class="bg-light">
                    <tr>
                        <th class="small fw-bold text-center">Month</th>
                        <th class="small fw-bold text-center">Due Date</th>
                        <th class="small fw-bold text-end">Base Amount(₹)</th>
                        <th class="small fw-bold text-center">Status</th>
                    </tr>
                </thead>
                <tbody id="printNextDueTable" style="font-size: 11px;">
                    <!-- Dynamic Rows -->
                </tbody>
            </table>
        </div>

        <!-- Totals & Terms Section -->
        <div class="row mt-4">
            <div class="col-7">
                <div class="terms-condition p-3 border rounded-4 bg-light-subtle h-100">
                    <h6 class="fw-bold text-uppercase border-bottom pb-2 mb-2" style="font-size: 10px;">Terms & Conditions</h6>
                    <ul class="ps-3 mb-0" style="font-size: 9px; line-height: 1.6;">
                        <li>This is a computer-generated monthly interest receipt.</li>
                        <li>Interest is calculated monthly according to shop policy.</li>
                        <li>Items must be redeemed within tenure.</li>
                        <li>No disputes entertained after 24 hours.</li>
                    </ul>
                </div>
            </div>
            <div class="col-5">
                <div class="final-totals">
                    <div class="d-flex justify-content-between p-3 bg-primary rounded-4 text-white mt-2 shadow-sm">
                        <h6 class="fw-bold mb-0">GRAND TOTAL:</h6>
                        <h5 class="fw-bold mb-0" id="printGrandTotal">₹0.00</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Signatures -->
        <div class="footer-section mt-4 pt-4" style="break-inside: avoid;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; text-align: center; padding: 0 40px;">
                <div style="width: 200px;">
                    <div style="border-top: 2px solid #1a202c; margin-bottom: 8px;"></div>
                    <p class="fw-bold small mb-0">Customer Signature</p>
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

<!-- Overdue Settlement Modal -->
<div class="modal fade" id="overdueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0 py-4 px-4">
                <h5 class="modal-title fw-bold">Manual Settlement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light border-bottom">
                            <tr>
                                <th class="x-small text-muted text-uppercase py-3 ps-4">Month</th>
                                <th class="x-small text-muted text-uppercase py-3">Status</th>
                                <th class="x-small text-muted text-uppercase py-3">Base Interest (₹)</th>
                                <th class="x-small text-muted text-uppercase py-3">Adj. (%)</th>
                                <th class="x-small text-muted text-uppercase py-3 text-end pe-4">Total</th>
                            </tr>
                        </thead>
                        <tbody id="overdueScheduleContainer"></tbody>
                    </table>
                </div>
                <div class="p-3 bg-white border-top">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <span class="text-muted small text-uppercase fw-bold">Grand Total</span>
                            <h4 class="fw-bold text-primary mb-0" id="grandTotalDisplay">₹0.00</h4>
                        </div>
                        <div class="col-6 text-end">
                            <button type="button" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm" id="confirmOverdueBtn">
                                <i class="fa-solid fa-print me-2"></i> Confirm & Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@endsection
