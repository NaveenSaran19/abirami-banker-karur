@extends('layouts.admin')

@section('title', 'Security Settings')
@section('page_title', 'கணினி பாதுகாப்பு முனையம் (System Security Terminal)')

@section('content')
<div class="row g-4">
    <div class="col-12 col-xl-8">
        <!-- Status Alert -->
        <div id="securityAlert" class="alert alert-success d-none border-0 shadow-lg rounded-4 p-4 mb-4" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white;">
            <div class="d-flex align-items-center">
                <div class="bg-white bg-opacity-20 rounded-circle p-2 me-3">
                    <i class="fa-solid fa-check-double fs-4"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">அங்கீகார பெட்டகம் புதுப்பிக்கப்பட்டது (Vault Updated)</h6>
                    <div class="small opacity-90">உங்கள் முதன்மை நற்சான்றிதழ்கள் பாதுகாப்பாக மாற்றியமைக்கப்பட்டுள்ளன.</div>
                </div>
                <button type="button" class="btn-close btn-close-white ms-auto" onclick="this.parentElement.parentElement.classList.add('d-none')"></button>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-header bg-white border-0 py-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary p-3 rounded-4 me-3 shadow-sm">
                        <i class="fa-solid fa-user-shield fs-4"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">நிறுவன அணுகல் கட்டுப்பாடு <small class="text-muted opacity-50 ms-2">Enterprise Access Control</small></h5>
                        <p class="text-muted small mb-0">உங்கள் நிர்வாக அடையாளம் மற்றும் பாதுகாப்பு விசைகளை நிர்வகிக்கவும் <br> <small>(Manage your administrative identity and security keys)</small></p>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-4 pt-2">
                <form id="securityForm" action="{{ route('admin.security.update') }}" method="POST">
                    @csrf
                    
                    <div class="p-4 rounded-4 border border-light-subtle bg-light bg-opacity-25 mb-4">
                        <h6 class="text-uppercase text-primary fw-bold x-small mb-4 d-flex align-items-center">
                            <i class="fa-solid fa-fingerprint me-2"></i> அடையாள கட்டமைப்பு <small class="ms-2 opacity-50">Identity Configuration</small>
                        </h6>
                        
                        <div class="mb-0">
                            <label class="form-label small fw-bold text-dark mb-1">நிர்வாக அடையாளங்காட்டி (மின்னஞ்சல் / பயனர் பெயர்) <small class="text-muted ms-1">Administrative Identifier (Email / Username)</small></label>
                            <div class="input-group input-group-lg border-0 shadow-sm rounded-3 overflow-hidden">
                                <span class="input-group-text bg-white border-0"><i class="fa-solid fa-envelope-shield text-primary opacity-50"></i></span>
                                <input type="email" name="email" class="form-control border-0 bg-white" value="{{ Auth::user()->email }}" placeholder="admin@enterprise.com" required>
                            </div>
                            <div class="form-text x-small text-muted mt-2">
                                <i class="fa-solid fa-info-circle me-1 opacity-50"></i> இந்த மின்னஞ்சல் GoldPro ERP முனையத்திற்கான உங்கள் முதன்மை உள்நுழைவு அடையாளங்காட்டியாக செயல்படுகிறது. <br>
                                <small>(This email serves as your primary login identifier for the GoldPro ERP terminal.)</small>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-4 border border-light-subtle bg-white shadow-xs">
                        <h6 class="text-uppercase text-primary fw-bold x-small mb-4 d-flex align-items-center">
                            <i class="fa-solid fa-key me-2"></i> பாதுகாப்பு விசை மாற்றம் <small class="ms-2 opacity-50">Security Key Rotation</small>
                        </h6>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-dark mb-1">தற்போதைய பாதுகாப்பு விசை <small class="text-muted ms-1">Current Security Key</small></label>
                            <div class="input-group border-0 shadow-sm rounded-3 overflow-hidden position-relative">
                                <span class="input-group-text bg-light border-0"><i class="fa-solid fa-lock text-muted"></i></span>
                                <input type="password" name="current_password" id="currentPassword" class="form-control border-0 bg-light pe-5" placeholder="சரிபார்ப்பு தேவை (Verification required)" required>
                                <i class="fa-solid fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted z-3 toggle-password" data-target="currentPassword" style="cursor: pointer;"></i>
                            </div>
                        </div>

                        <div class="row g-4 mb-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark mb-1">புதிய பாதுகாப்பு விசை <small class="text-muted ms-1">New Security Key</small></label>
                                <div class="input-group border-0 shadow-sm rounded-3 overflow-hidden position-relative">
                                    <span class="input-group-text bg-light border-0"><i class="fa-solid fa-shield-plus text-primary"></i></span>
                                    <input type="password" name="new_password" id="newPassword" class="form-control border-0 bg-light pe-5" placeholder="8+ எழுத்துக்கள் (8+ characters)">
                                    <i class="fa-solid fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted z-3 toggle-password" data-target="newPassword" style="cursor: pointer;"></i>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark mb-1">கட்டமைப்பை உறுதிப்படுத்தவும் <small class="text-muted ms-1">Confirm Configuration</small></label>
                                <div class="input-group border-0 shadow-sm rounded-3 overflow-hidden position-relative">
                                    <span class="input-group-text bg-light border-0"><i class="fa-solid fa-check-double text-success"></i></span>
                                    <input type="password" name="new_password_confirmation" id="confirmPassword" class="form-control border-0 bg-light pe-5" placeholder="புதிய விசையை மீண்டும் உள்ளிடவும் (Repeat new key)">
                                    <i class="fa-solid fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted z-3 toggle-password" data-target="confirmPassword" style="cursor: pointer;"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-2 d-flex align-items-center justify-content-between">
                        <div class="small text-muted d-none d-md-flex align-items-center">
                            <div class="bg-warning-subtle rounded-circle p-1 me-2">
                                <i class="fa-solid fa-clock-rotate-left text-warning"></i>
                            </div>
                            @if(Auth::user()->password_changed_at)
                                கடைசியாக மாற்றப்பட்டது: {{ Auth::user()->password_changed_at->diffForHumans() }} <br>
                                <small class="ms-1">(Last changed: {{ Auth::user()->password_changed_at->diffForHumans() }})</small>
                            @else
                                கடைசியாக மாற்றப்பட்டது: அறியப்படவில்லை <br>
                                <small class="ms-1">(Last changed: Unknown)</small>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary px-5 py-3 fw-bold shadow rounded-pill d-flex align-items-center" id="updateBtn">
                            <i class="fa-solid fa-lock-open me-2 fs-5"></i> மாற்றங்களைச் சமர்ப்பிக்கவும் <small class="ms-1 opacity-50">(Commit Changes)</small>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Security Insights Sidebar -->
    <div class="col-12 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-shield-virus me-2 text-primary"></i> பாதுகாப்பு நெறிமுறை <small class="text-muted opacity-50 ms-2">Security Protocol</small></h6>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex mb-3">
                        <div class="me-3 text-primary"><i class="fa-solid fa-circle-check"></i></div>
                        <div class="small text-muted">
                            கடவுச்சொற்கள் குறைந்தபட்சம் 8 எழுத்துக்கள் மற்றும் குறியீடுகளின் கலவையைக் கொண்டிருக்க வேண்டும். <br>
                            <small>(Passwords must contain at least 8 characters with a mix of symbols.)</small>
                        </div>
                    </li>
                    <li class="d-flex mb-3">
                        <div class="me-3 text-primary"><i class="fa-solid fa-circle-check"></i></div>
                        <div class="small text-muted">
                            அனைத்து சூப்பர் அட்மின் கணக்குகளுக்கும் இரு-காரணி அங்கீகாரம் (2FA) பரிந்துரைக்கப்படுகிறது. <br>
                            <small>(Two-factor authentication (2FA) is recommended for all superadmin accounts.)</small>
                        </div>
                    </li>
                    <li class="d-flex mb-0">
                        <div class="me-3 text-primary"><i class="fa-solid fa-circle-check"></i></div>
                        <div class="small text-muted">
                            விசை மாற்றத்திற்குப் பிறகு அனைத்து சாதனங்களிலும் அமர்வுகள் தானாகவே நிறுத்தப்படும். <br>
                            <small>(Sessions will be terminated automatically across all devices after key rotation.)</small>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white overflow-hidden position-relative">
            <div class="card-body p-4 z-2 position-relative">
                <h5 class="fw-bold mb-2">உதவி தேவையா? (Need Assistance?)</h5>
                <p class="small opacity-75 mb-3">உங்கள் முதன்மை மீட்பு சேனலுக்கான அணுகலை இழந்திருந்தால், உடனடியாக கணினி ஆதரவைத் தொடர்பு கொள்ளவும். <br>
                <small>(If you've lost access to your primary recovery channel, contact system support immediately.)</small></p>
                <a href="mailto:{{ $settings['support_email'] ?? 'support@goldpro.erp' }}" class="btn btn-white btn-sm px-4 fw-bold rounded-pill text-primary">ஆதரவைத் தொடர்பு கொள்ளவும் (Contact Support)</a>
            </div>
            <!-- Decorative Icon -->
            <i class="fa-solid fa-headset position-absolute bottom-0 end-0 me-n3 mb-n3 opacity-10" style="font-size: 5rem !important; transform: rotate(-15deg);"></i>
        </div>
    </div>
</div>

<script>
    document.getElementById('securityForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        const btn = document.getElementById('updateBtn');
        const alert = document.getElementById('securityAlert');
        const formData = new FormData(form);
        
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Syncing Vault...';
        btn.disabled = true;
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert.classList.remove('d-none');
                alert.querySelector('h6').innerText = 'அங்கீகார பெட்டகம் புதுப்பிக்கப்பட்டது (Vault Updated)';
                alert.querySelector('.small').innerText = data.message;
                alert.className = 'alert alert-success border-0 shadow-lg rounded-4 p-4 mb-4';
                
                btn.innerHTML = '<i class="fa-solid fa-lock-open me-2 fs-5"></i> Commit Changes';
                btn.disabled = false;
                form.reset();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                throw new Error(data.message || 'Validation failed');
            }
        })
        .catch(error => {
            alert.classList.remove('d-none');
            alert.className = 'alert alert-danger border-0 shadow-lg rounded-4 p-4 mb-4';
            alert.querySelector('h6').innerText = 'பிழை (Error)';
            alert.querySelector('.small').innerText = error.message;
            
            btn.innerHTML = '<i class="fa-solid fa-lock-open me-2 fs-5"></i> Commit Changes';
            btn.disabled = false;
        });
    });

    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            
            if (input.type === 'password') {
                input.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    });
</script>

<style>
    .shadow-xs { box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .btn-white { background-color: white; color: var(--bs-primary); border: none; }
    .btn-white:hover { background-color: #f8f9fa; color: var(--bs-primary); }
    .input-group-text { border-right: none !important; }
    .form-control:focus { box-shadow: none; border-color: var(--bs-primary); }
    .bg-primary-subtle { background-color: rgba(13, 110, 253, 0.1) !important; }
</style>
@endsection
