@extends('admin.reports.layout')

@section('title', 'Sales Report (விற்பனை அறிக்கை)')
@section('report_title', 'Sales Report (விற்பனை அறிக்கை)')
@section('report_icon', 'fa-solid fa-cart-shopping')
@section('report_description', 'விற்பனை செய்யப்பட்ட விவரங்கள் மற்றும் தொகைகளின் விரிவான பதிவேடு (Detailed sales registry).')

@section('report_content')
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 no-print">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">விற்பனை பதிவேடு <small class="ms-1 opacity-50">Sales Registry</small></h6>
        <div class="col-md-4">
            <form action="{{ route('admin.reports.sales') }}" method="GET">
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
                        <th class="ps-4 py-3">பில் எண் <br><small>Invoice No</small></th>
                        <th class="py-3">வாடிக்கையாளர் <br><small>Customer</small></th>
                        <th class="py-3">பொருட்கள் <br><small>Products</small></th>
                        <th class="py-3">மொத்த தொகை <br><small>Net Amount</small></th>
                        <th class="py-3">நிலை <br><small>Status</small></th>
                        <th class="pe-4 py-3 text-end">தேதி <br><small>Sale Date</small></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $s)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-dark x-small">#INV-{{ str_pad($s->id, 8, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark small">{{ $s->customer->name ?? 'Walk-in' }}</div>
                        </td>
                        <td>
                            <div class="small text-muted x-small">
                                {{ $s->items->pluck('product_name')->join(', ') ?: 'General Items' }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark small">₹{{ number_format($s->net_amount, 2) }}</div>
                        </td>
                        <td>
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 fw-bold" style="font-size: 9px;">PAID</span>
                        </td>
                        <td class="pe-4 text-end text-muted small">{{ $s->sale_date->format('d M, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted small">விற்பனை பதிவுகள் ஏதும் இல்லை (No sales records found).</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($sales->hasPages())
    <div class="card-footer bg-white border-0 py-3 px-4 border-top">
        {{ $sales->links() }}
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
            <h4 class="text-uppercase fw-bold text-dark" style="letter-spacing: 2px;">Sales Registry Audit Report</h4>
            <p class="small text-muted mb-0">Report Generated On: {{ now()->format('d/m/Y h:i A') }}</p>
        </div>

        <!-- Detailed Table -->
        <div class="table-section">
            <table class="table table-bordered premium-table">
                <thead>
                    <tr>
                        <th style="width: 120px;">Invoice No</th>
                        <th>Customer</th>
                        <th>Items Summary</th>
                        <th class="text-end">Sale Amount</th>
                        <th class="text-center">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $s)
                    <tr>
                        <td class="fw-bold text-muted">#INV-{{ str_pad($s->id, 8, '0', STR_PAD_LEFT) }}</td>
                        <td class="fw-bold text-dark">{{ $s->customer->name ?? 'Walk-in' }}</td>
                        <td class="small text-muted">{{ $s->items->pluck('product_name')->join(', ') ?: 'General Items' }}</td>
                        <td class="text-end fw-bold">₹{{ number_format($s->net_amount, 2) }}</td>
                        <td class="text-center small">{{ $s->sale_date->format('d M, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-light">
                        <td colspan="3" class="text-end fw-bold">TOTAL REVENUE (SELECTED PERIOD):</td>
                        <td class="text-end fw-bold text-primary fs-6">₹{{ number_format($sales->sum('net_amount'), 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer Section -->
        <div class="footer-section mt-5 pt-5">
            <div class="row text-center">
                <div class="col-4">
                    <div class="signature-line"></div>
                    <p class="fw-bold small mb-0">Prepared By</p>
                </div>
                <div class="col-4 offset-4">
                    <div class="signature-line"></div>
                    <p class="fw-bold small mb-0">Authorized Signature</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        @page { size: A4 portrait; margin: 10mm; }
        .no-print { display: none !important; }
        .invoice-printable { 
            display: block !important; 
            background: white !important;
            width: 210mm !important;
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
