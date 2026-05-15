@extends('layouts.admin')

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
        <!-- Sidebar: Summary & Filters -->
        <div class="col-lg-3 no-print">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-muted text-uppercase small mb-3">தணிக்கை வடிகட்டிகள் <br><small class="opacity-50">Audit Filters</small></h6>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Filter by Product</label>
                        <select id="pawnProductSearch" class="form-select border-0 bg-light rounded-3 py-2">
                            <option value="">All Active Items</option>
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

            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white mb-4 overflow-hidden position-relative">
                <div class="card-body p-4 position-relative z-1">
                    <h6 class="text-white-50 text-uppercase small fw-bold mb-3">தொகுப்பு சுருக்கம் <br><small class="opacity-50">Portfolio Summary</small></h6>
                    <div class="mb-3">
                        <label class="d-block small text-white-50">மொத்த தற்போதைய அசல் (Total Current Principal)</label>
                        <h3 class="fw-bold mb-0">₹{{ number_format($totalPrincipal, 2) }}</h3>
                    </div>
                    <div class="mb-0">
                        <label class="d-block small text-white-50">மீதமுள்ள வட்டி (Remaining Interest Due)</label>
                        <h2 class="fw-bold mb-0 text-warning">₹{{ number_format($totalRemainingInterest, 2) }}</h2>
                    </div>
                </div>
                <i class="fa-solid fa-indian-rupee-sign position-absolute bottom-0 end-0 me-n2 mb-n2 opacity-10" style="font-size: 4rem;"></i>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-muted text-uppercase small mb-3">வாடிக்கையாளர் விவரம் <br><small class="opacity-50">Customer Info</small></h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-sm bg-primary-subtle text-primary rounded-circle p-2 me-3">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">{{ $customer->name }}</div>
                            <div class="small text-muted">{{ $customer->phone }}</div>
                        </div>
                    </div>
                    <div class="small text-muted">
                        <i class="fa-solid fa-location-dot me-2"></i> {{ $customer->address }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content: Pawn Cards -->
        <div class="col-lg-9">
            <div id="interestContent">
                @foreach($pawns as $index => $pawn)
                @php
                    $cardAccents = ['primary', 'info', 'success', 'warning', 'danger'];
                    $accent = $cardAccents[$index % count($cardAccents)];
                    $remainingTenure = $pawn->tenure - count($pawn->paid_months);
                    $remainingInterest = $pawn->monthly_interest * $remainingTenure;
                    $itemNames = $pawn->items->pluck('product_name')->join(', ');
                @endphp
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden border-start border-5 border-{{ $accent }} pawn-analysis-card" 
                    data-items="{{ strtolower($itemNames) }}" 
                    data-ticket="{{ $pawn->ticket_no }}"
                    data-paid-months="{{ json_encode($pawn->paid_months) }}"
                    data-monthly-interest="{{ $pawn->monthly_interest }}">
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
                                    <div class="d-flex justify-content-between small border-bottom border-white pb-2 mb-2">
                                        <span class="fw-bold text-dark">{{ $item->product_name }}</span>
                                        <span class="text-muted">{{ (int)$item->quantity }} pcs | {{ number_format($item->weight, 3) }}g</span>
                                    </div>
                                    @endforeach
                                    <div class="mt-3 pt-2 border-top border-white">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="small text-muted">அசல் தொகை (Current Principal)</span>
                                            <span class="fw-bold text-dark">₹{{ number_format($pawn->principal, 2) }}</span>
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
                                    $isRedeemed = strtolower($pawn->status) === 'redeemed';
                                    $displayRemainingInterest = $isRedeemed ? 0 : $remainingInterest;
                                    $displayRemainingTenure = $isRedeemed ? 0 : $remainingTenure;
                                @endphp
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="p-2 px-3 rounded-4 bg-success-subtle border border-success-subtle shadow-sm h-100">
                                            <div class="x-small text-success text-uppercase fw-bold mb-1" style="font-size: 9px;">வசூலிக்கப்பட்ட வட்டி <br><small>Interest Collected</small></div>
                                            <div class="h5 fw-bold text-success mb-1">₹{{ number_format($pawn->paid_amount, 2) }}</div>
                                            <div class="x-small text-success-emphasis opacity-75" style="font-size: 10px;">{{ $isRedeemed ? 'Fully Settled' : count($pawn->paid_months) . ' Months Settled' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-2 px-3 rounded-4 bg-{{ $remainingInterest > 0 ? 'danger' : 'light' }}-subtle border border-{{ $remainingInterest > 0 ? 'danger' : 'light' }}-subtle shadow-sm h-100">
                                            <div class="x-small text-{{ $remainingInterest > 0 ? 'danger' : 'muted' }} text-uppercase fw-bold mb-1" style="font-size: 9px;">மீதமுள்ள வட்டி <br><small>Remaining Interest</small></div>
                                            <div class="h5 fw-bold text-{{ $remainingInterest > 0 ? 'danger' : 'dark' }} mb-1">₹{{ number_format($displayRemainingInterest, 2) }}</div>
                                            <div class="x-small text-{{ $remainingInterest > 0 ? 'danger' : 'muted' }}-emphasis opacity-75" style="font-size: 10px;">{{ $displayRemainingTenure }} Months Pending</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Monthly Aduku List -->
                            <div class="col-md-5">
                                <h6 class="text-muted text-uppercase small fw-bold mb-3">மாதாந்திர அட்டவணை <br><small class="opacity-50">Monthly Schedule (Aduku)</small></h6>
                                <div class="pawn-schedule overflow-auto pe-2" style="max-height: 250px;">
                                    @for($i = 1; $i <= $pawn->tenure; $i++)
                                    @php
                                        $isPaid = in_array($i, $pawn->paid_months);
                                        $isOverdue = $i <= $pawn->months;
                                        $targetDate = $pawn->pawn_date->copy()->addMonths($i);
                                    @endphp
                                    <div class="p-2 mb-2 rounded-3 border-start border-4 border-{{ $isPaid ? 'success' : ($isOverdue ? 'danger' : $accent) }} shadow-xs bg-white" style="font-size: 11px;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                            <div class="mb-1 no-print">
                                                <input type="date" class="form-control form-control-sm border-0 p-0 fw-bold bg-transparent text-dark schedule-date-input" 
                                                    value="{{ $targetDate->format('Y-m-d') }}" 
                                                    style="font-size: 12px; width: 105px; cursor: pointer;">
                                            </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge {{ $isPaid ? 'bg-success' : ($isOverdue ? 'bg-danger' : 'bg-light text-muted') }} rounded-pill" style="font-size: 9px;">Month {{ $i }}</span>
                                                    <span class="fw-bold text-primary">₹{{ number_format($pawn->monthly_interest, 2) }}</span>
                                                </div>
                                            </div>
                                            @if($isPaid || $isRedeemed)
                                                <div class="d-flex align-items-center gap-2 no-print">
                                                    <span class="badge bg-success-subtle text-success px-2 py-1" style="font-size: 9px;"><i class="fa-solid fa-check-circle me-1"></i> {{ $isRedeemed ? 'SETTLED' : 'PAID' }}</span>
                                                    @if(!$isRedeemed)
                                                        <button class="btn btn-link p-0 x-small text-danger undo-month-btn" 
                                                            data-ticket="{{ $pawn->ticket_no }}" 
                                                            data-month="{{ $i }}" 
                                                            title="Undo Payment">
                                                            <i class="fa-solid fa-rotate-left"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            @else
                                                <button class="btn btn-{{ $isOverdue ? 'danger' : 'outline-primary' }} btn-xs px-2 py-0 fw-bold rounded-pill pay-month-btn no-print" 
                                                    data-ticket="{{ $pawn->ticket_no }}" 
                                                    data-month="{{ $i }}" 
                                                    data-amount="{{ $pawn->monthly_interest }}">
                                                    {{ $isOverdue ? 'PAY DUE' : 'PAY EARLY' }}
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer Actions -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top no-print">
                            <div class="d-flex gap-4">
                                <div>
                                    <div class="small text-muted text-uppercase fw-bold" style="font-size: 9px;">மாதாந்திர வட்டி <br><small>Monthly Interest</small></div>
                                    <div class="fw-bold text-dark">₹{{ number_format($pawn->monthly_interest, 2) }}</div>
                                </div>
                                <div>
                                    <div class="small text-muted text-uppercase fw-bold" style="font-size: 9px;">நிலுவைத் தொகை <br><small>Outstanding</small></div>
                                    <div class="fw-bold text-danger">₹{{ number_format($displayRemainingInterest, 2) }}</div>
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
                                    
                                    <button class="btn btn-danger btn-xs px-3 py-1 rounded-pill fw-bold overdue-settlement-btn" 
                                        data-ticket="{{ $pawn->ticket_no }}" 
                                        data-manual-months="{{ json_encode(empty($unpaidOverdueMonths) ? [count($pawn->paid_months)+1] : $unpaidOverdueMonths) }}"
                                        data-base-interest="{{ $pawn->monthly_interest }}">
                                        Manual
                                    </button>

                                    @if(count($unpaidOverdueMonths) > 0)
                                        <button class="btn btn-warning btn-xs px-3 py-1 rounded-pill fw-bold pay-all-due-btn" 
                                            data-ticket="{{ $pawn->ticket_no }}" 
                                            data-months="{{ json_encode($unpaidOverdueMonths) }}" 
                                            data-amount="{{ $overdueTotal }}">
                                            Pay Due (₹{{ number_format($overdueTotal, 0) }})
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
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

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productSearch = document.getElementById('pawnProductSearch');
    const pawnCards = document.querySelectorAll('.pawn-analysis-card');

    if (productSearch) {
        productSearch.addEventListener('change', function() {
            const filter = this.value.toLowerCase();
            pawnCards.forEach(card => {
                const items = card.dataset.items || '';
                card.style.display = (!filter || items.includes(filter)) ? 'block' : 'none';
            });
        });
    }

    // Handlers
    document.querySelectorAll('.pay-month-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ticket = this.dataset.ticket;
            const month = parseInt(this.dataset.month);
            const amount = parseFloat(this.dataset.amount);
            const card = document.querySelector(`.pawn-analysis-card[data-ticket="${ticket}"]`);
            const items = card ? card.dataset.items : '';
            const paidAlready = JSON.parse(card.dataset.paidMonths || '[]');
            const cumulativeMonths = [...new Set([...paidAlready, month])].sort((a,b) => a-b);
            const cumulativeAmount = cumulativeMonths.length * parseFloat(card.dataset.monthlyInterest);

            if(confirm(`Record payment of ₹${amount} for Month ${month}?`)) {
                processPayment(ticket, [month], amount, items, cumulativeMonths, cumulativeAmount);
            }
        });
    });

    document.querySelectorAll('.pay-all-due-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ticket = this.dataset.ticket;
            const months = JSON.parse(this.dataset.months || '[]');
            const amount = parseFloat(this.dataset.amount);
            const card = document.querySelector(`.pawn-analysis-card[data-ticket="${ticket}"]`);
            const items = card ? card.dataset.items : '';
            const paidAlready = JSON.parse(card.dataset.paidMonths || '[]');
            const cumulativeMonths = [...new Set([...paidAlready, ...months])].sort((a,b) => a-b);
            const cumulativeAmount = cumulativeMonths.length * parseFloat(card.dataset.monthlyInterest);

            if(confirm(`Record payment of ₹${amount} for ${months.length} months?`)) {
                processPayment(ticket, months, amount, items, cumulativeMonths, cumulativeAmount);
            }
        });
    });

    document.querySelectorAll('.undo-month-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ticket = this.dataset.ticket;
            const month = this.dataset.month;
            if(confirm(`Undo payment for Month ${month}?`)) {
                fetch("{{ route('admin.pawn.undo_interest') }}", {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    body: JSON.stringify({ticket_no: ticket, month_number: month})
                }).then(res => res.json()).then(data => {
                    if(data.success) window.location.reload();
                    else alert(data.message);
                }).catch(err => alert('Undo failed.'));
            }
        });
    });

    function processPayment(ticket, currentMonths, currentAmount, items, cumulativeMonths, cumulativeAmount) {
        fetch("{{ route('admin.pawn.record_interest') }}", {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({ticket_no: ticket, month_number: currentMonths, amount: currentAmount})
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                const tbody = document.getElementById('printItemsTableBody');
                if (tbody) {
                    tbody.innerHTML = '';
                    const today = new Date().toLocaleDateString('en-GB');
                    const rateVal = (document.querySelector('.extra-interest-input')?.value || '1.5') + '%';
                    const monthlyBase = cumulativeAmount / cumulativeMonths.length;

                    cumulativeMonths.forEach(m => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td class="text-center">Month ${m}</td>
                            <td class="text-center">${today}</td>
                            <td class="text-end">₹${monthlyBase.toLocaleString(undefined, {minimumFractionDigits: 2})}</td>
                            <td class="text-center">${rateVal}</td>
                            <td class="text-end fw-bold">₹${monthlyBase.toLocaleString(undefined, {minimumFractionDigits: 2})}</td>
                            <td class="text-center"><span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">PAID</span></td>
                        `;
                        tbody.appendChild(tr);
                    });
                }

                document.getElementById('printLoanIDTop').innerText = ticket;
                document.getElementById('printTotalSummary').innerText = `₹${parseFloat(cumulativeAmount).toLocaleString(undefined, {minimumFractionDigits: 2})}`;
                document.getElementById('printGrandTotal').innerText = `₹${parseFloat(cumulativeAmount).toLocaleString(undefined, {minimumFractionDigits: 2})}`;
                
                const lastMonth = cumulativeMonths[cumulativeMonths.length - 1];
                populateNextDue(lastMonth, cumulativeAmount / cumulativeMonths.length);

                setTimeout(() => { window.print(); window.location.reload(); }, 400);
            } else alert(data.message);
        });
    }

    function populateNextDue(lastMonth, baseAmount) {
        const table = document.getElementById('printNextDueTable');
        if (!table) return;
        table.innerHTML = '';
        let d = new Date(); d.setMonth(d.getMonth() + 1);
        for (let i = 1; i <= 2; i++) {
            const row = document.createElement('tr');
            row.innerHTML = `<td>Month ${parseInt(lastMonth)+i}</td><td>${d.toLocaleDateString('en-GB')}</td><td class="text-end">₹${parseFloat(baseAmount).toLocaleString(undefined, {minimumFractionDigits: 2})}</td><td class="text-center"><span class="badge bg-danger text-white">DUE</span></td>`;
            table.appendChild(row);
            d.setMonth(d.getMonth() + 1);
        }
    }

    const overdueModalEl = document.getElementById('overdueModal');
    const overdueModal = overdueModalEl ? new bootstrap.Modal(overdueModalEl) : null;
    const overdueContainer = document.getElementById('overdueScheduleContainer');
    let currentTicket = '';

    document.querySelectorAll('.overdue-settlement-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            currentTicket = this.dataset.ticket;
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
        const card = document.querySelector(`.pawn-analysis-card[data-ticket="${currentTicket}"]`);
        const items = card ? card.dataset.items : '';
        const m = parseInt(document.querySelector('.m-input')?.value || '1');
        const paidAlready = JSON.parse(card.dataset.paidMonths || '[]');
        const cumulativeMonths = [...new Set([...paidAlready, m])].sort((a,b) => a-b);
        const cumulativeAmount = cumulativeMonths.length * parseFloat(card.dataset.monthlyInterest);
        
        processPayment(currentTicket, [m], total, items, cumulativeMonths, cumulativeAmount);
    });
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
