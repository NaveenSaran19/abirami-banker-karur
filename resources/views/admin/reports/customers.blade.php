@extends('admin.reports.layout')

@section('title', 'Customer Report (வாடிக்கையாளர் அறிக்கை)')
@section('report_title', 'Customer Report (வாடிக்கையாளர் அறிக்கை)')
@section('report_icon', 'fa-solid fa-users-viewfinder')
@section('report_description', 'வாடிக்கையாளர் வாரியான அடகு விவரங்கள் மற்றும் தற்போதைய நிலை குறித்த தணிக்கை (Customer-wise summary).')

@section('report_content')
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 no-print">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">வாடிக்கையாளர் விவரங்கள் <small class="ms-1 opacity-50">Customer Portfolio</small></h6>
        <div class="col-md-4">
            <form action="{{ route('admin.reports.customers') }}" method="GET">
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
                        <th class="ps-4 py-3">பெயர் <br><small>NAME</small></th>
                        <th class="py-3">தொடர்பு <br><small>CONTACT</small></th>
                        <th class="py-3 text-center">மொத்த அடகு <br><small>TOTAL PAWNS</small></th>
                        <th class="py-3 text-center">தற்போது <br><small>ACTIVE</small></th>
                        <th class="py-3 text-center">மீட்கப்பட்டவை <br><small>REDEEMED</small></th>
                        <th class="pe-4 py-3 text-end">தணிக்கை <br><small>AUDIT</small></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark small">{{ $c->name }}</div>
                            <div class="x-small text-muted">ID: #{{ str_pad($c->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td>
                            <div class="small text-dark">{{ $c->phone }}</div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark rounded-pill px-3 border shadow-xs">{{ $c->active_pawns + $c->redeemed_pawns }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-warning-subtle text-warning rounded-pill px-3 fw-bold" style="font-size: 10px;">{{ $c->active_pawns }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 fw-bold" style="font-size: 10px;">{{ $c->redeemed_pawns }}</span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('admin.customers.audit', $c->id) }}" class="btn btn-sm btn-icon hover-primary shadow-sm" title="View Audit">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted small">பதிவுகள் ஏதும் இல்லை (No customer records found).</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($customers->hasPages())
    <div class="card-footer bg-white border-0 py-3 px-4 border-top">
        {{ $customers->links() }}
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
            <p class="mb-2 small">Contact: {{ $settings['business_mobile'] ?? '' }} | GSTIN: {{ $settings['gst_number'] ?? 'N/A' }}</p>
            <div class="divider mb-3"></div>
            <h4 class="text-uppercase fw-bold text-dark" style="letter-spacing: 2px;">Customer Portfolio Summary Report</h4>
            <p class="small text-muted mb-0">Report Generated On: {{ now()->format('d/m/Y h:i A') }}</p>
        </div>

        <!-- Summary Row -->
        <div class="row g-0 border rounded-4 mb-4 overflow-hidden shadow-xs">
            <div class="col-4 border-end p-3 text-center bg-light-subtle">
                <div class="text-muted small text-uppercase fw-bold">Total Customers</div>
                <div class="fw-bold text-dark fs-5">{{ $customers->total() }} Records</div>
            </div>
            <div class="col-4 border-end p-3 text-center bg-light-subtle">
                <div class="text-muted small text-uppercase fw-bold">Active Pawns</div>
                <div class="fw-bold text-warning fs-5">{{ $customers->sum('active_pawns') }} Live Tickets</div>
            </div>
            <div class="col-4 p-3 text-center bg-light-subtle">
                <div class="text-muted small text-uppercase fw-bold">Redeemed Success</div>
                <div class="fw-bold text-success fs-5">{{ $customers->sum('redeemed_pawns') }} Accounts</div>
            </div>
        </div>

        <!-- Detailed Table -->
        <div class="table-section">
            <table class="table table-bordered premium-table">
                <thead>
                    <tr>
                        <th style="width: 100px;">Customer ID</th>
                        <th>Name & Contact Details</th>
                        <th class="text-center">Active</th>
                        <th class="text-center">Redeemed</th>
                        <th class="text-center">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $c)
                    <tr>
                        <td class="text-center fw-bold text-muted">#{{ str_pad($c->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $c->name }}</div>
                            <div class="x-small text-muted">{{ $c->phone }} | {{ $c->address ?? 'No Address' }}</div>
                        </td>
                        <td class="text-center fw-bold text-warning">{{ $c->active_pawns }}</td>
                        <td class="text-center fw-bold text-success">{{ $c->redeemed_pawns }}</td>
                        <td class="text-center fw-bold text-primary">{{ $c->active_pawns + $c->redeemed_pawns }}</td>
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

    .custom-table tbody td {
        padding: 1.25rem 0.75rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        color: #64748b;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }
    .hover-primary:hover { 
        background: #0d6efd; 
        color: #fff; 
        border-color: #0d6efd;
        transform: translateY(-2px);
    }
    .bg-indigo { background-color: #6610f2; }
    .text-indigo { color: #6610f2; }
    .border-indigo { border-color: #6610f2; }
</style>
@endsection
