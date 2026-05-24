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
                                <button type="button" class="btn btn-sm btn-icon hover-warning shadow-sm edit-trans-btn" 
                                    data-id="{{ $trans->id }}" 
                                    data-type="{{ $trans->type }}" 
                                    data-reference="{{ $trans->reference }}" 
                                    data-amount="{{ $trans->amount }}" 
                                    data-date="{{ \Carbon\Carbon::parse($trans->date)->format('Y-m-d') }}" 
                                    data-status="{{ $trans->status }}" 
                                    data-customer="{{ $trans->customer->name ?? 'Walk-in Customer' }}"
                                    title="Edit / Delete (திருத்து / நீக்கு)">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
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

    // --- Edit / Delete Transaction Dialog Flow ---
    const editModal = new bootstrap.Modal(document.getElementById('editTransactionModal'));
    
    document.querySelectorAll('.edit-trans-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const type = this.dataset.type;
            
            if (type === 'Pawn') {
                let pawnEditUrl = "{{ route('admin.pawn.edit', ['id' => ':id']) }}";
                window.location.href = pawnEditUrl.replace(':id', id);
                return;
            }

            const reference = this.dataset.reference;
            const amount = this.dataset.amount;
            const date = this.dataset.date;
            const status = this.dataset.status;
            const customer = this.dataset.customer;

            document.getElementById('editTransId').value = id;
            document.getElementById('editTransType').value = type;
            document.getElementById('editTransCustomer').value = customer;
            document.getElementById('editTransRef').value = reference;
            document.getElementById('editTransDate').value = date;
            document.getElementById('editTransAmount').value = amount;

            const statusSelect = document.getElementById('editTransStatus');
            statusSelect.innerHTML = '';

            if (type === 'Pawn') {
                statusSelect.innerHTML = `
                    <option value="active">Active (அடகு செயல்பாட்டில் உள்ளது)</option>
                    <option value="redeemed">Redeemed (மீட்கப்பட்டது)</option>
                `;
            } else {
                statusSelect.innerHTML = `
                    <option value="paid">PAID (செலுத்தப்பட்டது)</option>
                    <option value="partial">PARTIAL (பகுதி செலுத்தப்பட்டது)</option>
                    <option value="due">DUE (நிலுவையில் உள்ளது)</option>
                `;
            }
            statusSelect.value = status.toLowerCase();

            editModal.show();
        });
    });

    // --- Save Transaction Changes ---
    document.getElementById('saveTransactionBtn').addEventListener('click', function() {
        const id = document.getElementById('editTransId').value;
        const type = document.getElementById('editTransType').value;
        const date = document.getElementById('editTransDate').value;
        const amount = document.getElementById('editTransAmount').value;
        const status = document.getElementById('editTransStatus').value;

        let saveUrl = "{{ route('admin.sales.update_transaction', ['id' => ':id']) }}?type=" + type;
        let url = saveUrl.replace(':id', id);

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ date: date, amount: amount, status: status })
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
        .catch(err => alert('Failed to save changes.'));
    });

    // --- Delete Transaction ---
    document.getElementById('deleteTransactionBtn').addEventListener('click', function() {
        const id = document.getElementById('editTransId').value;
        const type = document.getElementById('editTransType').value;
        const reference = document.getElementById('editTransRef').value;

        if (confirm(`CAUTION: Are you absolutely sure you want to permanently delete Transaction ${reference}? All associated items and payments will be permanently removed!`)) {
            let deleteUrl = "{{ route('admin.sales.delete_transaction', ['id' => ':id']) }}?type=" + type;
            let url = deleteUrl.replace(':id', id);

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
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
            .catch(err => alert('Failed to delete transaction.'));
        }
    });
});
</script>

<!-- Edit Transaction Modal (விற்பனை/அடகு திருத்துதல்) -->
<div class="modal fade" id="editTransactionModal" tabindex="-1" aria-labelledby="editTransactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white py-3 px-4">
                <h5 class="modal-title fw-bold" id="editTransactionModalLabel">
                    <i class="fa-solid fa-pen-to-square me-2"></i>திருத்துதல் / திருத்தம் (Edit Transaction)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="editTransactionForm">
                    <input type="hidden" id="editTransId">
                    <input type="hidden" id="editTransType">
                    
                    <div class="mb-3">
                        <label class="form-label x-small text-muted text-uppercase fw-bold">வாடிக்கையாளர் (Customer)</label>
                        <input type="text" id="editTransCustomer" class="form-control border-0 bg-light rounded-3 fw-bold" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label x-small text-muted text-uppercase fw-bold">குறிப்பு (Reference ID)</label>
                        <input type="text" id="editTransRef" class="form-control border-0 bg-light rounded-3 fw-bold" readonly>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label x-small text-muted text-uppercase fw-bold">தேதி (Date)</label>
                            <input type="date" id="editTransDate" class="form-control border-light rounded-3 fw-bold">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label x-small text-muted text-uppercase fw-bold">மதிப்பு (Amount / Value)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-light text-muted fw-bold">₹</span>
                                <input type="number" step="0.01" id="editTransAmount" class="form-control border-light rounded-3 fw-bold text-end">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label x-small text-muted text-uppercase fw-bold">நிலை (Status)</label>
                        <select id="editTransStatus" class="form-select border-light rounded-3 fw-bold">
                            <!-- Options will be populated dynamically based on type -->
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-top-0 d-flex justify-content-between p-3 px-4">
                <button type="button" id="deleteTransactionBtn" class="btn btn-outline-danger px-4 rounded-pill fw-bold">
                    <i class="fa-solid fa-trash me-2"></i>நீக்கு (Delete)
                </button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light px-3 rounded-pill fw-bold" data-bs-dismiss="modal">மூடுக (Close)</button>
                    <button type="button" id="saveTransactionBtn" class="btn btn-primary px-4 rounded-pill fw-bold shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-2"></i>சேமி (Save)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
