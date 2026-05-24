<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ABIRAMI BANKERS</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts - Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @yield('styles')
</head>
<body>

    <div class="wrapper d-flex">
        <!-- Sidebar -->
        <nav id="sidebar" class="d-print-none">
            <div class="sidebar-header d-flex align-items-center">
                <div class="bg-primary rounded-4 p-1 me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; overflow: hidden; min-width: 50px; border: 2px solid rgba(255,255,255,0.1);">
                    @if(isset($settings['business_logo']) && $settings['business_logo'])
                        <img src="{{ asset('storage/' . $settings['business_logo']) }}" style="width: 100%; height: 100%; object-fit: cover;" class="rounded-3">
                    @else
                        <i class="fa-solid fa-gem text-white fs-4"></i>
                    @endif
                </div>
                <div>
                    <h3 class="mb-0 fs-6 fw-bold text-white text-uppercase" style="letter-spacing: 0.5px;">
                        {{ $settings['business_name'] ?? 'ABIRAMI BANKERS' }}
                    </h3>
                    <div class="x-small text-white opacity-50 fw-bold">ADMIN PANEL</div>
                </div>
                <button type="button" class="btn btn-link text-white ms-auto d-xl-none" onclick="toggleSidebar()">
                    <i class="fa-solid fa-xmark fs-4"></i>
                </button>
            </div>

            <ul class="list-unstyled components">
                <li class="sidebar-label">Main Navigation</li>
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fa-solid fa-house-chimney-window text-blue"></i> 
                        <span class="flex-grow-1">முகப்பு <small class="ms-1 opacity-50">Home</small></span>
                    </a>
                </li>
                
                <li class="sidebar-label">Operations</li>
                <li class="{{ request()->routeIs('admin.pawn.create') ? 'active' : '' }}">
                    <a href="{{ route('admin.pawn.create') }}">
                        <i class="fa-solid fa-vault text-amber"></i> 
                        <span class="flex-grow-1">அடகு வரவு <small class="ms-1 opacity-50">Pawn Entry</small></span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.pawn.redemption') ? 'active' : '' }}">
                    <a href="{{ route('admin.pawn.redemption') }}">
                        <i class="fa-solid fa-hand-holding-hand text-emerald"></i> 
                        <span class="flex-grow-1">அடகு மீட்பு <small class="ms-1 opacity-50">Redemption</small></span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.sales.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.sales.index') }}">
                        <i class="fa-solid fa-cart-shopping text-indigo"></i> 
                        <span class="flex-grow-1">விற்பனை <small class="ms-1 opacity-50">Sales</small></span>
                    </a>
                </li>

                <li class="sidebar-label">Analytics & Insights</li>
                <li class="{{ request()->routeIs('admin.reports.due_analysis') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.due_analysis') }}">
                        <i class="fa-solid fa-chart-pie text-violet"></i> 
                        <span class="flex-grow-1">நிலுவை ஆய்வு <small class="ms-1 opacity-50">Due Analysis</small></span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.reports.*') && !request()->routeIs('admin.reports.due_analysis') ? 'active' : '' }}">
                    <a href="#reportSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                        <i class="fa-solid fa-file-invoice-dollar text-pink"></i> 
                        <span class="flex-grow-1">அறிக்கைகள் <small class="ms-1 opacity-50">Reports</small></span>
                    </a>
                    <ul class="collapse list-unstyled {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}" id="reportSubmenu">
                        <li>
                            <a href="{{ route('admin.reports.pawn') }}">
                                <i class="fa-solid fa-circle-dot me-2 opacity-50" style="font-size: 8px;"></i> அடகு அறிக்கை (Pawn Report)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reports.redemption') }}">
                                <i class="fa-solid fa-circle-dot me-2 opacity-50" style="font-size: 8px;"></i> மீட்பு அறிக்கை (Redemption)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reports.sales') }}">
                                <i class="fa-solid fa-circle-dot me-2 opacity-50" style="font-size: 8px;"></i> விற்பனை அறிக்கை (Sales Report)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reports.customers') }}">
                                <i class="fa-solid fa-circle-dot me-2 opacity-50" style="font-size: 8px;"></i> வாடிக்கையாளர்கள் (Customers)
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-label">System</li>
                <li class="{{ request()->routeIs('admin.customers.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.customers.index') }}">
                        <i class="fa-solid fa-id-card-clip text-slate"></i> 
                        <span class="flex-grow-1">வாடிக்கையாளர் <small class="ms-1 opacity-50">Customer Management</small></span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.settings.configuration') }}">
                        <i class="fa-solid fa-gears text-slate"></i> 
                        <span class="flex-grow-1">அமைப்புகள் <small class="ms-1 opacity-50">Settings</small></span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg top-navbar d-print-none">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-icon me-3">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>
                    <div class="d-none d-md-block ms-1">
                        <h4 class="mb-0 fw-bold text-dark" style="letter-spacing: -0.5px;">@yield('page_title', 'Dashboard')</h4>
                    </div>

                    <div class="ms-auto d-flex align-items-center gap-3">
                        <!-- Live Time & Date -->
                        <div class="d-none d-xl-flex align-items-center bg-light rounded-pill px-3 py-2 border shadow-xs me-2">
                            <i class="fa-solid fa-clock text-primary me-2"></i>
                            <span id="liveClock" class="fw-bold text-dark small" style="min-width: 160px;">Loading time...</span>
                        </div>
                        
                        @php
                            // Optimized calculation: Only fetch the counts we need
                            $overdueCount = \App\Models\Pawn::whereIn('status', ['active', 'Active', 'ACTIVE'])
                                ->where('pawn_date', '<=', now()->subMonth())
                                ->count();
                        @endphp
                        <div class="dropdown">
                            <button class="btn btn-icon rounded-circle border shadow-sm position-relative" type="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-bell"></i>
                                @if($overdueCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white" style="font-size: 8px; padding: 4px 6px;">
                                        {{ $overdueCount }}
                                    </span>
                                @endif
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-0 overflow-hidden" style="width: 300px;">
                                <li class="bg-primary text-white p-3">
                                    <h6 class="mb-0 fw-bold"><i class="fa-solid fa-bell me-2"></i>Notifications</h6>
                                </li>
                                @if($overdueCount > 0)
                                    <li class="p-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="avatar-xs bg-danger-subtle text-danger rounded-circle p-2 me-3">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark small">{{ $overdueCount }} Accounts Overdue</div>
                                                <div class="x-small text-muted">Interest collection required</div>
                                            </div>
                                        </div>
                                        <div class="d-grid mt-3">
                                            <a href="{{ route('admin.reports.due_analysis') }}" class="btn btn-sm btn-outline-danger rounded-pill fw-bold">View Overdue Analysis</a>
                                        </div>
                                    </li>
                                @else
                                    <li class="p-4 text-center text-muted small">
                                        <i class="fa-solid fa-check-circle text-success fs-3 d-block mb-2"></i>
                                        All accounts are up to date
                                    </li>
                                @endif
                            </ul>
                        </div>
                        <div class="vr mx-2 text-muted opacity-25"></div>
                        <div class="dropdown">
                            <a class="btn btn-icon rounded-circle border shadow-sm" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user-gear text-primary"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-3 overflow-hidden">
                                <li class="dropdown-header small text-uppercase">Account</li>
                                <li><a class="dropdown-item py-2" href="#"><i class="fa-solid fa-user-circle me-2 opacity-50"></i> Profile</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('admin.security') }}"><i class="fa-solid fa-shield-halved me-2 opacity-50"></i> Security</a></li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}" 
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> Sign Out
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white;">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert" style="background: linear-gradient(135deg, #dc3545 0%, #f44336 100%); color: white;">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
    <!-- Mobile Bottom Navbar -->
    <nav class="mobile-bottom-nav d-xl-none fixed-bottom bg-white border-top shadow-lg pb-safe">
        <div class="d-flex justify-content-around align-items-center py-2">
            <a href="{{ route('admin.dashboard') }}" class="text-center text-decoration-none {{ request()->routeIs('admin.dashboard') ? 'text-primary' : 'text-muted' }}">
                <i class="fa-solid fa-house-chimney-window fs-5 d-block mb-1"></i>
                <span style="font-size: 10px;" class="fw-bold d-block text-uppercase">Home</span>
            </a>
            <a href="{{ route('admin.pawn.create') }}" class="text-center text-decoration-none {{ request()->routeIs('admin.pawn.create') ? 'text-amber' : 'text-muted' }}">
                <i class="fa-solid fa-vault fs-5 d-block mb-1"></i>
                <span style="font-size: 10px;" class="fw-bold d-block text-uppercase">Pawn</span>
            </a>
            <a href="{{ route('admin.pawn.redemption') }}" class="text-center text-decoration-none {{ request()->routeIs('admin.pawn.redemption') ? 'text-emerald' : 'text-muted' }}">
                <i class="fa-solid fa-hand-holding-hand fs-5 d-block mb-1"></i>
                <span style="font-size: 10px;" class="fw-bold d-block text-uppercase">Redeem</span>
            </a>
            <a href="{{ route('admin.sales.index') }}" class="text-center text-decoration-none {{ request()->routeIs('admin.sales.index') ? 'text-indigo' : 'text-muted' }}">
                <i class="fa-solid fa-cart-shopping fs-5 d-block mb-1"></i>
                <span style="font-size: 10px;" class="fw-bold d-block text-uppercase">Sales</span>
            </a>
        </div>
    </nav>
    
    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay d-print-none" id="sidebarOverlay"></div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle & Overlay Logic
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleBtn = document.getElementById('sidebarCollapse');

        function toggleSidebar() {
            const isMobile = window.innerWidth < 1200;
            sidebar.classList.toggle('active');
            
            if (isMobile) {
                if (sidebar.classList.contains('active')) {
                    overlay.classList.add('active');
                    document.body.style.overflow = 'hidden'; // Prevent background scroll
                } else {
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            }
        }

        toggleBtn.addEventListener('click', toggleSidebar);
        
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        });

        // Live Clock Implementation
        function updateClock() {
            const now = new Date();
            const options = { 
                day: '2-digit', 
                month: 'short', 
                year: 'numeric', 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: true 
            };
            const timeString = now.toLocaleString('en-GB', options).replace(',', ' |');
            const clockEl = document.getElementById('liveClock');
            if (clockEl) clockEl.textContent = timeString;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Responsive Sidebar Auto-hide
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1200) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
        
        // Initial state for mobile
        if (window.innerWidth < 1200) {
            sidebar.classList.remove('active'); // Start collapsed (hidden) on mobile/tablets
        }
    </script>
    <style>
        .pulse-red {
            animation: pulse-red-animation 2s infinite;
        }
        @keyframes pulse-red-animation {
            0% { box-shadow: 0 0 0 0px rgba(220, 53, 69, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0px rgba(220, 53, 69, 0); }
        }
    </style>
    @yield('scripts')
    @yield('modals')
</body>
</html>
