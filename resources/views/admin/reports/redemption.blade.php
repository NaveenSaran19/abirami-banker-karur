@extends('admin.reports.layout')

@section('title', 'Pawn Redemption Report (அடகு மீட்பு அறிக்கை)')
@section('report_title', 'Pawn Redemption Report (அடகு மீட்பு அறிக்கை)')
@section('report_icon', 'fa-solid fa-hand-holding-dollar')
@section('report_description', 'மீட்கப்பட்ட அடகு விவரங்கள், செலுத்திய வட்டி மற்றும் காலக்கெடு குறித்த தணிக்கை (Audit of redeemed pawns).')

@section('report_content')
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 no-print">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">மீட்பு விவரங்கள் <small class="ms-1 opacity-50">Redemption Audit</small></h6>
        <div class="col-md-4">
            <form action="{{ route('admin.reports.redemption') }}" method="GET">
                <input type="hidden" name="period" value="{{ $period }}">
                <div class="input-group input-group-sm rounded-pill overflow-hidden border">
                    <span class="input-group-text bg-light border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" value="{{ $search }}" class="form-control bg-light border-0" placeholder="தேடுக (Search...)">
                </div>
            </form>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-table">
                <thead class="bg-light text-muted x-small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 py-3">சீட்டு எண் <br><small>Ticket ID</small></th>
                        <th class="py-3">வாடிக்கையாளர் <br><small>Customer</small></th>
                        <th class="py-3">அசல் <br><small>Principal</small></th>
                        <th class="py-3">செலுத்திய வட்டி <br><small>Paid Interest</small></th>
                        <th class="py-3">மொத்த மீட்புத் தொகை <br><small>Redemption Total</small></th>
                        <th class="py-3">நிலை <br><small>Status</small></th>
                        <th class="pe-4 py-3 text-end">முடிவடைந்த தேதி <br><small>Closed Date</small></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pawns as $pawn)
                    @php
                        $paidInterest = $pawn->payments->where('payment_type', 'interest')->sum('amount');
                        $redemptionTotal = $pawn->total_amount + $paidInterest;
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-emerald bg-opacity-10 text-emerald fw-bold font-monospace px-3 py-2 rounded-3 border border-emerald border-opacity-10">
                                {{ $pawn->ticket_no }}
                            </span>
                            <div class="text-muted mt-1" style="font-size: 8px;">{{ $pawn->updated_at->format('h:i A') }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark small">{{ $pawn->customer->name ?? 'Unknown' }}</div>
                            <div class="x-small text-muted">{{ $pawn->customer->phone ?? '' }}</div>
                        </td>
                        <td class="fw-bold text-dark small">₹{{ number_format($pawn->total_amount, 2) }}</td>
                        <td class="fw-bold text-primary small">₹{{ number_format($paidInterest, 2) }}</td>
                        <td class="fw-bold text-emerald small">₹{{ number_format($redemptionTotal, 2) }}</td>
                        <td>
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 text-uppercase" style="font-size: 9px; font-weight: 800;">
                                {{ $pawn->status }}
                            </span>
                        </td>
                        <td class="pe-4 text-end text-muted small">{{ $pawn->updated_at->format('d M, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted small">பதிவுகள் ஏதும் இல்லை (No redemption records found).</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pawns->hasPages())
    <div class="card-footer bg-white border-0 py-3 px-4 border-top">
        {{ $pawns->links() }}
    </div>
    @endif
</div>

<!-- Professional Printable Version -->
<div class="invoice-printable d-none d-print-block">
    <div class="print-container">
        <!-- Header Section -->
        <div class="header-section mb-4 text-center">
            <h2 class="fw-bold text-primary mb-1">{{ $settings['business_name'] ?? 'GOLDPRO ERP' }}</h2>
            <p class="mb-0 fw-bold">{{ $settings['business_address'] ?? '' }}</p>
            <p class="mb-2 small">Contact: {{ $settings['business_mobile'] ?? '' }}</p>
            <div class="divider mb-3"></div>
            <h4 class="text-uppercase fw-bold text-dark" style="letter-spacing: 2px;">Pawn Redemption Audit Report</h4>
            <p class="small text-muted mb-0">Report Generated On: {{ now()->format('d/m/Y h:i A') }}</p>
        </div>

        <!-- Detailed Table -->
        <div class="table-section">
            <table class="table table-bordered premium-table">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Customer Details</th>
                        <th class="text-end">Principal</th>
                        <th class="text-end">Interest Paid</th>
                        <th class="text-end">Total Received</th>
                        <th class="text-center">Closed Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pawns as $pawn)
                    @php
                        $paidInt = $pawn->payments->where('payment_type', 'interest')->sum('amount');
                    @endphp
                    <tr>
                        <td class="fw-bold text-muted">{{ $pawn->ticket_no }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $pawn->customer->name ?? 'Unknown' }}</div>
                            <div class="x-small text-muted">{{ $pawn->customer->phone ?? '' }}</div>
                        </td>
                        <td class="text-end fw-bold">₹{{ number_format($pawn->total_amount, 2) }}</td>
                        <td class="text-end fw-bold text-primary">₹{{ number_format($paidInt, 2) }}</td>
                        <td class="text-end fw-bold text-success">₹{{ number_format($pawn->total_amount + $paidInt, 2) }}</td>
                        <td class="text-center small">{{ $pawn->updated_at->format('d M, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Section -->
        <div class="footer-section mt-5 pt-5">
            <div class="row text-center">
                <div class="col-4">
                    <div class="signature-line"></div>
                    <p class="fw-bold small mb-0">Audited By</p>
                </div>
                <div class="col-4 offset-4">
                    <div class="signature-line"></div>
                    <p class="fw-bold small mb-0">Management Signature</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        @page { size: A4 landscape; margin: 10mm; }
        .no-print { display: none !important; }
        .invoice-printable { 
            display: block !important; 
            background: white !important;
            width: 297mm !important;
            margin: 0 auto !important;
            padding: 10mm !important;
            color: #1a202c !important;
        }
        body { background: white !important; -webkit-print-color-adjust: exact; font-family: 'Outfit', sans-serif !important; }
        .premium-table { border: 1px solid #000 !important; width: 100%; border-collapse: collapse; }
        .premium-table th, .premium-table td { border: 1px solid #000 !important; padding: 6px !important; font-size: 9pt !important; }
    }
    .custom-table tbody td { padding: 1.1rem 0.75rem; border-bottom: 1px solid #f8fafc; }
</style>
@endsection
