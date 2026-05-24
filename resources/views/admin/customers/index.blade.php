@extends('layouts.admin')

@section('title', 'Customer Management (வாடிக்கையாளர் விபரம்)')
@section('page_title', 'Customer Management (வாடிக்கையாளர் விபரம்)')

@section('content')
<div class="container-fluid px-0">
    <!-- Analytical Metric Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-primary border-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 me-3">
                        <i class="fa-solid fa-users fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">மொத்த வாடிக்கையாளர்கள் <br><small class="opacity-75">Total Customers</small></h6>
                        <h4 class="fw-bold text-dark mb-0">{{ number_format($stats['total']) }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-success border-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 me-3">
                        <i class="fa-solid fa-user-plus fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">இந்த மாத புதிய பதிவுகள் <br><small class="opacity-75">New This Month</small></h6>
                        <h4 class="fw-bold text-dark mb-0">{{ number_format($stats['new_month']) }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-warning border-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 me-3">
                        <i class="fa-solid fa-id-card-clip fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">KYC நிறைவு நிலை <br><small class="opacity-75">KYC Compliance</small></h6>
                        <h4 class="fw-bold text-dark mb-0">{{ $stats['total'] > 0 ? round(($stats['kyc_verified'] / $stats['total']) * 100) : 0 }}%</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-info border-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-3 me-3">
                        <i class="fa-solid fa-vault fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">மொத்த கடன் மதிப்பு <br><small class="opacity-75">Active Portfolio</small></h6>
                        <h4 class="fw-bold text-dark mb-0"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>{{ number_format($stats['total_portfolio'], 0) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Registry Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-0 py-3 px-4">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">வாடிக்கையாளர் பதிவேடு <small class="opacity-50 ms-2">Customer Registry</small></h5>
                </div>
                
                <div class="ms-md-auto d-flex flex-wrap align-items-center gap-2">
                    <!-- Registry Search -->
                    <form action="{{ route('admin.customers.index') }}" method="GET" class="d-flex align-items-center mb-0">
                        <div class="input-group input-group-sm rounded-pill overflow-hidden border border-light shadow-sm" style="width: 280px;">
                            <span class="input-group-text bg-light border-0 ps-3"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="text" name="search" class="form-control bg-light border-0 py-2 x-small" placeholder="தேடுக (Search registry...)" value="{{ $search ?? '' }}">
                            @if(!empty($search))
                                <a href="{{ route('admin.customers.index') }}" class="input-group-text bg-light border-0 pe-3 text-muted" title="Clear Search">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            @endif
                        </div>
                    </form>

                    <!-- Export Utility -->
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-pill fw-bold dropdown-toggle" style="height: 38px;" type="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-file-export me-2"></i> ஏற்றுமதி (Export)
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2">
                            <li><a class="dropdown-item py-2 x-small fw-bold" href="#"><i class="fa-solid fa-file-excel me-2 text-success"></i> Excel Ledger</a></li>
                            <li><a class="dropdown-item py-2 x-small fw-bold" href="#"><i class="fa-solid fa-file-csv me-2 text-info"></i> CSV Data</a></li>
                        </ul>
                    </div>

                    <button type="button" class="btn btn-primary btn-sm px-4 py-2 rounded-pill fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#newCustomerModal" style="height: 38px;">
                        <i class="fa-solid fa-plus me-2"></i> வாடிக்கையாளர் பதிவு (Register Client)
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 custom-table">
                    <thead class="bg-light text-muted x-small text-uppercase fw-bold">
                        <tr>
                            <th class="ps-4 py-3">ID</th>
                            <th class="py-3">அடையாளம் & தொடர்பு <br><small>Identity & Contact</small></th>
                            <th class="py-3">KYC நிலை <br><small>KYC Status</small></th>
                            <th class="py-3">மொத்த மதிப்பு <br><small>Lifetime Portfolio</small></th>
                            <th class="py-3">சரக்கு <br><small>Active Pawn</small></th>
                            <th class="py-3">முகவரி <br><small>Residence</small></th>
                            <th class="pe-4 py-3 text-end">நிர்வகி <br><small>Manage</small></th>
                        </tr>
                    </thead>
                    <tbody id="customerTableBody">
                        @forelse($customers ?? [] as $customer)
                        <tr>
                            <td class="ps-4 fw-bold text-dark x-small">#{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary-subtle text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                        {{ substr($customer->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark small">{{ $customer->name }}</div>
                                        <div class="x-small text-muted"><i class="fa-solid fa-phone me-1"></i> {{ $customer->phone }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($customer->kyc_no)
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 fw-bold edit-customer cursor-pointer" 
                                        style="font-size: 10px; cursor: pointer;"
                                        data-id="{{ $customer->id }}" 
                                        data-name="{{ $customer->name }}" 
                                        data-mobile="{{ $customer->phone }}" 
                                        data-kyc-type="{{ $customer->kyc_type }}" 
                                        data-kyc-no="{{ $customer->kyc_no }}" 
                                        data-address="{{ $customer->address }}"
                                        title="Edit KYC Profile">
                                        {{ $customer->kyc_type }} Verified
                                    </span>
                                    <div class="x-small text-muted mt-1 font-monospace" style="font-size: 9px;">{{ $customer->kyc_no }}</div>
                                @else
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3 fw-bold edit-customer cursor-pointer" 
                                        style="font-size: 10px; cursor: pointer;"
                                        data-id="{{ $customer->id }}" 
                                        data-name="{{ $customer->name }}" 
                                        data-mobile="{{ $customer->phone }}" 
                                        data-kyc-type="{{ $customer->kyc_type }}" 
                                        data-kyc-no="{{ $customer->kyc_no }}" 
                                        data-address="{{ $customer->address }}"
                                        title="Add KYC Profile">
                                        Pending KYC
                                    </span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $lifetimeValue = ($customer->sales_sum_net_amount ?? 0) + ($customer->pawns_sum_total_amount ?? 0);
                                @endphp
                                <div class="fw-bold text-dark small"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>{{ number_format($lifetimeValue, 0) }}</div>
                                <div class="x-small text-muted" style="font-size: 9px;">
                                    <span class="text-primary" title="Total Sales">{{ number_format($customer->sales_sum_net_amount ?? 0, 0) }} (S)</span> / 
                                    <span class="text-warning" title="Total Pawns">{{ number_format($customer->pawns_sum_total_amount ?? 0, 0) }} (P)</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $customer->pawns_count > 0 ? 'bg-warning-subtle text-warning' : 'bg-light text-muted' }} rounded-pill px-3 fw-bold" style="font-size: 10px;">
                                    {{ $customer->pawns_count }} Active Pawn
                                </span>
                            </td>
                            <td>
                                <div class="text-muted x-small" title="{{ $customer->address }}">{{ Str::limit($customer->address, 30) }}</div>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.customers.interest_analysis', ['id' => $customer->id]) }}" class="btn btn-sm btn-icon hover-success shadow-sm" title="Quick Settlement">
                                        <i class="fa-solid fa-indian-rupee-sign"></i>
                                    </a>
                                    <a href="{{ route('admin.customers.audit', $customer->id) }}" class="btn btn-sm btn-icon hover-primary shadow-sm" title="Financial Audit">
                                        <i class="fa-solid fa-receipt"></i>
                                    </a>
                                    <button class="btn btn-sm btn-icon hover-info edit-customer shadow-sm" 
                                        data-id="{{ $customer->id }}" 
                                        data-name="{{ $customer->name }}" 
                                        data-mobile="{{ $customer->phone }}" 
                                        data-kyc-type="{{ $customer->kyc_type }}" 
                                        data-kyc-no="{{ $customer->kyc_no }}" 
                                        data-address="{{ $customer->address }}"
                                        title="Edit Profile">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button class="btn btn-sm btn-icon hover-danger delete-customer shadow-sm" data-id="{{ $customer->id }}" title="Delete Registry">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="py-4 text-center">
                                    <i class="fa-solid fa-users-slash fs-1 d-block mb-3 opacity-25"></i>
                                    <div class="fw-bold">No customers found in registry</div>
                                    <div class="small">Register a new client to begin management.</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
        </div>
        <div class="card-footer bg-white border-0 py-4 px-4 border-top">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">Showing <span class="fw-bold">{{ $customers->firstItem() ?? 0 }}</span> to <span class="fw-bold">{{ $customers->lastItem() ?? 0 }}</span> of <span class="fw-bold">{{ $customers->total() }}</span> Customers</div>
                <div>
                    {{ $customers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .search-group .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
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
    .hover-info:hover { background: #e1f5fe; color: #0288d1; transform: translateY(-2px); }
    .hover-danger:hover { background: #fee2e2; color: #dc2626; transform: translateY(-2px); }
    .customer-row:hover { background-color: rgba(2, 132, 199, 0.02); }
</style>
@endsection

@section('modals')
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
                <form id="newCustomerForm">
                    <input type="hidden" id="modal_id" name="id">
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

<!-- Success Toast -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="successToast" class="toast border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex bg-success text-white rounded-3">
            <div class="toast-body p-3">
                <i class="fa-solid fa-circle-check me-2"></i> <span id="toastMessage">Done successfully!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Customer Modal Logic ---
    const customerTableBody = document.getElementById('customerTableBody');
    const customerForm = document.getElementById('newCustomerForm');
    const modalEl = document.getElementById('newCustomerModal');
    const saveBtn = document.getElementById('saveModalCustomer');

    saveBtn.addEventListener('click', function(e) {
        customerForm.classList.add('was-validated');
        if (!customerForm.checkValidity()) {
            customerForm.reportValidity();
            return;
        }

        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';

        const formData = new FormData(customerForm);
        const data = {};
        formData.forEach((value, key) => data[key] = value);
        if (!data.id) data.id = null;

        fetch("{{ route('admin.customers.store') }}", {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(async response => {
            const result = await response.json();
            if (response.ok && result.success) {
                window.location.reload();
            } else {
                let errorMsg = result.message || 'Error saving customer';
                if (result.errors) {
                    errorMsg = Object.values(result.errors).flat().join('\n');
                }
                alert(errorMsg);
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="fa-solid fa-save me-2"></i> Save to Registry';
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="fa-solid fa-save me-2"></i> Save to Registry';
        });
    });

    // Reset form when modal opens for new customer
    modalEl.addEventListener('show.bs.modal', function(event) {
        customerForm.classList.remove('was-validated');
        const button = event.relatedTarget;
        if (button && button.getAttribute('data-bs-target') === '#newCustomerModal' && !button.classList.contains('edit-customer')) {
            customerForm.reset();
            document.getElementById('modal_id').value = '';
            document.getElementById('newCustomerModalLabel').textContent = 'New Customer Profile';
            updateKycValidation();
        }
    });

    // --- KYC Pattern Logic ---
    const kycTypeSelect = document.getElementById('modal_kyc_type');
    const kycNumberInput = document.getElementById('modal_kyc_no');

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
        const feedback = document.getElementById('kycFeedback');
        if (feedback) feedback.textContent = config.hint;
    }

    kycTypeSelect.addEventListener('change', updateKycValidation);
    updateKycValidation(); // Init

    // --- Table Actions ---
    customerTableBody.addEventListener('click', function(e) {
        const editBtn = e.target.closest('.edit-customer');
        const deleteBtn = e.target.closest('.delete-customer');

        if (editBtn) {
            document.getElementById('newCustomerModalLabel').textContent = 'Edit Profile';
            document.getElementById('modal_id').value = editBtn.dataset.id;
            document.getElementById('modal_name').value = editBtn.dataset.name;
            document.getElementById('modal_phone').value = editBtn.dataset.mobile;
            document.getElementById('modal_kyc_type').value = editBtn.dataset.kycType;
            document.getElementById('modal_kyc_no').value = editBtn.dataset.kycNo;
            document.getElementById('modal_address').value = editBtn.dataset.address;
            new bootstrap.Modal(modalEl).show();
        }

        if (deleteBtn) {
            Swal.fire({
                title: 'Delete this customer?',
                text: "This action cannot be undone. All transaction history for this client will be removed.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Delete Registry',
                cancelButtonText: 'Cancel',
                padding: '2em',
                customClass: {
                    popup: 'rounded-4 border-0 shadow-lg',
                    confirmButton: 'btn btn-danger px-4 py-2 rounded-pill fw-bold',
                    cancelButton: 'btn btn-light px-4 py-2 rounded-pill fw-bold border'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const deleteUrl = "{{ url('admin/customers') }}/" + deleteBtn.dataset.id;
                    
                    const formData = new FormData();
                    formData.append('_method', 'DELETE');
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch(deleteUrl, {
                        method: 'POST',
                        headers: { 
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(async response => {
                        const data = await response.json();
                        if (response.ok && data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Customer has been removed from registry.',
                                showConfirmButton: false,
                                timer: 1500,
                                customClass: { popup: 'rounded-4 border-0' }
                            }).then(() => window.location.reload());
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Access Denied',
                                text: data.message || 'Could not delete customer.',
                                customClass: { popup: 'rounded-4 border-0' }
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Network Error',
                            text: 'Could not connect to server.',
                            customClass: { popup: 'rounded-4 border-0' }
                        });
                    });
                }
            });
        }
    });



    // Auto-open modal if 'open_modal' parameter is present
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('open_modal') === '1') {
        const myModal = new bootstrap.Modal(document.getElementById('customerModal'));
        myModal.show();
    }
});
</script>
@endsection
