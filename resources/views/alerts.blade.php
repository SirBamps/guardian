<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Alert Centre - Guardian Health Pharmacy</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="css/admin.css" rel="stylesheet">
    <link href="css/alerts.css" rel="stylesheet">
    <link href="css/global-scale.css" rel="stylesheet">
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-green fixed-top shadow">
        <div class="container-fluid">
            <button class="btn btn-gold me-2 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar">
                <i class="fas fa-bars"></i>
            </button>
            
            <a class="navbar-brand d-flex align-items-center" href="/admin">
                <div class="pharmacy-logo me-2">
                    <i class="fas fa-bell text-gold"></i>
                </div>
                <span class="fw-bold">GUARDIAN HEALTH PHARMACY</span>
                <small class="ms-2 text-light opacity-75">| ALERT CENTRE</small>
            </a>

            <!-- <div class="navbar-nav ms-auto align-items-center flex-row">
                <div class="nav-item dropdown me-3">
                    <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-bell text-light fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notificationCount">0</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow" id="notificationDropdown">
                        <h6 class="dropdown-header">Expiry Alerts</h6>
                        <div id="notificationList">
                            <div class="dropdown-item text-center text-muted">
                                <small>No expiry alerts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="bg-gold rounded-circle p-1 me-2">
                            <i class="fas fa-user-md text-dark"></i>
                        </div>
                        <span class="text-light" id="userName">Loading...</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow">
                        <a class="dropdown-item" href="#" onclick="showProfile()">
                            <i class="fas fa-user me-2"></i>My Profile
                        </a>
                        <a class="dropdown-item" href="#" onclick="showSettings()">
                            <i class="fas fa-cog me-2"></i>Settings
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
            </div> -->
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 col-md-3 d-md-block sidebar collapse bg-green" id="sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="/admin">
                                <i class="fas fa-home me-2"></i>My Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/inventory">
                                <i class="fas fa-warehouse me-2"></i>Medicine Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="/alerts">
                                <i class="fas fa-bell me-2"></i>The Alerts Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/reports" onclick="showReports()">
                                <i class="fas fa-chart-bar me-2"></i>Reports & Analytics Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/staff" onclick="showStaffManagement()">>
                                <i class="fas fa-users me-2"></i>Manage Staff
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-lg-10 col-md-9 ms-sm-auto px-md-4 main-content" style="margin-top: 76px;">
                <div class="container-fluid py-4">
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <!-- Page Header -->
                    <div class="alert-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h2 class="h3 text-dark mb-1">
                                    <i class="fas fa-bell text-warning me-2"></i>Alert Centre
                                </h2>
                                <p class="text-muted mb-0">Monitor and manage all expiry alerts</p>
                            </div>
                            <div class="col-md-6 text-end">
                            </div>
                        </div>
                    </div>

                    <!-- Alert Statistics -->
                    <div class="alert-stats">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="stat-card critical">
                                    <div class="stat-icon">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-value" id="criticalAlerts">{{ $stats['critical'] }}</div>
                                        <div class="stat-label">Critical Alerts</div>
                                        <small>Expires in 7 days</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card warning">
                                    <div class="stat-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-value" id="warningAlerts">{{ $stats['warning'] }}</div>
                                        <div class="stat-label">Warning Alerts</div>
                                        <small>Expires in 30 days</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card expired">
                                    <div class="stat-icon">
                                        <i class="fas fa-skull-crossbones"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-value" id="expiredAlerts">{{ $stats['expired'] }}</div>
                                        <div class="stat-label">Expired Items</div>
                                        <small>Immediate action</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card resolved">
                                    <div class="stat-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-value" id="resolvedAlerts">{{ $stats['resolved'] }}</div>
                                        <div class="stat-label">Resolved</div>
                                        <small>This month</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alert Filters -->
                    <div class="alert-filters">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="filter-tabs">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-danger active" onclick="filterAlerts('critical')">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Critical
                                        </button>
                                        <button type="button" class="btn btn-outline-warning" onclick="filterAlerts('warning')">
                                            <i class="fas fa-clock me-1"></i>Warning
                                        </button>
                                        <button type="button" class="btn btn-outline-dark" onclick="filterAlerts('expired')">
                                            <i class="fas fa-skull-crossbones me-1"></i>Expired
                                        </button>
                                        <button type="button" class="btn btn-outline-primary" onclick="filterAlerts('all')">
                                            <i class="fas fa-list me-1"></i>All
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Alerts Container -->
                    <div class="alerts-container">
                        <!-- Critical Alerts Section -->
                        <div class="alert-section critical-alerts">
                            <div class="section-header">
                                <h5 class="section-title">
                                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                                    Critical Alerts
                                    <span class="badge bg-danger ms-2" id="criticalCount">{{ count($critical) }}</span>
                                </h5>
                                <p class="section-subtitle">Medicines expiring within 7 days - Immediate action required</p>
                            </div>
                            <div class="alert-cards" id="criticalAlertsContainer">
                                @forelse($critical as $medicine)
                                    <div class="alert-card critical" data-medicine-id="{{ $medicine->id }}">
                                        <div class="alert-card-header">
                                            <h6>{{ $medicine->name }}</h6>
                                            <span class="badge bg-danger">CRITICAL</span>
                                        </div>
                                        <div class="alert-card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <small class="text-muted">Batch Number</small>
                                                    <p class="fw-bold">{{ $medicine->batch_number }}</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted">Expiry Date</small>
                                                    <p class="fw-bold text-danger">{{ $medicine->expiry_date }}</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted">Quantity</small>
                                                    <p class="fw-bold">{{ $medicine->quantity }} units</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="alert-card-footer">
                                            <button class="btn btn-sm btn-danger me-2" onclick="resolveStock('{{ $medicine->id }}', '{{ addslashes($medicine->name) }}')">
                                                <i class="fas fa-check-circle me-1"></i>Resolve Stock
                                            </button>
                                            <button class="btn btn-sm btn-info" onclick="viewMedicine('{{ $medicine->id }}', '{{ addslashes($medicine->name) }}', '{{ $medicine->batch_number }}', '{{ $medicine->expiry_date }}', '{{ $medicine->quantity }}', '{{ $medicine->manufacturer }}')">
                                                <i class="fas fa-eye me-1"></i>View Medicine
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                                        <p>No critical alerts currently</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Warning Alerts Section -->
                        <div class="alert-section warning-alerts">
                            <div class="section-header">
                                <h5 class="section-title">
                                    <i class="fas fa-clock text-warning me-2"></i>
                                    Warning Alerts
                                    <span class="badge bg-warning ms-2" id="warningCount">{{ count($warning) }}</span>
                                </h5>
                                <p class="section-subtitle">Medicines expiring within 30 days - Attention needed</p>
                            </div>
                            <div class="alert-cards" id="warningAlertsContainer">
                                @forelse($warning as $medicine)
                                    <div class="alert-card warning" data-medicine-id="{{ $medicine->id }}">
                                        <div class="alert-card-header">
                                            <h6>{{ $medicine->name }}</h6>
                                            <span class="badge bg-warning">WARNING</span>
                                        </div>
                                        <div class="alert-card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <small class="text-muted">Batch Number</small>
                                                    <p class="fw-bold">{{ $medicine->batch_number }}</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted">Expiry Date</small>
                                                    <p class="fw-bold text-warning">{{ $medicine->expiry_date }}</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted">Quantity</small>
                                                    <p class="fw-bold">{{ $medicine->quantity }} units</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="alert-card-footer">
                                            <button class="btn btn-sm btn-danger me-2" onclick="resolveStock('{{ $medicine->id }}', '{{ addslashes($medicine->name) }}')">
                                                <i class="fas fa-check-circle me-1"></i>Resolve Stock
                                            </button>
                                            <button class="btn btn-sm btn-info" onclick="viewMedicine('{{ $medicine->id }}', '{{ addslashes($medicine->name) }}', '{{ $medicine->batch_number }}', '{{ $medicine->expiry_date }}', '{{ $medicine->quantity }}', '{{ $medicine->manufacturer }}')">
                                                <i class="fas fa-eye me-1"></i>View Medicine
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                                        <p>No warning alerts currently</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Expired Alerts Section -->
                        <div class="alert-section expired-alerts">
                            <div class="section-header">
                                <h5 class="section-title">
                                    <i class="fas fa-skull-crossbones text-dark me-2"></i>
                                    Expired Items
                                    <span class="badge bg-dark ms-2" id="expiredCount">{{ count($expired) }}</span>
                                </h5>
                                <p class="section-subtitle">Already expired medicines - Remove from shelves immediately</p>
                            </div>
                            <div class="alert-cards" id="expiredAlertsContainer">
                                @forelse($expired as $medicine)
                                    <div class="alert-card expired" data-medicine-id="{{ $medicine->id }}">
                                        <div class="alert-card-header">
                                            <h6>{{ $medicine->name }}</h6>
                                            <span class="badge bg-dark">EXPIRED</span>
                                        </div>
                                        <div class="alert-card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <small class="text-muted">Batch Number</small>
                                                    <p class="fw-bold">{{ $medicine->batch_number }}</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted">Expired Date</small>
                                                    <p class="fw-bold text-dark">{{ $medicine->expiry_date }}</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted">Quantity</small>
                                                    <p class="fw-bold">{{ $medicine->quantity }} units</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="alert-card-footer">
                                            <button class="btn btn-sm btn-danger me-2" onclick="resolveStock('{{ $medicine->id }}', '{{ addslashes($medicine->name) }}')">
                                                <i class="fas fa-check-circle me-1"></i>Resolve Stock
                                            </button>
                                            <button class="btn btn-sm btn-info" onclick="viewMedicine('{{ $medicine->id }}', '{{ addslashes($medicine->name) }}', '{{ $medicine->batch_number }}', '{{ $medicine->expiry_date }}', '{{ $medicine->quantity }}', '{{ $medicine->manufacturer }}')">
                                                <i class="fas fa-eye me-1"></i>View Medicine
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                                        <p>No expired items currently</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Empty State -->
                        @if($stats['critical'] == 0 && $stats['warning'] == 0 && $stats['expired'] == 0)
                            <div id="emptyAlertsState" class="empty-state text-center py-5">
                                <i class="fas fa-bell-slash fa-4x text-muted mb-3"></i>
                                <h4>No Active Alerts</h4>
                                <p class="text-muted">All medicines are within safe expiry limits. Great job!</p>
                                <a class="btn btn-success" href="/inventory">
                                    <i class="fas fa-warehouse me-1"></i>Review Inventory
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- View Medicine Modal -->
    <div class="modal fade" id="viewMedicineModal" tabindex="-1" aria-labelledby="viewMedicineModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="viewMedicineModalLabel">
                        <i class="fas fa-pills me-2"></i>Medicine Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="small text-muted">Medicine Name</label>
                            <p class="fw-bold fs-5" id="viewMedicineName">--</p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">Batch Number</label>
                            <p class="fw-bold" id="viewMedicineBatch">--</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="small text-muted">Expiry Date</label>
                            <p class="fw-bold text-danger" id="viewMedicineExpiry">--</p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">Quantity</label>
                            <p class="fw-bold" id="viewMedicineQuantity">--</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="small text-muted">Manufacturer</label>
                            <p class="fw-bold" id="viewMedicineManufacturer">--</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Resolve Medicine Modal -->
    <div class="modal fade" id="resolveMedicineModal" tabindex="-1" aria-labelledby="resolveMedicineModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="resolveMedicineModalLabel">
                        <i class="fas fa-check-circle me-2"></i>Resolve Medicine
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="resolveMedicineForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="resolveMedicineId" name="medicine_id">
                        <div class="mb-3">
                            <label for="resolveReason" class="form-label">Reason for Resolving *</label>
                            <select class="form-select" id="resolveReason" name="resolve_reason" required>
                                <option value="">Select Reason</option>
                                <option value="Expired">Expired</option>
                                <option value="Damaged">Damaged</option>
                                <option value="Recalled">Recalled</option>
                                <option value="Lost">Lost</option>
                                <option value="Stolen">Stolen</option>
                                <option value="Used for Training">Used for Training</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="resolveNotes" class="form-label">Additional Notes</label>
                            <textarea class="form-control" id="resolveNotes" name="resolve_notes" rows="2" placeholder="Optional"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check-circle me-1"></i>Resolve Medicine
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Alert Actions Modal -->
    <div class="modal fade" id="alertActionsModal" tabindex="-1" aria-labelledby="alertActionsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="alertActionsModalLabel">
                        <i class="fas fa-cogs me-2"></i>Alert Actions
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert-medicine-info mb-3">
                        <h6 id="alertMedicineName">Medicine Name</h6>
                        <small class="text-muted" id="alertMedicineDetails">Details will appear here</small>
                    </div>
                    <div class="action-buttons">
                        <button class="btn btn-warning w-100 mb-2" onclick="markAsResolved()">
                            <i class="fas fa-check-circle me-1"></i>Mark as Resolved
                        </button>
                        <button class="btn btn-info w-100 mb-2" onclick="viewInInventory()">
                            <i class="fas fa-external-link-alt me-1"></i>View in Inventory
                        </button>
                        <button class="btn btn-danger w-100 mb-2" onclick="removeFromShelves()">
                            <i class="fas fa-trash me-1"></i>Remove from Shelves
                        </button>
                        <button class="btn btn-success w-100" onclick="createDisposalReport()">
                            <i class="fas fa-file-pdf me-1"></i>Create Disposal Report
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions Modal -->
    <!-- Disposal Confirmation Modal -->
    <div class="modal fade" id="disposalConfirmModal" tabindex="-1" aria-labelledby="disposalConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="disposalConfirmModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Medicine Disposal
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Important:</strong> This action will permanently remove the specified quantity from inventory and log it in the audit trail.
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="small text-muted">Medicine Name</label>
                            <p class="fw-bold" id="disposalMedicineName">--</p>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted">Batch Number</label>
                            <p class="fw-bold" id="disposalBatchNumber">--</p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="small text-muted">Expiry Date</label>
                            <p class="fw-bold text-danger" id="disposalExpiryDate">--</p>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted">Available Quantity</label>
                            <p class="fw-bold" id="disposalQuantityAvailable">--</p>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="disposalQuantityInput" class="form-label">
                            <i class="fas fa-box me-1"></i> Quantity to Dispose
                        </label>
                        <input type="number" class="form-control" id="disposalQuantityInput" placeholder="Enter quantity" min="0" required>
                        <small class="text-muted">Enter the number of units being disposed</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="disposalReasonSelect" class="form-label">
                            <i class="fas fa-list me-1"></i> Reason for Disposal
                        </label>
                        <select class="form-select" id="disposalReasonSelect" required>
                            <option value="">-- Select Reason --</option>
                            <option value="expiry">Expired - No longer usable</option>
                            <option value="damage">Damaged packaging or contents</option>
                            <option value="recall">Manufacturer recall</option>
                            <option value="contamination">Contamination or storage issue</option>
                            <option value="disposal">Other - disposal required</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="disposalNotesInput" class="form-label">
                            <i class="fas fa-sticky-note me-1"></i> Additional Notes (Optional)
                        </label>
                        <textarea class="form-control" id="disposalNotesInput" rows="2" placeholder="Add any special notes about disposal..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-danger" onclick="confirmDisposal()">
                        <i class="fas fa-check me-1"></i>Confirm Disposal & Update Inventory
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/alerts.js') }}"></script>
</body>
</html>