<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Guardian Health Pharmacy - Dashboard</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="css/admin.css" rel="stylesheet">
    <link href="css/global-scale.css" rel="stylesheet">
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-green fixed-top shadow">
        <div class="container-fluid">
            <!-- Mobile sidebar toggle -->
            <button class="btn btn-gold me-2 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar">
                <i class="fas fa-bars"></i>
            </button>
            
            <!-- Pharmacy Brand -->
            <a class="navbar-brand d-flex align-items-center" href="/admin">
                <div class="pharmacy-logo me-2">
                    <i class="fas fa-plus-circle text-gold"></i>
                </div>
                <span class="fw-bold">GUARDIAN HEALTH PHARMACY</span>
                <small class="ms-2 text-light opacity-75">| DASHBOARD</small>
            </a>

            <!-- User Controls -->
            <div class="navbar-nav ms-auto align-items-center flex-row">
                <div class="nav-item dropdown me-3">
                    <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-bell text-light fs-5"></i>
                        @if($notificationCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notificationBadge">{{ $notificationCount }}</span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow" id="notificationDropdown" style="min-width: 350px; max-height: 450px; overflow-y: auto;">
                        <div id="notificationContent">
                            @if($notificationCount > 0)
                                @foreach($notifications as $notification)
                                    <div class="notification-item dropdown-item px-0 py-2 border-bottom">
                                        <div class="d-flex align-items-start px-3 py-2">
                                            <div class="me-3">
                                                <i class="fas {{ $notification['icon'] }} fa-lg text-{{ $notification['color'] }}"></i>
                                            </div>
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <div class="d-flex justify-content-between align-items-start mb-1">
                                                    <h6 class="mb-0 text-dark" style="word-break: break-word;">{{ $notification['title'] }}</h6>
                                                    <span class="badge bg-{{ $notification['color'] }} ms-2" style="white-space: nowrap; font-size: 0.65rem;">{{ $notification['badge'] }}</span>
                                                </div>
                                                <small class="text-muted d-block mb-1">{{ $notification['message'] }}</small>
                                                <small class="text-muted d-block mb-2">Batch: <strong>{{ $notification['batch'] }}</strong></small>
                                                <a href="/alerts?medicine_id={{ $notification['id'] }}" class="btn btn-sm btn-outline-{{ $notification['color'] }}" onclick="closeNotificationDropdown()">
                                                    <i class="fas fa-arrow-right me-1" style="font-size: 0.7rem;"></i>View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="dropdown-divider"></div>
                                <div class="px-3 py-2 text-center">
                                    <a href="/alerts" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="fas fa-bell me-1"></i>View All Alerts
                                    </a>
                                </div>
                            @else
                                <div class="dropdown-item text-center text-muted py-4">
                                    <i class="fas fa-check-circle fa-2x mb-3 text-success"></i>
                                    <p class="mb-0"><small>All items are safe!</small></p>
                                    <small class="text-muted">No critical or warning medicines</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- User Profile -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="bg-gold rounded-circle p-1 me-2">
                            <i class="fas fa-user-md text-dark"></i>
                        </div>
                        <span class="text-light" id="userName">{{ auth()->user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow">
                        <a class="dropdown-item" href="#" onclick="showProfile()">
                            <i class="fas fa-user me-2"></i>My Profile
                        </a>
                        <hr class="dropdown-divider">
                        <form action="/logout" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger logout-btn" style="border:none; background:none; cursor:pointer;">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 col-md-3 d-md-block sidebar collapse bg-green" id="sidebar">
                <div class="position-sticky pt-3">
                    <!-- Navigation Menu -->
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="/admin">
                                <i class="fas fa-home me-2"></i>My Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/inventory">
                                <i class="fas fa-warehouse me-2"></i>Medicine Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/alerts">
                                <i class="fas fa-bell me-2"></i>The Alerts Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/reports">
                                <i class="fas fa-chart-bar me-2"></i>Reports & Analytics Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/staff">
                                <i class="fas fa-users me-2"></i>Manage Staff
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-lg-10 col-md-9 ms-sm-auto px-md-4 main-content" style="margin-top: 76px;">
                <div class="container-fluid py-4">
                    <!-- Welcome Header -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="h3 text-dark mb-1">Dashboard Overview</h2>
                                    <p class="text-muted mb-0">Welcome back! Here's your pharmacy summary as of {{ $generatedAt ?? 'now' }}</p>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted">System Status:</small>
                                    <br><strong id="dataStatus" style="color: #28a745;"><i class="fas fa-check-circle me-1"></i>Operational</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats Row -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                7-Day Critical
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $criticalCount ?? 0 }}</div>
                                            <small class="text-muted">Items expiring soon</small>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                30-Day Warning
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $warningCount ?? 0 }}</div>
                                            <small class="text-muted">Items needing attention</small>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Medicines
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMedicines ?? 0 }}</div>
                                            <small class="text-muted">Active stock items</small>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-pills fa-2x text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Active Alerts
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeAlerts ?? 0 }}</div>
                                            <small class="text-muted">Require action</small>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-bell fa-2x text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Main Action Cards -->
                    <div class="row">
                        <!-- Expiry Timeline -->
                        <div class="col-12 mb-4">
                            <div class="card action-card border-0 shadow">
                                <div class="card-header bg-danger text-white py-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-clock me-2"></i>Expiry Timeline Overview
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="expiry-timeline">
                                        <div class="timeline-item critical mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="time-label fw-bold text-danger">7-DAY CRITICAL</span>
                                                <span class="badge bg-danger">{{ $criticalCount ?? 0 }} Items</span>
                                            </div>
                                            <div class="progress" style="height: 25px;">
                                                <div class="progress-bar bg-danger" style="width: {{ $criticalPercent ?? 0 }}%"></div>
                                            </div>
                                            <small class="text-muted">Requires immediate action - Check daily</small>
                                        </div>
                                        
                                        <div class="timeline-item warning mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="time-label fw-bold text-warning">30-DAY WARNING</span>
                                                <span class="badge bg-warning">{{ $warningCount ?? 0 }} Items</span>
                                            </div>
                                            <div class="progress" style="height: 25px;">
                                                <div class="progress-bar bg-warning" style="width: {{ $warningPercent ?? 0 }}%"></div>
                                            </div>
                                            <small class="text-muted">Needs attention soon - Review weekly</small>
                                        </div>
                                        
                                        <div class="timeline-item safe">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="time-label fw-bold text-success">30+ DAYS SAFE</span>
                                                <span class="badge bg-success">{{ $safeCount ?? 0 }} Items</span>
                                            </div>
                                            <div class="progress" style="height: 25px;">
                                                <div class="progress-bar bg-success" style="width: {{ $safePercent ?? 0 }}%"></div>
                                            </div>
                                            <small class="text-muted">Monitor regularly - Monthly checks</small>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 text-center">
                                        <a href="/inventory" class="btn btn-green me-2">
                                            <i class="fas fa-warehouse me-1"></i>Manage Inventory
                                        </a>
                                        <a href="/alerts" class="btn btn-outline-danger">
                                            <i class="fas fa-bell me-1"></i>View Alerts
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="col-lg-6 mb-4">
                            <div class="card action-card border-0 shadow">
                                <div class="card-header bg-success text-white py-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-rocket me-2"></i>Quick Actions
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <a href="/inventory" class="btn btn-outline-success w-100 h-100 py-3 d-flex flex-column align-items-center">
                                                <i class="fas fa-plus-circle fa-2x mb-2"></i>
                                                <div>Add Medicine</div>
                                                <small class="text-muted">New stock entry</small>
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="/reports" class="btn btn-outline-primary w-100 h-100 py-3 d-flex flex-column align-items-center">
                                                <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                                <div>View Reports</div>
                                                <small class="text-muted">Analytics & insights</small>
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="/alerts" class="btn btn-outline-warning w-100 h-100 py-3 d-flex flex-column align-items-center">
                                                <i class="fas fa-bell fa-2x mb-2"></i>
                                                <div>Check Alerts</div>
                                                <small class="text-muted">Expiry warnings</small>
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="/staff" class="btn btn-outline-info w-100 h-100 py-3 d-flex flex-column align-items-center">
                                                <i class="fas fa-users fa-2x mb-2"></i>
                                                <div>Manage Staff</div>
                                                <small class="text-muted">User accounts</small>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Impact -->
                        <div class="col-lg-6 mb-4">
                            <div class="card action-card border-0 shadow">
                                <div class="card-header bg-primary text-white py-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-chart-line me-2"></i>Financial Impact
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-6 mb-4">
                                            <div class="saving-item">
                                                <span class="saving-amount text-success">UGX {{ number_format($monthlySavings ?? 0, 0) }}</span>
                                                <div class="saving-label">Monthly Savings</div>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-4">
                                            <div class="saving-item">
                                                <span class="saving-amount text-danger">UGX {{ number_format($totalWastePrevented ?? 0, 0) }}</span>
                                                <div class="saving-label">Waste Prevented</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="stat-small">
                                                <div class="h6 mb-0">{{ $totalBatches ?? 0 }}</div>
                                                <small class="text-muted">Total Batches</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="stat-small">
                                                <div class="h6 mb-0">UGX {{ number_format($totalStockValue ?? 0, 0) }}</div>
                                                <small class="text-muted">Stock Value</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3 p-2 bg-light-green rounded">
                                        <small class="text-green">
                                            <i class="fas fa-lightbulb me-1"></i>
                                            <strong>Tip:</strong> Regular monitoring prevents 70% of medicine waste
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-0 shadow">
                                <div class="card-header bg-dark-green text-white py-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-history me-2"></i>Recent Activity
                                        </h5>
                                        <button class="btn btn-sm btn-gold" onclick="clearActivity()">
                                            <i class="fas fa-trash me-1"></i>Clear
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div id="recentActivityContent">
                                        <div class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-3x mb-3"></i>
                                            <p>No recent activity recorded</p>
                                            <small>Activities will appear here as you use the system</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-user me-2"></i>My Profile</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="profileForm">
                        <div class="mb-3 text-center">
                            <div class="avatar-lg bg-primary text-white rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-user-md fa-2x"></i>
                            </div>
                            <h5 id="profileUserName">{{ auth()->user()->name }}</h5>
                            <p class="text-muted" id="profileUserRole"><strong>{{ ucfirst(auth()->user()->role) }}</strong></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="profileName" value="{{ auth()->user()->name }}">
                            <div class="invalid-feedback d-block" id="nameError"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="profileEmail" value="{{ auth()->user()->email }}">
                            <div class="invalid-feedback d-block" id="emailError"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="profilePhone" value="{{ auth()->user()->phone ?? '' }}">
                            <div class="invalid-feedback d-block" id="phoneError"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="updateProfile()">
                        <i class="fas fa-save me-1"></i>Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer bg-dark-green text-white py-3 mt-5">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <small>&copy; 2026 Guardian Health Pharmacy. Expiry Date Tracking System v1.0</small>
                </div>
                <div class="col-md-6 text-md-end">
                    <small id="lastUpdateTime">Last updated: <span id="updateTimeValue"></span></small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Immediately set the update time without waiting for DOM ready
        (function() {
            const now = new Date();
            const timeString = now.toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            const timeValueElement = document.getElementById('updateTimeValue');
            if (timeValueElement) {
                timeValueElement.textContent = timeString;
            }
        })();
    </script>
    <script src="js/api.js"></script>
    <script src="js/admin.js"></script>
</body>
</html>