<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN- ABIRAMI BANKER</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0f172a;
            --secondary: #334155;
            --accent: #0284c7;
            --accent-light: #e0f2fe;
            --bg-color: #f1f5f9;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            background-image: 
                radial-gradient(at 0% 0%, hsla(203, 100%, 85%, 0.5) 0px, transparent 50%),
                radial-gradient(at 100% 100%, hsla(215, 100%, 85%, 0.5) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-wrapper {
            max-width: 1100px;
            width: 100%;
            background: #fff;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
            display: flex;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .login-sidebar {
            flex: 1;
            background: var(--primary);
            padding: 60px 80px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .login-sidebar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(2, 132, 199, 0.1) 0%, rgba(15, 23, 42, 0) 100%);
            z-index: 0;
        }
        .login-form-side {
            flex: 1;
            padding: 80px 60px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .brand-logo {
            width: 50px;
            height: 50px;
            background: var(--accent-light);
            color: var(--accent);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
        }
        h1, h2, h3, h4, h5, .font-heading {
            font-family: 'Outfit', sans-serif;
        }
        .form-control {
            padding: 12px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #fff;
            font-size: 15px;
            transition: all 0.2s;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px var(--accent-light);
            border-color: var(--accent);
            background: #fff;
        }
        .btn-primary {
            background: var(--accent);
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.3px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: #0369a1;
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(2, 132, 199, 0.3);
        }
        @media (max-width: 991px) {
            .login-sidebar { display: none; }
            .login-wrapper { max-width: 450px; }
            .login-form-side { padding: 50px 40px; }
        }
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            z-index: 10;
        }
        .analytics-icon-box {
            width: 44px;
            height: 44px;
            min-width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #fff;
            font-size: 1.15rem;
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <!-- Sidebar Illustration Side -->
        <div class="login-sidebar text-white">
            <div class="position-relative z-1">
                <div class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill mb-4 border border-white border-opacity-10 font-heading small letter-spacing-1">
                    பாதுகாப்பான சேவை <span class="mx-2 opacity-50">|</span> Safe & Secure Service
                </div>
                
                <h1 class="display-6 fw-bold mb-5 font-heading" style="line-height: 1.2;">
                    உங்கள் நகைகள், <br>எங்கள் <span style="color: #38bdf8;">பாதுகாப்பு.</span>
                </h1>

                <!-- Service 1 -->
                <div class="d-flex align-items-start mb-4">
                    <div class="analytics-icon-box me-3">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <div>
                        <div class="fw-bold font-heading small">தங்க அடகு சேவை <span class="opacity-50 ms-1 x-small">| Gold Pawn Service</span></div>
                        <div class="x-small opacity-50 mt-1">உங்கள் தங்க நகைகள் பாதுகாப்பாக வைத்து கடன் வழங்கப்படும்</div>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="d-flex align-items-start mb-4">
                    <div class="analytics-icon-box me-3">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <div class="fw-bold font-heading small">பாதுகாப்பான பதிவு <span class="opacity-50 ms-1 x-small">| Secure Records</span></div>
                        <div class="x-small opacity-50 mt-1">அனைத்து அடகு விவரங்களும் பாதுகாப்பாக சேமிக்கப்படும் (Safe storage)</div>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="d-flex align-items-start mb-4">
                    <div class="analytics-icon-box me-3">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                    <div>
                        <div class="fw-bold font-heading small">எளிய கணக்கு <span class="opacity-50 ms-1 x-small">| Easy Account</span></div>
                        <div class="x-small opacity-50 mt-1">வட்டி, due date, balance அனைத்தும் எளிதாக தெரியும்</div>
                    </div>
                </div>

                <!-- Service 4 -->
                <div class="d-flex align-items-start mb-4">
                    <div class="analytics-icon-box me-3">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <div>
                        <div class="fw-bold font-heading small">நேரடி அப்டேட் <span class="opacity-50 ms-1 x-small">| Live Updates</span></div>
                        <div class="x-small opacity-50 mt-1">உங்கள் அடகு நிலை (status) உடனுக்குடன் தெரியும்</div>
                    </div>
                </div>

                <!-- Service 5 -->
                <div class="d-flex align-items-start mb-4">
                    <div class="analytics-icon-box me-3">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <div>
                        <div class="fw-bold font-heading small">தங்க நகை பாதுகாப்பு <span class="opacity-50 ms-1 x-small">| Gold Safety</span></div>
                        <div class="x-small opacity-50 mt-1">உங்கள் நகைகள் பாதுகாப்பான லாக்கரில் வைக்கப்படும்</div>
                    </div>
                </div>

                <!-- Service 6 -->
                <div class="d-flex align-items-start">
                    <div class="analytics-icon-box me-3">
                        <i class="fa-solid fa-handshake-simple"></i>
                    </div>
                    <div>
                        <div class="fw-bold font-heading small">நம்பிக்கையான சேவை <span class="opacity-50 ms-1 x-small">| Trusted Shop</span></div>
                        <div class="x-small opacity-50 mt-1">நேர்மையான வட்டி மற்றும் நம்பகமான சேவை</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Login Form Side -->
        <div class="login-form-side text-center">
            <div class="d-flex flex-column align-items-center mb-5">
                <div class="brand-logo shadow-lg overflow-hidden d-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px; border-radius: 30px; border: 4px solid #f8fafc;">
                    @if(isset($settings['business_logo']) && $settings['business_logo'])
                        <img src="{{ asset('storage/' . $settings['business_logo']) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <i class="fa-solid fa-building-columns fs-1 text-primary"></i>
                    @endif
                </div>
                <h2 class="fw-bold text-dark mb-1 font-heading text-uppercase letter-spacing-1">{{ $settings['business_name'] ?? 'Adaku Shop' }}</h2>
                <div class="badge bg-primary bg-opacity-10 text-primary px-3 rounded-pill x-small fw-bold">ADMINISTRATION PORTAL</div>
            </div>

            <form action="{{ route('login.post') }}" method="POST" autocomplete="off" class="text-start mx-auto" style="max-width: 400px;">
                @csrf
                <div class="mb-4">
                    <label class="form-label small fw-bold text-slate-700">அதிகாரப்பூர்வ மின்னஞ்சல் <span class="opacity-50 ms-1 x-small">Official Email</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="admin@shop.com" autocomplete="new-email" required>
                </div>
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label small fw-bold text-slate-700 mb-0">பாதுகாப்பு சாவி <span class="opacity-50 ms-1 x-small">Security Key</span></label>
                        <a href="#" class="small text-decoration-none text-accent fw-medium">மீட்டெடுப்பு (Recovery)</a>
                    </div>
                    <div class="position-relative">
                        <input type="password" name="password" id="passwordInput" class="form-control @error('email') is-invalid @enderror" placeholder="••••••••" autocomplete="new-password" required>
                        <i class="fa-solid fa-eye password-toggle" id="togglePassword"></i>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-2">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> 
                            வழங்கப்பட்ட விவரங்கள் பொருந்தவில்லை <span class="opacity-50 ms-1 x-small">(Credentials do not match)</span>
                        </div>
                    @enderror
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label small text-muted mt-1" for="remember">பாதுகாப்பான அமர்வைப் பராமரிக்கவும் (Maintain secure session)</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-4 py-3 font-heading text-uppercase">அணுகலை அங்கீகரிக்கவும் <span class="ms-2 opacity-50 x-small">Authorize Access</span></button>

                <div class="text-center mt-5">
                    <p class="small text-muted mb-0">கணினி ஒருமைப்பாடு சரிபார்க்கப்பட்டது <span class="opacity-50 ms-1 x-small">| System Integrity Verified</span> <i class="fa-solid fa-circle-check text-success ms-1"></i></p>
                </div>
            </form>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#passwordInput');
        const emailInput = document.querySelector('input[name="email"]');

        togglePassword.addEventListener('click', function (e) {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>
