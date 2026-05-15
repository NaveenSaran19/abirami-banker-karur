@extends('layouts.admin')

@section('title', 'Sale Register (விற்பனை விவரம்)')
@section('page_title', 'Sale Register (விற்பனை விவரம்)')

@section('content')
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex flex-wrap align-items-center gap-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3 d-none d-lg-block">
                        <i class="fa-solid fa-list-ul text-primary"></i>
                    </div>
                    <div>
                        <p class="text-muted x-small mb-0 text-uppercase fw-bold">விற்பனை விவரம் <small class="ms-1 opacity-50">| Sale Register</small></p>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <select id="statusFilter" class="form-select form-select-sm rounded-pill border-light bg-light px-3 fw-bold text-muted x-small" style="height: 38px; width: auto; min-width: 195px;">
                        <option value="all">அனைத்து பதிவுகள் (All)</option>
                        <option value="sale">விற்பனை (Sale)</option>
                        <option value="pawn">அடகு (Pawn)</option>
                    </select>

                    <div class="input-group input-group-sm rounded-pill overflow-hidden border border-light shadow-sm" style="width: 250px;">
                        <span class="input-group-text bg-light border-0 ps-3"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" id="instaSearch" class="form-control bg-light border-0 py-2 x-small" placeholder="உடனடி தேடல் (Instant Search...)">
                    </div>
                </div>
            </div>
            
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-pill fw-bold dropdown-toggle" style="height: 38px;" type="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-file-export me-2"></i> ஏற்றுமதி (Export)
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2">
                        <li><a class="dropdown-item py-2 x-small fw-bold" href="#"><i class="fa-solid fa-file-excel me-2 text-success"></i> Excel Ledger</a></li>
                        <li><a class="dropdown-item py-2 x-small fw-bold" href="#"><i class="fa-solid fa-file-csv me-2 text-info"></i> CSV Data</a></li>
                    </ul>
                </div>

                <a href="{{ route('admin.sales.create') }}" class="btn btn-primary btn-sm px-4 py-2 rounded-pill fw-bold shadow-sm" style="height: 38px; white-space: nowrap;">
                    <i class="fa-solid fa-plus me-2"></i> புதிய பில் (New Bill)
                </a>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-table" id="transactionTable">
                <thead class="bg-light text-muted x-small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 py-3">குறிப்பு <br><small>Reference</small></th>
                        <th class="py-3">வகை <br><small>Type</small></th>
                        <th class="py-3">வாடிக்கையாளர் <br><small>Customer Identity</small></th>
                        <th class="py-3">தேதி <br><small>Date</small></th>
                        <th class="py-3">மதிப்பு <br><small>Final Value</small></th>
                        <th class="py-3">நிலை <br><small>Status</small></th>
                        <th class="pe-4 py-3 text-end">நிர்வகி <br><small>Manage</small></th>
                    </tr>
                </thead>
                <tbody id="transactionTableBody">
                    @forelse($transactions as $trans)
                    <tr class="transaction-row" data-type="{{ strtolower($trans->type) }}">
                        <td class="ps-4 fw-bold text-dark x-small">{{ $trans->reference }}</td>
                        <td>
                            <span class="badge {{ $trans->type === 'Sale' ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info' }} px-3 rounded-pill fw-bold" style="font-size: 10px;">
                                {{ $trans->type }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary-subtle text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                    {{ substr($trans->customer->name ?? 'W', 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark small">{{ $trans->customer->name ?? 'Walk-in Customer' }}</div>
                                    <div class="x-small text-muted"><i class="fa-solid fa-phone me-1"></i> {{ $trans->customer->phone ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small text-muted">{{ \Carbon\Carbon::parse($trans->date)->format('d M, Y') }}</td>
                        <td class="fw-bold text-dark small">
                            <i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($trans->amount, 2) }}
                        </td>
                        <td>
                            @if($trans->type === 'Sale')
                                <span class="badge bg-success-subtle text-success px-3 rounded-pill fw-bold" style="font-size: 10px;">COMPLETED</span>
                            @else
                                <span class="badge {{ in_array(strtolower($trans->status), ['active', 'ACTIVE']) ? 'bg-warning-subtle text-warning' : 'bg-success-subtle text-success' }} px-3 rounded-pill fw-bold" style="font-size: 10px;">
                                    {{ strtoupper($trans->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.sales.show', ['id' => $trans->id, 'type' => $trans->type]) }}" class="btn btn-sm btn-icon hover-primary shadow-sm" title="Transaction Audit (தணிக்கை)">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <button type="button" onclick="quickPrint('{{ route('admin.sales.show', ['id' => $trans->id, 'type' => $trans->type, 'print' => 1]) }}')" class="btn btn-sm btn-icon hover-success shadow-sm" title="A4 Print (அச்சிடுக)">
                                    <i class="fa-solid fa-print"></i>
                                </button>
                                @if($trans->type === 'Pawn' && in_array(strtolower($trans->status), ['active', 'ACTIVE']))
                                    <a href="{{ route('admin.pawn.redemption', ['ticket' => $trans->reference]) }}" class="btn btn-sm btn-icon hover-info shadow-sm" title="Quick Redemption (மீட்பு)">
                                        <i class="fa-solid fa-hand-holding-hand"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="py-4 text-center">
                                <i class="fa-solid fa-folder-open fs-1 d-block mb-3 opacity-25"></i>
                                <div class="fw-bold">No transactions found in registry</div>
                                <div class="small">Try adjusting your filters or record a new transaction.</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($transactions->hasPages())
    <div class="card-footer bg-white border-0 py-3 px-4 border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">Showing results in current registry view</div>
            <div>
                {{ $transactions->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    .custom-table tbody td {
        padding: 1.1rem 0.75rem;
        border-bottom: 1px solid #f8fafc;
    }
    #instaSearch { font-size: 0.85rem !important; }
    #instaSearch::placeholder { font-size: 0.75rem; opacity: 0.7; }
    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #64748b;
        border: none;
        transition: all 0.2s;
    }
    .hover-primary:hover { background: #e0f2fe; color: #0284c7; transform: translateY(-2px); }
    .hover-success:hover { background: #dcfce7; color: #16a34a; transform: translateY(-2px); }
    .hover-info:hover { background: #e0f2fe; color: #0284c7; transform: translateY(-2px); }
</style>

<!-- Hidden Iframe for Quick Print -->
<iframe id="printFrame" style="display:none;"></iframe>
@endsection

@section('scripts')
<script>
function quickPrint(url) {
    const btn = event.currentTarget;
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    const frame = document.getElementById('printFrame');
    frame.src = url;
    frame.onload = function() {
        try {
            frame.contentWindow.focus();
            frame.contentWindow.print();
        } catch (e) {
            console.error("Print failed:", e);
            window.location.href = url;
        } finally {
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }, 1000);
        }
    };
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('instaSearch');
    const statusFilter = document.getElementById('statusFilter');
    const tableBody = document.getElementById('transactionTableBody');
    const rows = tableBody.getElementsByClassName('transaction-row');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedStatus = statusFilter.value;

        Array.from(rows).forEach(row => {
            const text = row.textContent.toLowerCase();
            const type = row.getAttribute('data-type');
            
            const matchesSearch = text.includes(searchTerm);
            const matchesStatus = selectedStatus === 'all' || type === selectedStatus;

            if (matchesSearch && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
});
</script>
@endsection
