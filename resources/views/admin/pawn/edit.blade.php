@extends('layouts.admin')

@section('title', 'Edit Pawn Entry (அடகு விவரம் திருத்துதல்)')
@section('page_title', 'Edit Pawn Entry (அடகு விவரம் திருத்துதல்)')

@section('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .pawn-input {
        border: none;
        background: transparent;
        font-weight: 600;
        padding: 5px;
        width: 100%;
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
    }
    .pawn-input:focus {
        outline: none;
        border-bottom-color: var(--bs-info);
        background: rgba(13, 202, 240, 0.02);
    }
    .input-group-text { font-size: 0.8rem; }
    #customerSearchInput { font-size: 0.85rem !important; }
    #customerSearchInput::placeholder { font-size: 0.75rem; opacity: 0.7; }
    .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        color: #6c757d;
        border: none;
        transition: all 0.2s;
    }
    .hover-danger:hover { background: #ffeef0; color: #dc3545; }
    
    .custom-dropdown-menu {
        position: absolute !important;
        top: 100% !important;
        left: 0 !important;
        z-index: 1000;
        background-color: #fff;
    }
    .customer-option {
        cursor: pointer;
        transition: all 0.2s;
    }
    .customer-option:hover {
        background-color: #f0f7ff;
        padding-left: 1.25rem !important;
    }
    .customer-option:last-child { border-bottom: none !important; }
</style>
@endsection

@section('content')
<div class="row g-4">
    <!-- Customer Selection & Header info -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="row g-3 align-items-center">
                    <!-- Customer Selection -->
                    <div class="col-12 col-md-5">
                        <div class="d-flex align-items-center bg-light rounded-3 px-3 py-1">
                            <label class="fw-bold small text-muted text-uppercase mb-0 me-3" style="white-space: nowrap;">வாடிக்கையாளர் <br><small class="x-small">Customer</small></label>
                            <div class="input-group align-items-center flex-grow-1 position-relative" id="customerSearchGroup">
                                <i class="fa-solid fa-magnifying-glass text-muted ms-2"></i>
                                <input type="text" class="form-control border-0 bg-transparent py-2 shadow-none fw-bold" id="customerSearchInput" placeholder="வாடிக்கையாளர் பெயர் / எண் (Search Name/Phone...)" value="{{ $pawn->customer->name }} - {{ $pawn->customer->phone }}" autocomplete="off">
                                <input type="hidden" id="customerSelect" value="{{ $pawn->customer_id }}">
                                <ul class="dropdown-menu w-100 border-0 shadow-lg mt-1 overflow-auto custom-dropdown-menu" id="customerResults" style="max-height: 300px; border-radius: 15px; display: none;">
                                    @foreach($customers as $customer)
                                        <li class="customer-option dropdown-item py-2 px-3 border-bottom border-light" 
                                            data-id="{{ $customer->id }}" 
                                            data-name="{{ $customer->name }}" 
                                            data-phone="{{ $customer->phone }}" 
                                            data-address="{{ $customer->address }}" 
                                            data-kyc="{{ $customer->kyc_type }}: {{ $customer->kyc_no }}">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $customer->name }}</div>
                                                    <div class="x-small text-muted"><i class="fa-solid fa-phone me-1"></i>{{ $customer->phone }}</div>
                                                </div>
                                                <div class="x-small badge bg-light text-muted border">ID: #{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                                <button class="btn btn-primary btn-sm rounded-circle ms-3 shadow-sm d-flex align-items-center justify-content-center" type="button" style="width: 32px; height: 32px; padding: 0; min-width: 32px;" data-bs-toggle="modal" data-bs-target="#newCustomerModal" title="Add New Customer Profile">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Date Selection -->
                    <div class="col-12 col-md-3">
                        <div class="d-flex align-items-center bg-light rounded-3 px-3 py-1">
                            <label class="fw-bold small text-muted text-uppercase mb-0 me-3" style="white-space: nowrap;">அடகு தேதி <br><small class="x-small">Pawn Date</small></label>
                            <input type="text" name="pawn_date" id="pawnDate" class="form-control bg-transparent border-0 py-2 shadow-none fw-bold text-end" value="{{ \Carbon\Carbon::parse($pawn->pawn_date)->format('Y-m-d') }}" required>
                        </div>
                    </div>

                    <!-- Ticket Number (Standard Input Box) -->
                    <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
                            <label class="d-block text-start text-muted small fw-bold text-uppercase mb-2">அடகு சீட்டு எண் (Ticket No)</label>
                            <input type="text" class="form-control form-control-lg fw-bold text-primary border-2" style="letter-spacing: 1px;" id="ticketNoInput" placeholder="சீட்டு எண்" value="{{ $pawn->ticket_no }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pawn Table -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="pawnTable">
                        <thead class="bg-light">
                            <tr class="text-uppercase x-small fw-bold text-muted">
                                <th class="ps-4 py-3" width="60">S.No</th>
                                <th class="py-3">பொருளின் பெயர் <br><small>Item Name</small></th>
                                <th class="py-3 text-center" width="120">எண்ணிக்கை <br><small>Qty (pcs)</small></th>
                                <th class="py-3 text-center" width="150">எடை <br><small>Weight (g)</small></th>
                                <th class="py-3 text-center" width="150">விலை <br><small>Rate (₹/g)</small></th>
                                <th class="py-3 text-center" width="140">வட்டி <br><small>Interest (%)</small></th>
                                <th class="py-3 text-center" width="160">மொத்தம் <br><small>Total (₹)</small></th>
                                <th class="py-3 text-center" width="140">காலம் <br><small>Tenure (M)</small></th>
                                <th class="pe-4 py-3 text-end" width="80">செயல் <br><small>Action</small></th>
                            </tr>
                        </thead>
                        <tbody id="pawnTableBody">
                            @foreach($pawn->items as $index => $item)
                            <tr>
                                <td class="ps-4 text-muted small fw-medium">{{ $index + 1 }}</td>
                                <td>
                                    <input type="text" class="pawn-input" value="{{ $item->product_name }}" placeholder="Gold Ring, etc..." required>
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm border-0 bg-light pcs-input text-center" value="{{ $item->quantity }}">
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control border-0 bg-light qty-input" value="{{ $item->weight }}" step="0.001">
                                        <span class="input-group-text bg-white border-0">g</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-white border-0">₹</span>
                                        <input type="number" class="form-control border-0 bg-light rate-input" value="{{ $item->rate }}">
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control border-0 bg-light interest-input text-center" value="{{ $pawn->interest_rate }}" step="0.1">
                                        <span class="input-group-text bg-white border-0">%</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-white border-0 text-primary fw-bold">₹</span>
                                        <input type="number" class="form-control border-0 bg-light total-input fw-bold text-primary" value="{{ $item->total }}" step="0.01">
                                    </div>
                                    <div class="x-small text-muted text-center mt-1 row-calc-helper" style="font-size: 9px; opacity: 0.7;">
                                        {{ $item->quantity }} × ₹{{ number_format($item->rate, 2) }} = ₹{{ number_format($item->total, 2) }}
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control border-0 bg-light tenure-input text-center" value="{{ $pawn->tenure_months }}">
                                        <span class="input-group-text bg-white border-0">M</span>
                                    </div>
                                </td>
                                <td class="pe-4 text-end">
                                    <button type="button" class="btn btn-sm btn-icon hover-danger remove-row"><i class="fa-solid fa-trash-can"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="bg-light p-3 border-top d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        <i class="fa-solid fa-circle-info me-2 text-info"></i>
                        <span>எண்ணிக்கை அல்லது விலையை மாற்றினால் மொத்தம் தானாகவே கணக்கிடப்படும். <br><small>Changing <strong>quantity</strong> or <strong>rate</strong> will automatically update the total amount.</small></span>
                    </div>
                    <div class="x-small text-uppercase fw-bold ls-1 opacity-50 text-end">
                        எண்ணிக்கை × விலை = மொத்தம் <br>
                        <small>Qty × Rate = Total</small>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 p-4 pt-0">
                <div class="row g-3 justify-content-between">
                    <div class="col-auto">
                        <button type="button" class="btn btn-outline-info border-0 fw-bold rounded-pill px-4" id="addPawnRow">
                            <i class="fa-solid fa-plus-circle me-2"></i> பொருள் சேர்க்க (Add Item)
                        </button>
                    </div>
                    <div class="col-12 col-md-5">
                        <div class="p-4 bg-light rounded-4 border border-info border-opacity-10 shadow-sm">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted fw-bold small text-uppercase">அசல் தொகை <br><small class="opacity-50">Principal Amount</small></span>
                                <div class="input-group input-group-sm w-50 shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-0 text-dark fw-bold">₹</span>
                                    <input type="number" class="form-control border-0 bg-white text-dark fw-bold text-end fs-5" id="totalPrincipal" value="{{ $pawn->total_amount }}" step="0.01" style="outline: none;">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mb-3 border-bottom pb-2 align-items-center">
                                <span class="text-muted small fw-bold">மொத்த வட்டி (<span id="tenureLabel">{{ $pawn->tenure_months }}</span> மாதங்கள்) <br><small class="opacity-50 text-uppercase" style="font-size: 9px;">Total Interest (Full Tenure Period)</small></span>
                                <div class="input-group input-group-sm w-50 shadow-sm rounded-3 overflow-hidden border">
                                    <span class="input-group-text bg-white border-0 text-primary fw-bold">₹</span>
                                    <input type="number" class="form-control border-0 bg-white text-primary fw-bold text-end fs-6" id="totalInterest" value="{{ $pawn->total_interest }}" step="0.01" style="outline: none;">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mb-4 align-items-center">
                                <span class="text-dark fw-bold">மீட்புத் தொகை (Estimated) <br><small class="opacity-50 text-uppercase" style="font-size: 9px;">Estimated Redemption Amount</small></span>
                                <div class="input-group w-50 shadow-sm rounded-3 overflow-hidden border border-info border-opacity-25">
                                    <span class="input-group-text bg-white border-0 text-info fw-bold">₹</span>
                                    <input type="number" class="form-control border-0 bg-white text-info fw-bold text-end fs-4" id="finalPayable" value="{{ $pawn->total_amount + $pawn->total_interest }}" step="0.01" style="outline: none;">
                                </div>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="button" class="btn btn-info text-white py-3 fw-bold rounded-4 shadow transition-all" id="savePawn">
                                    <i class="fa-solid fa-file-invoice me-2"></i> சீட்டு புதுப்பி (Update Ticket)
                                </button>
                            </div>

                            <!-- Calculation Notice Box -->
                            <div class="bg-info bg-opacity-10 p-3 rounded-4 border border-info border-opacity-10 mb-3 animate__animated animate__fadeIn">
                                <div class="d-flex align-items-center text-info mb-1">
                                    <i class="fa-solid fa-calculator me-2"></i>
                                    <span class="fw-bold small text-uppercase ls-1">Recalculation Notice</span>
                                </div>
                                <p class="small text-dark mb-0 opacity-75" style="font-size: 11px;">
                                    Interest is automatically recalculated based on tenure. Changing months will update total interest and redemption totals instantly.
                                </p>
                            </div>
                            
                            <div class="text-start small text-muted border-top pt-2">
                                <p class="mb-0 x-small italic"><i class="fa-solid fa-circle-info me-1"></i> Displayed interest is based on current tenure, not fixed to initial 12 months.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Customer Modal -->
<div class="modal fade" id="newCustomerModal" tabindex="-1" aria-labelledby="newCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0 py-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 p-2 rounded-3 me-3">
                        <i class="fa-solid fa-user-plus fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold" id="newCustomerModalLabel">New Customer Profile</h5>
                        <p class="mb-0 small text-white-50">Customer ID: #{{ str_pad($next_customer_id, 5, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="newCustomerForm" novalidate>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Full Name</label>
                            <input type="text" class="form-control bg-light border-0 py-2 rounded-3" id="modal_name" name="name" required placeholder="Enter customer full name">
                            <div class="invalid-feedback x-small">Please enter customer full name.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Mobile Number</label>
                            <input type="tel" class="form-control bg-light border-0 py-2 rounded-3" id="modal_phone" name="phone" required placeholder="Enter 10-digit mobile number" maxlength="10" pattern="[0-9]{10}">
                            <div class="invalid-feedback x-small">Please enter a valid 10-digit mobile number.</div>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">KYC Type</label>
                            <select class="form-select bg-light border-0 py-2 rounded-3" id="modal_kyc_type" name="kyc_type">
                                <option value="Aadhar" selected>Aadhar Card</option>
                                <option value="PAN">PAN Card</option>
                                <option value="VoterID">Voter ID</option>
                                <option value="DrivingLicense">Driving License</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">KYC Number</label>
                            <input type="text" class="form-control bg-light border-0 py-2 rounded-3" id="modal_kyc_no" name="kyc_no" placeholder="Enter KYC number">
                            <div class="invalid-feedback x-small" id="kycFeedback">Please enter a valid ID format.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Full Address</label>
                            <textarea class="form-control bg-light border-0 py-2 rounded-3" id="modal_address" name="address" rows="3" placeholder="Enter residential address"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light px-4 fw-bold text-muted border" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary px-4 fw-bold" id="saveModalCustomer">
                    <i class="fa-solid fa-save me-2"></i> Save to Registry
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
    // Initialize Flatpickr
    flatpickr("#pawnDate", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d/m/Y",
        allowInput: true
    });

    // --- Customer Insta-Search Logic ---
    const searchInput = document.getElementById('customerSearchInput');
    const resultsMenu = document.getElementById('customerResults');
    const hiddenSelect = document.getElementById('customerSelect');
    const options = document.querySelectorAll('.customer-option');

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        let hasResults = false;
        
        const existingNoResults = resultsMenu.querySelector('.no-results');
        if (existingNoResults) existingNoResults.remove();

        if (query.length > 0) {
            resultsMenu.style.display = 'block';
            const currentOptions = resultsMenu.querySelectorAll('.customer-option');
            currentOptions.forEach(opt => {
                const name = opt.dataset.name.toLowerCase();
                const phone = opt.dataset.phone.toLowerCase();
                if (name.includes(query) || phone.includes(query)) {
                    opt.style.display = 'block';
                    hasResults = true;
                } else {
                    opt.style.display = 'none';
                }
            });
            
            if (!hasResults) {
                const noResults = document.createElement('li');
                noResults.className = 'dropdown-item py-3 text-center text-muted small no-results';
                noResults.innerHTML = '<i class="fa-solid fa-user-slash d-block mb-1 fs-4 opacity-25"></i> No customers found';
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

    options.forEach(opt => {
        opt.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const phone = this.dataset.phone;
            
            hiddenSelect.value = id;
            searchInput.value = `${name} - ${phone}`;
            resultsMenu.style.display = 'none';
            
            const event = new Event('change');
            hiddenSelect.dispatchEvent(event);
        });
    });

    const tableBody = document.getElementById('pawnTableBody');
    const addRowBtn = document.getElementById('addPawnRow');
    const totalPrincipalDisplay = document.getElementById('totalPrincipal');

    let rowCount = {{ $pawn->items->count() }};

    function attachRowListeners(row) {
        const pcsInp = row.querySelector('.pcs-input');
        const qtyInp = row.querySelector('.qty-input');
        const rateInp = row.querySelector('.rate-input');
        const totalInp = row.querySelector('.total-input');
        const removeBtn = row.querySelector('.remove-row');

        const calculateRow = (manual = false) => {
            const pcs = parseFloat(pcsInp.value) || 0;
            const rate = parseFloat(rateInp.value) || 0;
            const calcHelper = row.querySelector('.row-calc-helper');
            
            if (!manual && rate > 0) {
                const total = pcs * rate;
                totalInp.value = total.toFixed(2);
                
                if (calcHelper) {
                    calcHelper.innerHTML = `<span class="text-primary">${pcs}</span> × <span class="text-primary">₹${rate.toLocaleString()}</span> = <span class="fw-bold">₹${total.toLocaleString()}</span>`;
                }
            } else if (manual) {
                if (calcHelper) calcHelper.textContent = "Manual Override";
            }
            
            calculateGrandTotal();
        };

        qtyInp.addEventListener('input', () => calculateRow(false));
        rateInp.addEventListener('input', () => calculateRow(false));
        totalInp.addEventListener('input', () => calculateRow(true));
        
        row.querySelector('.interest-input').addEventListener('input', function() {
            syncGlobalValues(this, '.interest-input');
        });
        
        row.querySelector('.tenure-input').addEventListener('input', function() {
            syncGlobalValues(this, '.tenure-input');
        });

        removeBtn.addEventListener('click', () => {
            row.remove();
            calculateGrandTotal();
        });
    }

    // Attach listeners to already rendered database rows
    tableBody.querySelectorAll('tr').forEach(row => {
        attachRowListeners(row);
    });

    function createRow() {
        rowCount++;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="ps-4 text-muted small fw-medium">${rowCount}</td>
            <td>
                <input type="text" class="pawn-input" placeholder="Gold Ring, etc..." required>
            </td>
            <td>
                <input type="number" class="form-control form-control-sm border-0 bg-light pcs-input text-center" value="1">
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <input type="number" class="form-control border-0 bg-light qty-input" value="1.000" step="0.001">
                    <span class="input-group-text bg-white border-0">g</span>
                </div>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-0">₹</span>
                    <input type="number" class="form-control border-0 bg-light rate-input" placeholder="0">
                </div>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <input type="number" class="form-control border-0 bg-light interest-input text-center" value="{{ $pawn->interest_rate }}" step="0.1">
                    <span class="input-group-text bg-white border-0">%</span>
                </div>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-0 text-primary fw-bold">₹</span>
                    <input type="number" class="form-control border-0 bg-light total-input fw-bold text-primary" value="0" step="0.01">
                </div>
                <div class="x-small text-muted text-center mt-1 row-calc-helper" style="font-size: 9px; opacity: 0.7;">
                    எண்ணிக்கை × விலை
                </div>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <input type="number" class="form-control border-0 bg-light tenure-input text-center" value="{{ $pawn->tenure_months }}">
                    <span class="input-group-text bg-white border-0">M</span>
                </div>
            </td>
            <td class="pe-4 text-end">
                <button type="button" class="btn btn-sm btn-icon hover-danger remove-row"><i class="fa-solid fa-trash-can"></i></button>
            </td>
        `;
        tableBody.appendChild(row);
        attachRowListeners(row);
        row.querySelector('.pawn-input').focus();
    }

    function calculateGrandTotal(manualType = null) {
        let totalPrincipal = 0;
        let totalInterestOverall = 0;
        let globalTenure = 0;

        const rows = document.querySelectorAll('#pawnTableBody tr');
        rows.forEach(row => {
            const principal = parseFloat(row.querySelector('.total-input').value) || 0;
            const rate = parseFloat(row.querySelector('.interest-input').value) || 0;
            const tenure = parseInt(row.querySelector('.tenure-input').value) || 0;
            globalTenure = tenure;

            const monthlyInt = (principal * rate) / 100;
            totalPrincipal += principal;
            totalInterestOverall += (monthlyInt * tenure);
        });

        const tenureLabel = document.getElementById('tenureLabel');
        if (tenureLabel) tenureLabel.textContent = globalTenure;

        const principalInp = document.getElementById('totalPrincipal');
        const interestInp = document.getElementById('totalInterest');
        const finalInp = document.getElementById('finalPayable');

        if (manualType === null || manualType === false) {
            principalInp.value = totalPrincipal.toFixed(2);
            interestInp.value = totalInterestOverall.toFixed(2);
            finalInp.value = (totalPrincipal + totalInterestOverall).toFixed(2);
        } else {
            let currentPrincipal = parseFloat(principalInp.value) || 0;
            let currentInterest = parseFloat(interestInp.value) || 0;
            let currentFinal = parseFloat(finalInp.value) || 0;

            if (manualType === 'principal' || manualType === 'interest') {
                finalInp.value = (currentPrincipal + currentInterest).toFixed(2);
            } else if (manualType === 'final') {
                interestInp.value = (currentFinal - currentPrincipal).toFixed(2);
            }
        }
    }

    function syncGlobalValues(sourceInput, selector) {
        const newVal = sourceInput.value;
        document.querySelectorAll(selector).forEach(input => {
            if (input !== sourceInput) input.value = newVal;
        });
        calculateGrandTotal(false);
    }

    document.getElementById('totalPrincipal').addEventListener('input', () => calculateGrandTotal('principal'));
    document.getElementById('totalInterest').addEventListener('input', () => calculateGrandTotal('interest'));
    document.getElementById('finalPayable').addEventListener('input', () => calculateGrandTotal('final'));

    addRowBtn.addEventListener('click', createRow);

    document.getElementById('savePawn').addEventListener('click', function() {
        const customerId = document.getElementById('customerSelect').value;
        if (!customerId) {
            alert('Please select a customer first!');
            return;
        }

        const items = [];
        tableBody.querySelectorAll('tr').forEach(row => {
            items.push({
                product_name: row.querySelector('.pawn-input').value,
                quantity: row.querySelector('.pcs-input').value,
                weight: row.querySelector('.qty-input').value,
                rate: row.querySelector('.rate-input').value,
                total: row.querySelector('.total-input').value,
                interest: row.querySelector('.interest-input').value,
                tenure: row.querySelector('.tenure-input').value
            });
        });

        const ticketNo = document.getElementById('ticketNoInput').value;
        if (!ticketNo) {
            alert('அடகு சீட்டு எண் (Ticket No) உள்ளிடவும்!');
            return;
        }

        if (items.length === 0) {
            alert('Please add at least one item!');
            return;
        }

        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving Changes...';

        fetch("{{ route('admin.pawn.update', ['id' => $pawn->id]) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                customer_id: customerId,
                ticket_no: document.getElementById('ticketNoInput').value,
                pawn_date: document.getElementById('pawnDate').value,
                total_interest: document.getElementById('totalInterest').value,
                total_amount: document.getElementById('totalPrincipal').value,
                items: items
            })
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok) {
                throw data;
            }
            return data;
        })
        .then(data => {
            if (data.success) {
                alert('Pawn ticket successfully updated!');
                window.location.href = "{{ route('admin.sales.index') }}";
            } else {
                alert('Error: ' + data.message);
                this.disabled = false;
                this.innerHTML = '<i class="fa-solid fa-file-invoice me-2"></i> சீட்டு புதுப்பி (Update Ticket)';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            let msg = 'Unknown Error';
            
            if (error.errors) {
                msg = Object.values(error.errors).flat().join('\n');
            } else if (error.message) {
                msg = error.message;
            }
            
            alert('Something went wrong:\n' + msg);
            this.disabled = false;
            this.innerHTML = '<i class="fa-solid fa-file-invoice me-2"></i> சீட்டு புதுப்பி (Update Ticket)';
        });
    });

    // --- KYC Pattern Logic ---
    const kycTypeSelect = document.getElementById('modal_kyc_type');
    const kycNumberInput = document.getElementById('modal_kyc_no');
    const kycFeedback = document.getElementById('kycFeedback');

    const kycPatterns = {
        'Aadhar': { pattern: '^[0-9]{4}[ -]?[0-9]{4}[ -]?[0-9]{4}$', placeholder: '12-digit Number', hint: '12 digits (Ex: 1234 5678 9012)' },
        'PAN': { pattern: '^[A-Za-z]{5}[0-9]{4}[A-Za-z]{1}$', placeholder: 'ABCDE1234F', hint: 'Format: ABCDE1234F' },
        'VoterID': { pattern: '^[A-Za-z]{3}[0-9]{7}$', placeholder: 'ABC1234567', hint: 'Format: ABC1234567' },
        'DrivingLicense': { pattern: '.*', placeholder: 'Enter DL number', hint: 'Enter valid DL number' }
    };

    function updateKycValidation() {
        const type = kycTypeSelect.value;
        const config = kycPatterns[type] || { pattern: '.*', placeholder: 'Enter number', hint: 'Please enter a valid format' };
        
        kycNumberInput.setAttribute('pattern', config.pattern);
        kycNumberInput.setAttribute('placeholder', config.placeholder);
        if (kycFeedback) kycFeedback.textContent = config.hint;
    }

    kycTypeSelect.addEventListener('change', updateKycValidation);
    updateKycValidation();

    // Reset validation and form states when Customer Modal opens
    const modalEl = document.getElementById('newCustomerModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function() {
            const form = document.getElementById('newCustomerForm');
            if (form) {
                form.classList.remove('was-validated');
                form.reset();
            }
            updateKycValidation();
        });
    }

    document.getElementById('saveModalCustomer').addEventListener('click', function() {
        const btn = this;
        const form = document.getElementById('newCustomerForm');
        
        form.classList.add('was-validated');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);
        const payload = {};
        formData.forEach((value, key) => payload[key] = value);
        
        const name = payload.name;
        const phone = payload.phone;
        const address = payload.address;
        const kyc_type = payload.kyc_type;
        const kyc_no = payload.kyc_no;

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';

        fetch("{{ route('admin.customers.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(payload)
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Validation Error');
            }
            return data;
        })
        .then(data => {
            if (data.success) {
                const resultsMenu = document.getElementById('customerResults');
                const newLi = document.createElement('li');
                newLi.className = 'customer-option dropdown-item py-2 px-3 border-bottom border-light';
                newLi.setAttribute('data-id', data.customer.id);
                newLi.setAttribute('data-name', name);
                newLi.setAttribute('data-phone', phone);
                newLi.setAttribute('data-address', address);
                newLi.setAttribute('data-kyc', `${kyc_type}: ${kyc_no}`);
                
                newLi.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold text-dark">${name}</div>
                            <div class="x-small text-muted"><i class="fa-solid fa-phone me-1"></i>${phone}</div>
                        </div>
                        <div class="x-small badge bg-light text-muted border">ID: #${String(data.customer.id).padStart(4, '0')}</div>
                    </div>
                `;
                
                newLi.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const n = this.dataset.name;
                    const p = this.dataset.phone;
                    document.getElementById('customerSelect').value = id;
                    document.getElementById('customerSearchInput').value = `${n} - ${p}`;
                    resultsMenu.style.display = 'none';
                    document.getElementById('customerSelect').dispatchEvent(new Event('change'));
                });

                resultsMenu.appendChild(newLi);

                const hiddenSelect = document.getElementById('customerSelect');
                hiddenSelect.value = data.customer.id;
                document.getElementById('customerSearchInput').value = `${name} - ${phone}`;
                hiddenSelect.dispatchEvent(new Event('change'));
                
                const modal = bootstrap.Modal.getInstance(document.getElementById('newCustomerModal'));
                modal.hide();
                form.reset();
                alert('Customer added and selected successfully!');
            } else {
                let errorMsg = data.message || 'Error saving customer';
                if (data.errors) {
                    errorMsg = Object.values(data.errors).flat().join('\n');
                }
                alert(errorMsg);
            }
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-save me-2"></i> Save to Registry';
        })
        .catch(error => {
            console.error('Error:', error);
            alert('System Error: ' + error.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-save me-2"></i> Save to Registry';
        });
    });
});
</script>
@endsection
