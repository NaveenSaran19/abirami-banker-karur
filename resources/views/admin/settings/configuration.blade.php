@extends('layouts.admin')

@section('title', 'Configuration Panel (அமைப்புகள்)')
@section('page_title', 'System Configuration (அமைப்புகள்)')

@section('content')
<div class="row g-4">
    <!-- 1. Business Profile Settings -->
    <div class="col-12 col-xl-6" id="business-profile">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3">
                        <i class="fa-solid fa-store fs-5"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">வணிக விவரம் <small class="opacity-50">Business Profile</small></h5>
                        <p class="text-muted small mb-0">உங்கள் வணிக அடையாளத்தை உள்ளமைக்கவும் (Configure your identity)</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 pt-0">
                <form id="businessSettingsForm" enctype="multipart/form-data">
                    <div class="mb-4 text-center">
                        <div class="position-relative d-inline-block">
                            <div class="avatar-xl bg-light rounded-circle shadow-sm border border-2 border-white d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; overflow: hidden;" id="logoPreviewContainer">
                                @if(isset($settings['business_logo']) && $settings['business_logo'])
                                    <img src="{{ asset('storage/' . $settings['business_logo']) }}" id="logoPreview" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="fa-solid fa-gem text-primary fs-1" id="logoPlaceholderIcon"></i>
                                    <img src="" id="logoPreview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                @endif
                            </div>
                            <input type="file" id="logoUploadInput" name="business_logo" accept="image/png, image/jpeg" class="d-none" onchange="previewLogo(this)">
                            <button type="button" class="btn btn-sm btn-primary rounded-circle position-absolute bottom-0 end-0 shadow" title="Upload Logo" onclick="document.getElementById('logoUploadInput').click()">
                                <i class="fa-solid fa-camera"></i>
                            </button>
                        </div>
                        <div class="x-small text-muted mt-2">Recommended: 400x400px PNG</div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary text-uppercase mb-1">வணிகப் பெயர் <small class="ms-1">Business Name</small></label>
                            <input type="text" name="business_name" class="form-control border-0 bg-light py-2 fw-bold" value="{{ $settings['business_name'] ?? 'Jewelry Pro Enterprise' }}" placeholder="Legal Business Name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary text-uppercase mb-1">அலைபேசி எண் <small class="ms-1">Mobile No</small></label>
                            <input type="tel" name="business_mobile" class="form-control border-0 bg-light py-2 fw-bold" value="{{ $settings['business_mobile'] ?? '' }}" placeholder="Primary Contact">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary text-uppercase mb-1">ஜிஎஸ்டி எண் <small class="ms-1">GST Number</small></label>
                            <input type="text" name="gst_number" class="form-control border-0 bg-light py-2 fw-bold" value="{{ $settings['gst_number'] ?? '' }}" placeholder="GSTIN">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary text-uppercase mb-1">வணிக முகவரி <small class="ms-1">Business Address</small></label>
                            <textarea name="business_address" class="form-control border-0 bg-light fw-bold" rows="2" placeholder="Full Registered Address">{{ $settings['business_address'] ?? '' }}</textarea>
                        </div>
                        <div class="col-12 mt-4 text-end">
                            <button type="button" id="saveProfileBtn" class="btn btn-primary px-4 fw-bold rounded-pill shadow-sm">விவரங்களைச் சேமி (Save Profile)</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 2. Invoice & Print Configuration -->
    <div class="col-12 col-xl-6" id="invoice-config">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 me-3">
                        <i class="fa-solid fa-file-invoice-dollar fs-5"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">இன்வாய்ஸ் அமைப்பு <small class="opacity-50">Invoice Config</small></h5>
                        <p class="text-muted small mb-0">அச்சு மற்றும் பில்லிங் விவரங்களை நிர்வகிக்கவும் (Manage billing)</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 pt-0">
                <!-- Paper Format Selector -->
                <label class="form-label small fw-bold text-secondary text-uppercase mb-2">அச்சு வடிவம் <small class="ms-1">Print Format</small></label>
                <div class="d-flex gap-2 mb-4">
                    <input type="radio" class="btn-check" name="print_format" id="formatA4" autocomplete="off" checked>
                    <label class="btn btn-outline-secondary border-0 bg-light flex-fill py-2 text-dark fw-bold" for="formatA4">
                        <i class="fa-solid fa-file-lines d-block mb-1 fs-5 text-success"></i> A4 Standard
                    </label>

                    <input type="radio" class="btn-check" name="print_format" id="formatA5" autocomplete="off">
                    <label class="btn btn-outline-secondary border-0 bg-light flex-fill py-2 text-dark fw-bold" for="formatA5">
                        <i class="fa-solid fa-file-half-dashed d-block mb-1 fs-5 text-primary"></i> A5 Half
                    </label>

                    <input type="radio" class="btn-check" name="print_format" id="format80mm" autocomplete="off">
                    <label class="btn btn-outline-secondary border-0 bg-light flex-fill py-2 text-dark fw-bold" for="format80mm">
                        <i class="fa-solid fa-receipt d-block mb-1 fs-5 text-warning"></i> 80mm Thermal
                    </label>
                </div>

                <!-- Dynamic Features -->
                <div class="p-3 bg-light rounded-4 mb-4 border border-light-subtle">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="showLogo" checked>
                        <label class="form-check-label fw-medium text-dark" for="showLogo">Display Business Logo on Invoice</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="dynamicDetails" checked>
                        <label class="form-check-label fw-medium text-dark" for="dynamicDetails">Inject Dynamic Business Details</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="autoNumbering" checked>
                        <label class="form-check-label fw-medium text-dark" for="autoNumbering">Enable Auto Invoice Numbering</label>
                    </div>
                </div>

                <!-- Print Actions -->
                <label class="form-label small fw-bold text-secondary text-uppercase mb-2">Test Print Actions</label>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary flex-fill fw-bold shadow-sm"><i class="fa-solid fa-print me-2"></i> Print</button>
                    <button class="btn btn-danger flex-fill fw-bold shadow-sm"><i class="fa-solid fa-file-pdf me-2"></i> PDF</button>
                    <button class="btn btn-info text-white flex-fill fw-bold shadow-sm"><i class="fa-solid fa-eye me-2"></i> Preview</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Rate Settings -->
    <div class="col-12" id="rate-settings">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2 me-3">
                        <i class="fa-solid fa-tags fs-5"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">Rate & Pricing Settings</h5>
                        <p class="text-muted small mb-0">Configure default pricing behavior and gold rates</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 pt-0">
                <div class="row g-4">
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold text-secondary text-uppercase mb-1">Pawn Ticket Prefix</label>
                        <div class="input-group shadow-sm">
                            <input type="text" class="form-control border-0 bg-light py-2" value="{{ $settings['pawn_prefix'] ?? 'PWN-' }}" id="pawnPrefixInput" placeholder="e.g. PWN-">
                            <button class="btn btn-primary fw-bold px-3" id="savePrefixBtn">Save</button>
                        </div>
                        <div class="form-text mt-2"><i class="fa-solid fa-hashtag me-1 opacity-50"></i> Example: {{ $settings['pawn_prefix'] ?? 'PWN-' }}001</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold text-secondary text-uppercase mb-1">Default Rate Type</label>
                        <select class="form-select border-0 bg-light py-2 shadow-sm">
                            <option selected>Per Gram (Default)</option>
                            <option>Per Piece / Fixed</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold text-secondary text-uppercase mb-1">Auto Gold Rate</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text border-0 bg-light text-primary fw-bold">₹</span>
                            <input type="number" id="goldRateInput" class="form-control border-0 bg-light py-2" value="{{ $settings['gold_rate'] ?? '' }}" placeholder="e.g. 7250">
                            <button type="button" id="saveGoldRateBtn" class="btn btn-primary px-3 fw-bold">Set Rate</button>
                        </div>
                        <div class="form-text mt-2"><i class="fa-solid fa-info-circle me-1 opacity-50"></i> Auto-filled in new billing.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. System Backup Settings -->
    <div class="col-12" id="backup-settings">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 me-3">
                        <i class="fa-solid fa-database fs-5"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">System Backup Settings</h5>
                        <p class="text-muted small mb-0">Configure automatic daily database backups</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 pt-0">
                <div class="row g-4 align-items-center">
                    <div class="col-12 col-md-8">
                        <div class="d-flex align-items-center mb-2">
                            <div class="form-check form-switch fs-5 mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="autoBackupSwitch" {{ (isset($settings['auto_backup_enabled']) && $settings['auto_backup_enabled'] == '1') ? 'checked' : '' }}>
                            </div>
                            <label class="form-check-label fw-bold ms-2 text-dark" for="autoBackupSwitch">Enable Auto Database Backup</label>
                            
                            <div class="ms-4 d-flex align-items-center">
                                <label class="small fw-bold text-secondary me-2 mb-0">Frequency:</label>
                                <select id="autoBackupFrequency" class="form-select form-select-sm border-0 bg-light shadow-sm fw-bold" style="width: auto;">
                                    <option value="daily" {{ ($settings['auto_backup_frequency'] ?? 'daily') == 'daily' ? 'selected' : '' }}>Daily (Midnight)</option>
                                    <option value="every_2_hours_8_to_20" {{ ($settings['auto_backup_frequency'] ?? '') == 'every_2_hours_8_to_20' ? 'selected' : '' }}>Every 2 hours (8 AM - 8 PM)</option>
                                    <option value="every_4_hours_8_to_20" {{ ($settings['auto_backup_frequency'] ?? '') == 'every_4_hours_8_to_20' ? 'selected' : '' }}>Every 4 hours (8 AM - 8 PM)</option>
                                    <option value="hourly_8_to_20" {{ ($settings['auto_backup_frequency'] ?? '') == 'hourly_8_to_20' ? 'selected' : '' }}>Hourly (8 AM - 8 PM)</option>
                                </select>
                            </div>
                        </div>
                        <p class="text-muted small mb-0 ms-5">
                            If enabled, the system will automatically create a backup of your database based on the selected frequency. Backups older than 30 days are automatically deleted to save space. <br>
                            <span class="text-info fw-bold"><i class="fa-solid fa-folder-open me-1"></i> Save Location:</span> <code>{{ storage_path('app\backups') }}</code>
                        </p>
                    </div>
                    <div class="col-12 col-md-4 text-md-end">
                        <button type="button" id="saveBackupBtn" class="btn btn-primary px-4 fw-bold shadow-sm">Save Backup Config</button>
                    </div>
                </div>

                <hr class="my-4 border-light-subtle">
                
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-download me-2 text-info"></i> Download Specific Backups</h6>
                <form action="{{ route('admin.settings.backups.download') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">From Date</label>
                            <input type="date" name="from_date" class="form-control border-0 bg-light shadow-sm fw-bold" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">To Date</label>
                            <input type="date" name="to_date" class="form-control border-0 bg-light shadow-sm fw-bold" required>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-info text-white w-100 fw-bold shadow-sm">
                                <i class="fa-solid fa-cloud-arrow-down me-2"></i> Download Backups
                            </button>
                        </div>
                    </div>
                    @if(session('error'))
                        <div class="text-danger small fw-bold mt-2"><i class="fa-solid fa-triangle-exclamation me-1"></i> {{ session('error') }}</div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-check:checked + .btn-outline-primary {
        background-color: #0d6efd;
        color: #fff;
        border-color: #0d6efd;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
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
    .hover-danger:hover { background: #fee2e2; color: #dc2626; }
</style>
@section('scripts')
<script>
document.getElementById('saveProfileBtn').addEventListener('click', function() {
    const btn = this;
    const form = document.getElementById('businessSettingsForm');
    const formData = new FormData(form);

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';

    fetch("{{ route('admin.settings.update') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('Business profile updated successfully! The changes will be visible project-wide.');
            window.location.reload();
        } else {
            alert('Error: ' + data.message);
        }
        btn.disabled = false;
        btn.innerHTML = 'Save Profile';
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Something went wrong!');
        btn.disabled = false;
        btn.innerHTML = 'Save Profile';
    });
});

document.getElementById('savePrefixBtn').addEventListener('click', function() {
    const pwn_prefix = document.getElementById('pawnPrefixInput').value;
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    fetch("{{ route('admin.settings.update') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ 
            pawn_prefix: pwn_prefix
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('Settings saved successfully!');
        }
        btn.disabled = false;
        btn.innerHTML = 'Save Settings';
    })
    .catch(error => {
        console.error('Error:', error);
        btn.disabled = false;
        btn.innerHTML = 'Save Settings';
    });
});

document.getElementById('saveGoldRateBtn').addEventListener('click', function() {
    const gold_rate = document.getElementById('goldRateInput').value;
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    fetch("{{ route('admin.settings.update') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ 
            gold_rate: gold_rate
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('Daily Gold Rate updated successfully!');
        }
        btn.disabled = false;
        btn.innerHTML = 'Set Rate';
    })
    .catch(error => {
        console.error('Error:', error);
        btn.disabled = false;
        btn.innerHTML = 'Set Rate';
    });
});

function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('logoPreview').src = e.target.result;
            document.getElementById('logoPreview').style.display = 'block';
            
            const icon = document.getElementById('logoPlaceholderIcon');
            if(icon) {
                icon.style.display = 'none';
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}

document.getElementById('saveBackupBtn').addEventListener('click', function() {
    const isEnabled = document.getElementById('autoBackupSwitch').checked ? '1' : '0';
    const backupFrequency = document.getElementById('autoBackupFrequency').value;
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    fetch("{{ route('admin.settings.update') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ 
            auto_backup_enabled: isEnabled,
            auto_backup_frequency: backupFrequency
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('Backup configuration saved successfully!');
        }
        btn.disabled = false;
        btn.innerHTML = 'Save Backup Config';
    })
    .catch(error => {
        console.error('Error:', error);
        btn.disabled = false;
        btn.innerHTML = 'Save Backup Config';
    });
});
</script>
@endsection
@endsection
