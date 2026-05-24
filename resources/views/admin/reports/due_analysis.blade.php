@extends('layouts.admin')

@section('title', 'Overdue Interest Analysis (நிலுவை வட்டி பகுப்பாய்வு)')
@section('page_title', 'Overdue Interest Analysis (நிலுவை வட்டி பகுப்பாய்வு)')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <p class="text-muted small mb-0">இன்று நிலுவையில் உள்ள வட்டி மற்றும் வாடிக்கையாளர் விவரங்களைக் கண்டறியவும் (Analyze overdue interest and customer profiles for today).</p>
    </div>
    <!-- Analysis Summary Cards -->
    <div class="row g-4 mb-4 no-print">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-danger border-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3 me-3">
                        <i class="fa-solid fa-triangle-exclamation fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">அதிக அபாயமுள்ள கணக்குகள் <br><small class="opacity-75">High Risk Accounts</small></h6>
                        <h4 class="fw-bold text-dark mb-0">{{ $total_count ?? $pawns->count() }} <span class="fs-6 fw-normal text-muted">({{ $threshold }}+ Months)</span></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-warning border-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 me-3">
                        <i class="fa-solid fa-indian-rupee-sign fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">மதிப்பிடப்பட்ட நிலுவை வட்டி <br><small class="opacity-75">Estimated Due Interest</small></h6>
                        <h4 class="fw-bold text-dark mb-0">₹{{ number_format($total_due_amount ?? $pawns->sum('total_due_amount'), 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 no-print">
        <div class="card-body py-3 px-4">
            <form action="{{ route('admin.reports.due_analysis') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-auto">
                    <label class="fw-bold text-muted small text-uppercase">நிலுவை வரம்பு <small class="ms-1 opacity-50">Overdue Threshold</small>:</label>
                </div>
                <div class="col-auto">
                    <select name="threshold" class="form-select form-select-sm border-0 bg-light rounded-pill px-4 fw-bold" onchange="this.form.submit()">
                        <option value="0" {{ $threshold == 0 ? 'selected' : '' }}>அனைத்து செயலில் (All Active)</option>
                        <option value="1" {{ $threshold == 1 ? 'selected' : '' }}>1+ மாதம் (1+ Month)</option>
                        <option value="2" {{ $threshold == 2 ? 'selected' : '' }}>2+ மாதங்கள் (2+ Months)</option>
                        <option value="3" {{ $threshold == 3 ? 'selected' : '' }}>3+ மாதங்கள் (3+ Months)</option>
                        <option value="4" {{ $threshold == 4 ? 'selected' : '' }}>4+ மாதங்கள் (4+ Months)</option>
                        <option value="6" {{ $threshold == 6 ? 'selected' : '' }}>6+ மாதங்கள் (6+ Months)</option>
                        <option value="12" {{ $threshold == 12 ? 'selected' : '' }}>1 வருடம்+ (1 Year+)</option>
                    </select>
                </div>
                <div class="col text-end">
                    <div class="dropdown d-inline-block">
                        <button class="btn btn-sm btn-primary rounded-pill px-4 fw-bold shadow-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-file-export me-2"></i> ஏற்றுமதி / அச்சிடுக (Export & Print)
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 rounded-4 overflow-hidden">
                            <li><a class="dropdown-item py-2 px-4 fw-medium" href="javascript:window.print()"><i class="fa-solid fa-print me-3 text-muted"></i>அச்சிடுக (Print Analysis)</a></li>
                            <li><hr class="dropdown-divider mx-3"></li>
                            <li><a class="dropdown-item py-2 px-4 fw-medium" href="javascript:void(0)" onclick="exportTableToCSV('Due_Analysis_Report.csv')"><i class="fa-solid fa-file-excel me-3 text-success"></i>Excel / CSV (XLSX)</a></li>
                            <li><a class="dropdown-item py-2 px-4 fw-medium" href="javascript:window.print()"><i class="fa-solid fa-file-pdf me-3 text-danger"></i>PDF / Print</a></li>
                            <li><a class="dropdown-item py-2 px-4 fw-medium" href="javascript:void(0)" onclick="exportTableToCSV('Due_Analysis_Data.xml')"><i class="fa-solid fa-file-code me-3 text-warning"></i>XML Format</a></li>
                        </ul>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden no-print">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">வகை / வாடிக்கையாளர் <br><small class="text-muted">Type / Customer</small></th>
                        <th>தயாரிப்பு தேதி <br><small class="text-muted">Creation Date</small></th>
                        <th>நிலை / நிலுவை <br><small class="text-muted">Status / Overdue</small></th>
                        <th>நிலுவை தொகை <br><small class="text-muted">Amount Due</small></th>
                        <th>காலக்கெடு <br><small class="text-muted">Due Deadline</small></th>
                        <th>அபாய நிலை <br><small class="text-muted">Risk Status</small></th>
                        <th class="text-end pe-4">செயல்பாடுகள் <br><small class="text-muted">Actions</small></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pawns as $pawn)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center mb-1">
                                <span class="badge {{ $pawn->type === 'Pawn' ? 'bg-indigo' : 'bg-success' }} me-2" style="font-size: 8px; text-transform: uppercase;">{{ $pawn->type }}</span>
                                <div class="fw-bold text-dark">{{ $pawn->customer->name }}</div>
                            </div>
                            <div class="x-small text-muted mb-1">{{ $pawn->ticket_no }} <span class="mx-1">|</span> {{ $pawn->customer->phone }}</div>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @foreach($pawn->items as $item)
                                    <span class="badge bg-light text-dark border-0 shadow-none px-2 py-1 fw-medium" style="font-size: 10px; background-color: #f1f5f9 !important;">
                                        <i class="fa-solid fa-gem me-1 text-primary" style="font-size: 9px;"></i>{{ $item->product_name }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            <div class="small fw-medium text-dark">{{ ($pawn->type === 'Pawn' ? $pawn->pawn_date : $pawn->sale_date)->format('d/m/Y') }}</div>
                            <div class="x-small text-muted">{{ ($pawn->type === 'Pawn' ? $pawn->pawn_date : $pawn->sale_date)->diffForHumans() }}</div>
                        </td>
                        <td>
                            @if($pawn->type === 'Pawn')
                                <div class="badge rounded-pill {{ $pawn->months_due >= 4 ? 'bg-danger' : ($pawn->months_due >= 1 ? 'bg-warning' : 'bg-success') }} px-3">
                                    {{ $pawn->months_due }} Months Unpaid
                                </div>
                            @else
                                <div class="badge rounded-pill {{ $pawn->months_due >= 1 ? 'bg-danger' : 'bg-success' }} px-3">
                                    {{ $pawn->months_due >= 1 ? 'CREDIT OVERDUE' : 'CREDIT ACTIVE' }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-primary">₹{{ number_format($pawn->total_due_amount, 2) }}</div>
                            @if($pawn->type === 'Pawn')
                                <div class="x-small text-muted">₹{{ number_format($pawn->interest_per_month, 2) }} / mo</div>
                            @else
                                <div class="x-small text-muted">Fixed Credit Due</div>
                            @endif
                        </td>
                        <td>
                            <div class="small fw-medium {{ $pawn->months_due >= 1 ? 'text-danger' : 'text-dark' }}">{{ $pawn->next_due_date->format('d/m/Y') }}</div>
                            <div class="x-small text-muted">
                                @if($pawn->type === 'Pawn')
                                    Next cycle start
                                @else
                                    Credit term end
                                @endif
                            </div>
                        </td>
                        <td>
                            @php
                                $risk = 'Healthy';
                                $riskTamil = 'இயல்பானது';
                                $riskClass = 'bg-success';
                                if($pawn->months_due >= 6) { 
                                    $risk = 'Critical'; 
                                    $riskTamil = 'மிக ஆபத்தானது'; 
                                    $riskClass = 'bg-danger'; 
                                }
                                elseif($pawn->months_due >= 3) { 
                                    $risk = 'Warning'; 
                                    $riskTamil = 'எச்சரிக்கை'; 
                                    $riskClass = 'bg-warning'; 
                                }
                            @endphp
                            <div class="d-flex flex-column align-items-start">
                                <span class="badge {{ $riskClass }} bg-opacity-10 text-{{ str_replace('bg-', '', $riskClass) }} border border-{{ str_replace('bg-', '', $riskClass) }} border-opacity-25 px-3 mb-1">
                                    {{ $riskTamil }}
                                </span>
                                <span class="x-small text-muted fw-bold text-uppercase">{{ $risk }} RISK</span>
                            </div>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                @if($pawn->type === 'Pawn')
                                    <a href="{{ route('admin.customers.interest_analysis', ['ticket' => $pawn->ticket_no]) }}" class="btn btn-sm btn-icon hover-primary shadow-sm" title="Collect Interest">
                                        <i class="fa-solid fa-indian-rupee-sign"></i>
                                    </a>
                                @else
                                    <a href="{{ route('admin.sales.index', ['search' => $pawn->ticket_no]) }}" class="btn btn-sm btn-icon hover-success shadow-sm" title="Manage Sale Payment">
                                        <i class="fa-solid fa-credit-card"></i>
                                    </a>
                                @endif
                                <a href="{{ route('admin.sales.show', ['id' => $pawn->id, 'type' => $pawn->type]) }}" class="btn btn-sm btn-icon hover-info shadow-sm" title="View Details">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-muted mb-2"><i class="fa-solid fa-shield-check fs-1 opacity-25"></i></div>
                            <h6 class="fw-bold">No Overdue Interest Accounts Found</h6>
                            <p class="small text-muted">All active accounts are current or haven't reached the selected {{ $threshold }} month threshold.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pawns instanceof \Illuminate\Pagination\LengthAwarePaginator && $pawns->hasPages())
        <div class="card-footer bg-white border-0 py-3 px-4 border-top">
            {{ $pawns->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    function exportTableToCSV(filename) {
        let csv = [];
        let rows = document.querySelectorAll("table tr");
        
        for (let i = 0; i < rows.length; i++) {
            let row = [], cols = rows[i].querySelectorAll("td, th");
            
            for (let j = 0; j < cols.length; j++) {
                // Clean data: remove newlines, multiple spaces, and "Actions" column
                if (j < cols.length - 1) { 
                    let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").replace(/ +(?= )/g, '').trim();
                    row.push('"' + data + '"');
                }
            }
            csv.push(row.join(","));
        }

        // Download CSV file
        let csvFile = new Blob([csv.join("\n")], {type: "text/csv"});
        let downloadLink = document.createElement("a");
        downloadLink.download = filename;
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = "none";
        document.body.appendChild(downloadLink);
        downloadLink.click();
    }
    document.addEventListener('DOMContentLoaded', function() {
        // Explicitly initialize Bootstrap dropdowns if needed
        const dropdownElementList = document.querySelectorAll('.dropdown-toggle')
        const dropdownList = [...dropdownElementList].map(dropdownToggleEl => new bootstrap.Dropdown(dropdownToggleEl))
    });
</script>

<!-- Professional Printable Version -->
<div class="invoice-printable d-none d-print-block">
    <div class="print-container">
        <!-- Header Section -->
        <div class="header-section mb-4 text-center">
            <h2 class="fw-bold text-primary mb-1">{{ $settings['business_name'] ?? 'GOLDPRO ERP' }}</h2>
            <p class="mb-0 fw-bold">{{ $settings['business_address'] ?? '' }}</p>
            <p class="mb-2 small">Contact: {{ $settings['business_mobile'] ?? '' }} | GSTIN: {{ $settings['gst_number'] ?? 'N/A' }}</p>
            <div class="divider mb-3"></div>
            <h4 class="text-uppercase fw-bold text-dark" style="letter-spacing: 2px;">Overdue Interest Analysis Report</h4>
            <p class="small text-muted mb-0">Report Generated On: {{ now()->format('d/m/Y h:i A') }}</p>
        </div>

        <!-- Summary Row -->
        <div class="row g-0 border rounded-4 mb-4 overflow-hidden shadow-xs">
            <div class="col-6 border-end p-3 text-center bg-light-subtle">
                <div class="text-muted small text-uppercase fw-bold">Threshold Filter</div>
                <div class="fw-bold text-dark fs-5">{{ $threshold }}+ Months Overdue</div>
            </div>
            <div class="col-6 p-3 text-center bg-light-subtle">
                <div class="text-muted small text-uppercase fw-bold">Total Estimated Due</div>
                <div class="fw-bold text-primary fs-5">₹{{ number_format($total_due_amount ?? $pawns->sum('total_due_amount'), 2) }}</div>
            </div>
        </div>

        <!-- Detailed Table -->
        <div class="table-section">
            <table class="table table-bordered premium-table">
                <thead>
                    <tr>
                        <th>Customer / Ticket</th>
                        <th class="text-center">Start Date</th>
                        <th class="text-center">Overdue</th>
                        <th class="text-end">Principal</th>
                        <th class="text-end">Monthly Int.</th>
                        <th class="text-end">Total Due</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pawns as $pawn)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $pawn->customer->name }}</div>
                            <div class="x-small text-muted">{{ $pawn->ticket_no }} | {{ $pawn->customer->phone }}</div>
                        </td>
                        <td class="text-center">{{ ($pawn->type === 'Pawn' ? $pawn->pawn_date : $pawn->sale_date)->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <span class="fw-bold {{ $pawn->months_due >= 4 ? 'text-danger' : 'text-dark' }}">
                                {{ $pawn->months_due }} Months
                            </span>
                        </td>
                        <td class="text-end">₹{{ number_format($pawn->total_amount, 2) }}</td>
                        <td class="text-end">₹{{ number_format($pawn->interest_per_month, 2) }}</td>
                        <td class="text-end fw-bold text-primary">₹{{ number_format($pawn->total_due_amount, 2) }}</td>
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
        .premium-table { width: 100% !important; border: 1px solid #000 !important; }
        .premium-table th, .premium-table td { border: 1px solid #000 !important; padding: 6px !important; font-size: 10pt !important; }
    }

    .table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #64748b;
        padding-top: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .badge {
        font-weight: 600;
    }
    .x-small {
        font-size: 0.7rem;
    }
</style>
@endsection
