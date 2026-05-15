@extends('layouts.admin')

@php
    $ref = $type === 'Sale' 
        ? '#INV-' . str_pad($transaction->id, 8, '0', STR_PAD_LEFT) 
        : $transaction->ticket_no;
    
    $interest = $type === 'Pawn' ? ($transaction->total_interest ?? 0) : 0;
    $total = $type === 'Sale' ? $transaction->net_amount : ($transaction->total_amount + $interest);
    
    $date = $type === 'Sale' ? $transaction->sale_date : $transaction->pawn_date;
@endphp

@section('title', $type . ' Audit - ' . $ref)
@section('page_title', $type . ' தணிக்கை விவரங்கள் (' . $type . ' Audit Details)')

@section('content')
<div class="row g-4 no-print">
    <!-- Audit Header / Quick Stats -->
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.sales.index') }}" class="text-decoration-none">பரிவர்த்தனை பதிவேடு (Transaction Registry)</a></li>
                    <li class="breadcrumb-item active">{{ $type }} #{{ $ref }}</li>
                </ol>
            </nav>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm px-3 rounded-3 fw-bold bg-white border" onclick="window.print()">
                    <i class="fa-solid fa-print me-2"></i> Print Audit
                </button>
                <button class="btn btn-primary btn-sm px-3 rounded-3 fw-bold shadow-sm">
                    <i class="fa-solid fa-file-export me-2"></i> Export Data
                </button>
            </div>
        </div>
    </div>

    <!-- Overview Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden border-start border-danger border-4">
                <div class="p-4 bg-light-subtle h-100 d-flex flex-column justify-content-between">
                    @if($type === 'Pawn')
                    <div>
                        <h6 class="mb-3 fw-bold text-muted text-uppercase small"><i class="fa-solid fa-hourglass-half me-2"></i>வட்டி மற்றும் நிலுவை ஆய்வு <br><small class="opacity-50">Interest & Due Analysis</small></h6>
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h2 class="fw-bold text-danger mb-0">{{ $transaction->months_due }} Months</h2>
                                <p class="text-muted small mb-0 fw-medium">Unpaid Duration</p>
                                <p class="x-small text-muted mt-2">Accrued since: <span class="fw-bold">{{ \Carbon\Carbon::parse($transaction->pawn_date)->format('d M, Y') }}</span></p>
                            </div>
                            <div class="text-end">
                                <div class="h3 fw-bold text-primary mb-0">₹{{ number_format($transaction->total_interest_due, 2) }}</div>
                                <div class="x-small fw-bold text-muted text-uppercase">Total Interest Due</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-top border-dark border-opacity-10">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small fw-bold text-uppercase">Monthly Int ({{ $transaction->interest_rate }}%):</span>
                            <span class="fw-bold text-dark fs-5">₹{{ number_format(($transaction->total_amount * $transaction->interest_rate) / 100, 2) }}</span>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-3">
                        <i class="fa-solid fa-receipt fs-1 text-primary opacity-25 mb-3"></i>
                        <h5 class="fw-bold text-dark">Direct Sale Invoice</h5>
                        <p class="text-muted small mb-0">No ongoing interest analysis for direct sales.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="p-4 border-bottom bg-light-subtle d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-muted text-uppercase small"><i class="fa-solid fa-circle-check me-2"></i>பரிவர்த்தனை நிலை <br><small class="opacity-50">Transaction Status</small></h6>
                    <span class="badge {{ $type === 'Sale' ? 'bg-success' : 'bg-info' }} rounded-pill px-3 py-2 fw-bold shadow-sm">
                        {{ $type === 'Sale' ? 'COMPLETED' : strtoupper($transaction->status) }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <p class="text-muted small text-uppercase fw-bold mb-1">மொத்த பரிவர்த்தனை மதிப்பு (Total Transaction Value)</p>
                        <h2 class="fw-bold text-dark mb-0">₹{{ number_format($total, 2) }}</h2>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-4 bg-light">
                                <p class="x-small text-muted text-uppercase fw-bold mb-1">Reference ID</p>
                                <p class="fw-bold text-dark mb-0">{{ $ref }}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-4 bg-light">
                                <p class="x-small text-muted text-uppercase fw-bold mb-1">Process Date</p>
                                <p class="fw-bold text-dark mb-0 x-small lh-1">{{ $date->format('d M, Y - h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Audit Body -->
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-list-check me-2 text-primary"></i> உருப்படி தணிக்கை (Itemized Audit)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 small text-muted text-uppercase fw-bold">Line Item</th>
                                    <th class="py-3 text-center small text-muted text-uppercase fw-bold">Qty</th>
                                    <th class="py-3 text-center small text-muted text-uppercase fw-bold">Weight</th>
                                    <th class="py-3 text-center small text-muted text-uppercase fw-bold">Rate</th>
                                    <th class="pe-4 py-3 text-end small text-muted text-uppercase fw-bold">Final Val</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaction->items as $item)
                                <tr>
                                    <td class="ps-4 py-4">
                                        <div class="fw-bold text-dark">{{ $item->product_name }}</div>
                                    </td>
                                    <td class="text-center fw-medium">{{ $item->quantity }} {{ $type === 'Sale' ? 'pc' : 'pcs' }}</td>
                                    <td class="text-center fw-medium">{{ number_format($item->weight ?? 0, 3) }} g</td>
                                    <td class="text-center fw-medium">₹{{ number_format($item->rate, 2) }}</td>
                                    <td class="pe-4 text-end fw-bold text-primary">₹{{ number_format($item->total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-4 px-4 border-top">
                    <div class="row justify-content-end">
                        <div class="col-12 col-lg-7">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small fw-bold">அசல் தொகை (Principal Amount):</span>
                                <span class="fw-bold">₹{{ number_format($transaction->total_amount, 2) }}</span>
                            </div>
                            @if($type === 'Pawn')
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small fw-bold">மாதாந்திர வட்டி (Monthly Interest) ({{ $transaction->interest_rate }}%):</span>
                                <span class="fw-bold text-primary">₹{{ number_format(($transaction->total_amount * $transaction->interest_rate) / 100, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                                <span class="text-muted small fw-bold">மொத்த வட்டி (Total Interest) ({{ $transaction->tenure_months }} Mo):</span>
                                <span class="fw-bold text-primary">₹{{ number_format($transaction->total_interest ?? 0, 2) }}</span>
                            </div>
                            @else
                            <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                                <span class="text-muted small fw-bold">Discount Applied:</span>
                                <span class="fw-bold text-danger">-₹{{ number_format($transaction->discount, 2) }}</span>
                            </div>
                            @endif
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold text-dark mb-0">{{ $type === 'Sale' ? 'Total Ledger Val' : 'Redemption Val' }}</h5>
                                <h4 class="fw-bold text-primary mb-0">₹{{ number_format($total, 2) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Side Metadata -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white border-0 py-4 px-4 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-user-gear me-2 text-primary"></i> Customer Profile</h6>
                </div>
                <div class="card-body p-4 text-center bg-light-subtle border-bottom">
                    <div class="avatar-lg bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px; font-size: 2rem;">
                        {{ substr($transaction->customer->name ?? 'W', 0, 1) }}
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ $transaction->customer->name ?? 'Walk-in Customer' }}</h5>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 fw-bold small">Pawn Participant</span>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="text-muted x-small text-uppercase fw-bold d-block mb-2">Contact Reference</label>
                        <div class="d-flex align-items-center p-3 rounded-4 bg-light border-start border-primary border-3">
                            <i class="fa-solid fa-phone text-primary me-3"></i>
                            <span class="fw-bold text-dark">{{ $transaction->customer->phone ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div>
                        <label class="text-muted x-small text-uppercase fw-bold d-block mb-2">Registered Address</label>
                        <div class="d-flex align-items-start p-3 rounded-4 bg-light">
                            <i class="fa-solid fa-location-dot text-primary me-3 mt-1"></i>
                            <p class="small text-muted mb-0 lh-sm">{{ $transaction->customer->address ?? 'No address registered' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Professional Printable Version -->
<div class="invoice-printable d-none d-print-block">
    <div class="print-container">
        <!-- Header Section -->
        <div class="header-section mb-4">
            <div class="row align-items-center">
                <div class="col-7">
                    <div class="business-branding d-flex align-items-center mb-2">
                        @if(isset($settings['business_logo']) && $settings['business_logo'])
                            <img src="{{ asset('storage/' . $settings['business_logo']) }}" class="me-3" style="max-height: 50px;">
                        @endif
                        <h2 class="fw-bold text-primary mb-0" style="font-size: 24px;">{{ $settings['business_name'] ?? 'GOLDPRO ERP' }}</h2>
                    </div>
                    <div class="business-contact">
                        <p class="mb-0 fw-bold fs-6">{{ $settings['business_address'] ?? 'Business Address Not Configured' }}</p>
                        <p class="mb-0 small"><i class="fa-solid fa-phone me-1"></i> {{ $settings['business_mobile'] ?? 'Contact Not Set' }} | <i class="fa-solid fa-envelope me-1"></i> {{ $settings['business_email'] ?? '' }}</p>
                        @if(isset($settings['gst_number']))
                            <p class="mb-0 fw-bold text-primary small">GSTIN: {{ $settings['gst_number'] }}</p>
                        @endif
                    </div>
                </div>
                <div class="col-5 text-end">
                    <div class="invoice-label-box">
                        <h1 class="display-6 fw-bold text-uppercase mb-0" style="letter-spacing: 2px;">{{ $type === 'Sale' ? 'Invoice' : 'Pawn Ticket' }}</h1>
                        <div class="mt-2">
                            <span class="badge bg-dark px-3 py-2 fs-6"># {{ $ref }}</span>
                        </div>
                        <p class="mt-2 mb-0 fw-bold">Date: {{ $date->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="divider mb-4"></div>

        <!-- Client & Summary Section -->
        <div class="row mb-4">
            <div class="col-6">
                <div class="info-block">
                    <h6 class="text-uppercase text-muted fw-bold mb-3 border-bottom pb-1" style="font-size: 10px;">Billed To / Customer Details</h6>
                    <h5 class="fw-bold mb-1">{{ $transaction->customer->name ?? 'Walk-in Customer' }}</h5>
                    <p class="mb-1"><i class="fa-solid fa-phone me-2 opacity-50"></i>{{ $transaction->customer->phone ?? 'N/A' }}</p>
                    <p class="mb-0"><i class="fa-solid fa-location-dot me-2 opacity-50"></i>{{ $transaction->customer->address ?? 'No Address Provided' }}</p>
                </div>
            </div>
            <div class="col-6">
                <div class="summary-box p-3 rounded-4 bg-light text-end">
                    <h6 class="text-uppercase text-muted fw-bold mb-2" style="font-size: 10px;">Total Amount Due</h6>
                    <h2 class="fw-bold text-primary mb-0">₹{{ number_format($total, 2) }}</h2>
                    @if($type === 'Pawn')
                        <p class="mb-0 x-small fw-bold text-muted">Int. Rate: {{ $transaction->interest_rate }}% | Tenure: {{ $transaction->tenure_months }} Months</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="table-section mb-4">
            <table class="table table-bordered premium-table">
                <thead>
                    <tr>
                        <th class="text-center" width="50">#</th>
                        <th>Product Description</th>
                        <th class="text-center">Qty</th>
                        <th class="text-center">Weight(g)</th>
                        <th class="text-end">Rate(₹)</th>
                        @if($type === 'Sale')
                            <th class="text-center">GST</th>
                        @endif
                        <th class="text-end">Total(₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->items as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $item->product_name }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-center">{{ number_format($item->weight ?? 0, 3) }}</td>
                        <td class="text-end">{{ number_format($item->rate, 2) }}</td>
                        @if($type === 'Sale')
                            <td class="text-center">{{ $item->gst ?? '0' }}%</td>
                        @endif
                        <td class="text-end fw-bold">₹{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals & Terms Section -->
        <div class="row mt-5">
            <div class="col-7">
                <div class="terms-condition p-3 border rounded-4 bg-light-subtle h-100">
                    <h6 class="fw-bold text-uppercase border-bottom pb-2 mb-2" style="font-size: 10px;">Terms & Conditions</h6>
                    <ol class="ps-3 mb-0" style="font-size: 9px; line-height: 1.6;">
                        <li>This is a computer-generated document.</li>
                        @if($type === 'Pawn')
                            <li>Items must be redeemed within {{ $transaction->tenure_months }} months from the date of issue.</li>
                            <li>Interest is calculated on a monthly basis.</li>
                        @else
                            <li>Goods once sold cannot be returned or exchanged.</li>
                            <li>Please check items before leaving the counter.</li>
                        @endif
                        <li>The management is not responsible for any disputes after 24 hours.</li>
                    </ol>
                </div>
            </div>
            <div class="col-5">
                <div class="final-totals">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted fw-bold">SUB TOTAL:</span>
                        <span class="fw-bold">₹{{ number_format($transaction->total_amount, 2) }}</span>
                    </div>
                    @if($type === 'Sale')
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted fw-bold">DISCOUNT:</span>
                        <span class="fw-bold text-danger">-₹{{ number_format($transaction->discount ?? 0, 2) }}</span>
                    </div>
                    @else
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted fw-bold">EST. INTEREST:</span>
                        <span class="fw-bold text-primary">₹{{ number_format($transaction->total_interest ?? 0, 2) }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between p-3 bg-primary rounded-4 text-white mt-3 shadow-sm">
                        <h5 class="fw-bold mb-0">GRAND TOTAL:</h5>
                        <h4 class="fw-bold mb-0">₹{{ number_format($total, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Signatures -->
        <div class="footer-section mt-5 pt-5">
            <div class="row text-center">
                <div class="col-4">
                    <div class="signature-line"></div>
                    <p class="fw-bold small mb-0">Customer Signature</p>
                </div>
                <div class="col-4 offset-4">
                    <div class="signature-line"></div>
                    <p class="fw-bold small mb-0">Authorized Signatory</p>
                    <p class="text-muted x-small">For {{ $settings['business_name'] ?? 'GOLDPRO ERP' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        @page { size: A4 portrait; margin: 0; }
        .no-print { display: none !important; }
        .invoice-printable { 
            display: block !important; 
            background: white !important;
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 0 auto;
            position: relative;
            box-sizing: border-box;
            color: #1a202c !important;
        }
        body { background: white !important; -webkit-print-color-adjust: exact; font-family: 'Outfit', sans-serif !important; margin: 0 !important; }
        
        .header-section { border-bottom: 3px solid #1a202c; padding-bottom: 15px; }
        .invoice-label-box h1 { color: #1a202c; }
        .divider { height: 1px; background: #e2e8f0; width: 100%; }
        
        .premium-table { border: 2px solid #1a202c !important; border-radius: 12px; overflow: hidden; border-collapse: collapse; width: 100%; }
        .premium-table thead th { background: #1a202c !important; color: white !important; padding: 12px 8px; font-size: 11px; text-transform: uppercase; border: 1px solid #1a202c !important; }
        .premium-table tbody td { padding: 12px 8px; font-size: 12px; border: 1px solid #e2e8f0 !important; }
        
        .signature-line { border-top: 2px solid #1a202c; width: 80%; margin: 0 auto 10px auto; }
        .bg-primary { background-color: #0284c7 !important; }
        .text-primary { color: #0284c7 !important; }
        .bg-light { background-color: #f8fafc !important; }
        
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
            color: rgba(0,0,0,0.03);
            z-index: -1;
        }
    }
</style>
    
    @if(request()->has('print'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                window.print();
            }, 500);
        });
    </script>
    @endif
</style>
@endsection

