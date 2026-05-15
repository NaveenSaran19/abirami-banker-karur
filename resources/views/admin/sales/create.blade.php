@extends('layouts.admin')

@section('title', 'Billing (பில்லிங்)')
@section('page_title', 'Generate New Bill (புதிய பில் உருவாக்கு)')

@section('content')
<div class="row g-4">
    <!-- Customer Selection -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-md-4">
                        <div class="d-flex align-items-center bg-light rounded-3 px-3">
                            <label class="fw-bold small text-muted text-uppercase mb-0 me-3" style="white-space: nowrap;">வாடிக்கையாளர் <br><small class="x-small">Customer</small></label>
                            <select class="form-select border-0 bg-transparent py-2 shadow-none fw-bold" id="customerSelect">
                                <option value="" data-address="General Walk-in" data-kyc="N/A">வாடிக்கையாளர் (Walk-in)</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" 
                                            data-address="{{ $customer->address }}" 
                                            data-kyc="{{ $customer->kyc_type }}: {{ $customer->kyc_no }}">
                                        {{ $customer->name }} - {{ $customer->phone }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="d-flex align-items-center bg-light rounded-3 px-3">
                            <label class="fw-bold small text-muted text-uppercase mb-0 me-3" style="white-space: nowrap;">தேதி <br><small class="x-small">Date</small></label>
                            <input type="date" class="form-control border-0 bg-transparent py-2 shadow-none fw-bold" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col-12 col-md-5 text-md-end">
                        <div class="d-inline-block bg-primary bg-opacity-10 p-2 px-4 rounded-3 border border-primary border-opacity-10">
                            <span class="text-primary small fw-bold text-uppercase">இன்வாய்ஸ் எண் <br><small class="x-small">Invoice No</small>:</span>
                            <span class="fw-bold text-primary ms-2 fs-5" style="letter-spacing: 1px;">{{ $settings['invoice_prefix'] ?? '#INV-' }}{{ date('ymd') }}01</span>
                        </div>
                    </div>
                    
                    <!-- Collapsible Customer Info -->
                    <div class="col-12 mt-2">
                        <div id="customerInfoCard" class="p-2 px-3 bg-light rounded-3 d-none border-start border-primary border-4 shadow-sm animate__animated animate__fadeIn">
                            <div class="d-flex gap-5">
                                <div><span class="text-muted small text-uppercase fw-bold me-2">முகவரி (Address):</span> <span id="dispAddr" class="small fw-bold text-dark"></span></div>
                                <div><span class="text-muted small text-uppercase fw-bold me-2">KYC விபரம் (KYC):</span> <span id="dispKYC" class="small fw-bold text-dark"></span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Billing Table -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="billingTable">
                        <thead class="bg-light">
                            <tr class="text-uppercase x-small fw-bold text-muted">
                                <th class="ps-4 py-3" width="60">S.No</th>
                                <th class="py-3">தயாரிப்பு பெயர் <br><small>Product Name</small></th>
                                <th class="py-3 text-center" width="120">எண்ணிக்கை <br><small>Qty (pcs)</small></th>
                                <th class="py-3 text-center" width="160">எடை <br><small>Weight (g)</small></th>
                                <th class="py-3 text-center" width="160">விலை <br><small>Rate (₹/g)</small></th>
                                <th class="py-3 text-center" width="130">வரி <br><small>GST (%)</small></th>
                                <th class="py-3 text-center" width="160">மொத்தம் <br><small>Total (₹)</small></th>
                                <th class="pe-4 py-3 text-end" width="80">செயல் <br><small>Action</small></th>
                            </tr>
                        </thead>
                        <tbody id="billingTableBody">
                            <!-- Rows will be added here -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 p-4">
                <div class="row g-3 justify-content-between">
                    <div class="col-auto">
                        <button type="button" class="btn btn-outline-primary border-0 fw-bold rounded-pill px-4" id="addBillRow">
                            <i class="fa-solid fa-plus-circle me-2"></i> பொருள் சேர்க்க (Add Item)
                        </button>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted fw-bold small">உப மொத்தம் (Sub Total):</span>
                            <span class="fw-bold" id="subTotal">₹0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted fw-bold small">மொத்த வரி (Total GST):</span>
                            <span class="fw-bold text-muted" id="gstAmount">₹0.00</span>
                        </div>
                        <hr class="opacity-10">
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="fw-bold mb-0 text-dark">மொத்த தொகை (Grand Total):</h5>
                            <h5 class="fw-bold text-primary mb-0 fs-4" id="netTotal">₹0.00</h5>
                        </div>
                        
                        <div class="row g-2 mb-3 bg-light p-3 rounded-4">
                            <div class="col-6">
                                <label class="small fw-bold text-muted text-uppercase mb-1" style="font-size: 10px;">செலுத்திய தொகை (Paid)</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-0 fw-bold">₹</span>
                                    <input type="number" id="paidAmountInput" class="form-control border-0 bg-white fw-bold shadow-xs" value="0">
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-muted text-uppercase mb-1" style="font-size: 10px;">மீதி தொகை (Balance)</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-0 text-danger fw-bold">₹</span>
                                    <input type="number" id="dueAmountInput" class="form-control border-0 bg-white fw-bold text-danger shadow-xs" value="0" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid mt-2">
                            <button type="button" class="btn btn-primary py-3 fw-bold rounded-pill shadow-lg border-0" id="finalSaveSale" style="background: linear-gradient(45deg, #0d6efd, #0043a8);">
                                <i class="fa-solid fa-cloud-arrow-up me-2"></i> பில் உருவாக்கு (Generate Bill)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .billing-input {
        border: none;
        background: transparent;
        font-weight: 600;
        padding: 5px;
        width: 100%;
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
    }
    .billing-input:focus {
        outline: none;
        border-bottom-color: #0d6efd;
        background: rgba(13, 110, 253, 0.02);
    }
    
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
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.getElementById('billingTableBody');
    const addRowBtn = document.getElementById('addBillRow');
    const subTotalDisplay = document.getElementById('subTotal');
    const netTotalDisplay = document.getElementById('netTotal');
    const discountInput = document.getElementById('discountInput');

    const customerSelect = document.getElementById('customerSelect');
    const customerInfoCard = document.getElementById('customerInfoCard');
    const dispAddr = document.getElementById('dispAddr');
    const dispKYC = document.getElementById('dispKYC');

    customerSelect.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        if (this.value) {
            dispAddr.textContent = opt.dataset.address || 'N/A';
            dispKYC.textContent = opt.dataset.kyc || 'N/A';
            customerInfoCard.classList.remove('d-none');
        } else {
            customerInfoCard.classList.add('d-none');
        }
    });

    let rowCount = 0;

    function createRow() {
        rowCount++;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="ps-4 text-muted small fw-medium">${rowCount}</td>
            <td>
                <input type="text" class="billing-input" placeholder="Product Name..." required>
            </td>
            <td>
                <input type="number" class="form-control form-control-sm border-0 bg-light pcs-input text-center" value="1">
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <input type="number" class="form-control border-0 bg-light qty-input" value="0" step="0.001">
                    <span class="input-group-text bg-white border-0">g</span>
                </div>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-0">$</span>
                    <input type="number" class="form-control border-0 bg-light rate-input" value="0">
                </div>
            </td>
            <td>
                <select class="form-select form-select-sm border-0 bg-light gst-row-select">
                    <option value="0">0%</option>
                    <option value="3" selected>3%</option>
                    <option value="5">5%</option>
                    <option value="12">12%</option>
                </select>
            </td>
            <td>
                <div class="fw-bold text-dark total-display" data-sub="0" data-tax="0">₹0.00</div>
            </td>
            <td class="pe-4 text-end">
                <button type="button" class="btn btn-sm btn-icon hover-danger remove-row"><i class="fa-solid fa-trash-can"></i></button>
            </td>
        `;
        tableBody.appendChild(row);
        
        const pcsInp = row.querySelector('.pcs-input');
        const qtyInp = row.querySelector('.qty-input');
        const rateInp = row.querySelector('.rate-input');
        const gstInp = row.querySelector('.gst-row-select');
        const totalDisp = row.querySelector('.total-display');
        const removeBtn = row.querySelector('.remove-row');

        const calculateRow = () => {
            const qty = parseFloat(qtyInp.value) || 0;
            const rate = parseFloat(rateInp.value) || 0;
            const sub = qty * rate;
            
            const gstPct = parseFloat(gstInp.value) || 0;
            const tax = sub * (gstPct / 100);
            const total = sub + tax;
            
            totalDisp.setAttribute('data-sub', sub);
            totalDisp.setAttribute('data-tax', tax);
            totalDisp.textContent = '₹' + total.toLocaleString(undefined, {minimumFractionDigits: 2});
            
            calculateGrandTotal();
        };

        qtyInp.addEventListener('input', calculateRow);
        rateInp.addEventListener('input', calculateRow);
        pcsInp.addEventListener('input', calculateRow); 
        gstInp.addEventListener('change', calculateRow);
        removeBtn.addEventListener('click', () => {
            row.remove();
            calculateGrandTotal();
        });
        
        row.querySelector('.billing-input').focus();
    }

    let globalNetTotal = 0;

    function calculateGrandTotal() {
        let subTotal = 0;
        let taxTotal = 0;
        
        document.querySelectorAll('.total-display').forEach(td => {
            subTotal += parseFloat(td.getAttribute('data-sub')) || 0;
            taxTotal += parseFloat(td.getAttribute('data-tax')) || 0;
        });
        
        globalNetTotal = subTotal + taxTotal;

        subTotalDisplay.textContent = '₹' + subTotal.toLocaleString(undefined, {minimumFractionDigits: 2});
        document.getElementById('gstAmount').textContent = '₹' + taxTotal.toLocaleString(undefined, {minimumFractionDigits: 2});
        netTotalDisplay.textContent = '₹' + globalNetTotal.toLocaleString(undefined, {minimumFractionDigits: 2});
        
        updateDueBalance();
    }

    const paidAmountInput = document.getElementById('paidAmountInput');
    const dueAmountInput = document.getElementById('dueAmountInput');

    function updateDueBalance() {
        const paid = parseFloat(paidAmountInput.value) || 0;
        const due = Math.max(0, globalNetTotal - paid);
        dueAmountInput.value = due.toFixed(2);
    }

    paidAmountInput.addEventListener('input', updateDueBalance);

    addRowBtn.addEventListener('click', createRow);

    createRow();

    // Final Save Real Logic
    document.getElementById('finalSaveSale').addEventListener('click', function() {
        const customerId = customerSelect.value;
        const items = [];
        
        document.querySelectorAll('#billingTableBody tr').forEach(row => {
            const name = row.querySelector('.billing-input').value;
            if (name) {
                items.push({
                    product_name: name,
                    quantity: row.querySelector('.qty-input').value,
                    rate: row.querySelector('.rate-input').value,
                    pcs: row.querySelector('.pcs-input').value,
                    gst: row.querySelector('.gst-row-select').value,
                    total: row.querySelector('.total-display').getAttribute('data-sub') // using subtotal before tax for item rate
                });
            }
        });

        if (items.length === 0) {
            alert('Please add at least one product.');
            return;
        }

        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving to Registry...';
        
        fetch("{{ route('admin.sales.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                customer_id: customerId,
                items: items,
                paid_amount: paidAmountInput.value,
                due_amount: dueAmountInput.value,
                sale_date: document.querySelector('input[type="date"]').value
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                let showUrl = "{{ route('admin.sales.show', ['id' => ':id', 'type' => 'Sale', 'print' => 1]) }}";
                window.location.href = showUrl.replace(':id', data.id);
            } else {
                alert('Error: ' + data.message);
                this.disabled = false;
                this.innerHTML = '<i class="fa-solid fa-cloud-arrow-up me-2"></i> பில் உருவாக்கு (Generate Bill)';
            }
        });
    });
});
</script>
@endsection
