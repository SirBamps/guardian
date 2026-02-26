<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventory Management - Guardian Health Pharmacy</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="css/admin.css" rel="stylesheet">
    <link href="css/inventory.css" rel="stylesheet">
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
                    <i class="fas fa-warehouse text-gold"></i>
                </div>
                <span class="fw-bold">GUARDIAN HEALTH PHARMACY</span>
                <small class="ms-2 text-light opacity-75">| INVENTORY MANAGEMENT</small>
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
                            <a class="nav-link active" href="/inventory">
                                <i class="fas fa-warehouse me-2"></i>Medicine Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/alerts" onclick="showAlertCentre()">
                                <i class="fas fa-bell me-2"></i>The Alerts Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/reports" onclick="showReports()">
                                <i class="fas fa-chart-bar me-2"></i>Reports & Analytics Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/staff" onclick="showStaffManagement()">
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
                    <div class="inventory-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h2 class="h3 text-dark mb-1">
                                    <i class="fas fa-warehouse text-green me-2"></i>Medicine Inventory
                                </h2>
                                <p class="text-muted mb-0">Manage all pharmacy stock items</p>
                            </div>
                            <div class="col-md-6 text-end">
                                <button class="btn btn-green me-2" data-bs-toggle="modal" data-bs-target="#addMedicineModal">
                                    <i class="fas fa-plus-circle me-1"></i>Add New Medicine
                                </button>
                                <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#importModal">
                                    <i class="fas fa-file-import me-1"></i>Import
                                </button>
                                <button class="btn btn-outline-green" onclick="exportInventory()">
                                    <i class="fas fa-download me-1"></i>Export
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="quick-stats">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="stat-item card border-left-primary">
                                    <div class="card-body">
                                        <div class="h5">{{ $stats['total'] }}</div>
                                        <div class="small text-muted">Total Medicines</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item card border-left-warning">
                                    <div class="card-body">
                                        <div class="h5">{{ $stats['low_stock'] }}</div>
                                        <div class="small text-muted">Low Stock</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item card border-left-danger">
                                    <div class="card-body">
                                        <div class="h5">{{ $stats['expiring_soon'] }}</div>
                                        <div class="small text-muted">Expiring Soon</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item card border-left-info">
                                    <div class="card-body">
                                        <div class="h5">UGX {{ number_format($stats['total_value']) }}</div>
                                        <div class="small text-muted">Total Stock Value</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Search and Filter -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        <input type="text" id="medicineSearch" class="form-control" placeholder="Search medicines by name, batch...">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-warning w-100" id="filterExpiringWeek" data-filter="expiring-week">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Those Expiring within this Week
                                    </button>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-info w-100" id="filterExpiringMonth" data-filter="expiring-month">
                                        <i class="fas fa-calendar me-1"></i>Those Expiring within this Month
                                    </button>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-success w-100" id="filterSafe" data-filter="safe">
                                        <i class="fas fa-check-circle me-1"></i>Safe Stock
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Medicine Table -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Inventory List</h5>
                                </div>
                                <div class="col-auto">
                                    <button class="btn btn-sm btn-outline-primary" onclick="refreshInventory()">
                                        <i class="fas fa-sync-alt me-1"></i>Refresh
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Medicine Name</th>
                                            <th>Batch Number</th>
                                            <th>Manufacturer</th>
                                            <th>Quantity</th>
                                            <th>Expiry Date</th>
                                            <th>Storage</th>
                                            <th>Status</th>
                                            <th>Price (UGX)</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($medicines as $medicine)
                                            <tr>
                                                <td><strong>{{ $medicine->name }}</strong></td>
                                                <td>{{ $medicine->batch_number }}</td>
                                                <td>{{ $medicine->manufacturer ?? 'N/A' }}</td>
                                                <td>
                                                    @if($medicine->quantity < 10)
                                                        <span class="badge bg-danger">{{ $medicine->quantity }} units</span>
                                                    @elseif($medicine->quantity < 50)
                                                        <span class="badge bg-warning">{{ $medicine->quantity }} units</span>
                                                    @else
                                                        <span class="badge bg-success">{{ $medicine->quantity }} units</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        $daysToExpiry = \Carbon\Carbon::parse($medicine->expiry_date)->diffInDays();
                                                        $expiryFormatted = \Carbon\Carbon::parse($medicine->expiry_date)->format('Y-m-d');
                                                    @endphp
                                                    @if($daysToExpiry <= 7)
                                                        <span class="badge bg-danger">{{ $expiryFormatted }}</span>
                                                    @elseif($daysToExpiry <= 30)
                                                        <span class="badge bg-warning">{{ $expiryFormatted }}</span>
                                                    @else
                                                        <span class="badge bg-success">{{ $expiryFormatted }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $medicine->store_number }}/{{ $medicine->shelf_number }}</td>
                                                <td>
                                                    @php
                                                        $expired = \Carbon\Carbon::parse($medicine->expiry_date)->isPast();
                                                        $daysToExpiry = \Carbon\Carbon::parse($medicine->expiry_date)->diffInDays();
                                                    @endphp
                                                    @if($expired)
                                                        <span class="badge bg-danger">Expired</span>
                                                    @elseif($daysToExpiry <= 7)
                                                        <span class="badge bg-danger">Critical</span>
                                                    @elseif($daysToExpiry <= 30)
                                                        <span class="badge bg-warning">Warning</span>
                                                    @else
                                                        <span class="badge bg-success">Safe</span>
                                                    @endif
                                                </td>
                                                <td>{{ $medicine->unit_price ? number_format($medicine->unit_price) : 'N/A' }}</td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <!-- View Button -->
                                                        <button type="button" class="btn btn-outline-info" onclick="viewMedicine('{{ $medicine->id }}', '{{ addslashes($medicine->name) }}', '{{ addslashes($medicine->type) }}', '{{ addslashes($medicine->batch_number) }}', {{ $medicine->quantity }}, '{{ addslashes($medicine->manufacturer) }}', '{{ addslashes($medicine->store_number) }}', '{{ addslashes($medicine->shelf_number) }}', '{{ $medicine->expiry_date }}', {{ $medicine->unit_price ?? 0 }}, '{{ addslashes($medicine->resolved_by) }}', '{{ addslashes($medicine->resolved_date) }}', '{{ addslashes($medicine->resolve_reason) }}', '{{ addslashes($medicine->resolve_notes) }}')">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <!-- Edit Button -->
                                                        <button type="button" class="btn btn-outline-warning" onclick="editMedicine('{{ $medicine->id }}', '{{ addslashes($medicine->name) }}', '{{ addslashes($medicine->type) }}', '{{ addslashes($medicine->batch_number) }}', {{ $medicine->quantity }}, '{{ addslashes($medicine->manufacturer) }}', '{{ addslashes($medicine->store_number) }}', '{{ addslashes($medicine->shelf_number) }}', '{{ $medicine->expiry_date }}', {{ $medicine->unit_price ?? 0 }})">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <!-- Resolve Button -->
                                                        <button type="button" class="btn btn-outline-success" onclick="resolveMedicineModal('{{ $medicine->id }}', '{{ addslashes($medicine->name) }}')">
                                                            <i class="fas fa-check-circle"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center py-5 text-muted">
                                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                                    <br><strong>No medicines found</strong>
                                                    <br><small>Add your first medicine to get started.</small>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Import Modal -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="importModalLabel">
                        <i class="fas fa-file-import me-2"></i>Import Medicines from CSV
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>How to Import:</strong>
                        <ol class="mb-0 mt-2">
                            <li>Download the CSV template below</li>
                            <li>Fill in your medicine data</li>
                            <li>Upload the completed file</li>
                        </ol>
                    </div>
                    
                    <!-- Method 1: Direct File Upload -->
                    <div class="mb-4">
                        <h6 class="mb-3"><i class="fas fa-upload me-2"></i>Method 1: Upload File</h6>
                        <div class="mb-3">
                            <label for="csvFile" class="form-label">Select CSV File</label>
                            <input class="form-control" type="file" id="csvFile" accept=".csv">
                            <div class="form-text">Supported format: CSV (.csv)</div>
                        </div>
                        
                        <div class="import-progress" style="display: none;" id="importProgress">
                            <div class="progress mb-2">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" id="progressBar">0%</div>
                            </div>
                            <small class="text-muted" id="progressText">Validating file...</small>
                        </div>
                    </div>

                    <!-- Method 2: Form Upload with Traditional Submit -->
                    <div class="mb-4">
                        <h6 class="mb-3"><i class="fas fa-check me-2"></i>Method 2: Or Use Form Below</h6>
                        <form id="importForm" method="POST" action="{{ route('medicine.import') }}" enctype="multipart/form-data" style="display:none;">
                            @csrf
                            <div class="mb-3">
                                <input class="form-control" type="file" id="csvFormFile" name="file" accept=".csv" required>
                            </div>
                            <button type="submit" class="btn btn-success" id="formImportBtn">
                                <i class="fas fa-upload me-1"></i>Import via Form
                            </button>
                        </form>
                    </div>
                    
                    <!-- Template Section -->
                    <div class="import-template">
                        <h6 class="mb-2">CSV Template Format:</h6>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Medicine Name</th>
                                        <th>Batch No</th>
                                        <th>Quantity</th>
                                        <th>Expiry Date</th>
                                        <th>Store No</th>
                                        <th>Shelf No</th>
                                        <th>Unit Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Panadol 500mg</td>
                                        <td>BATCH-001</td>
                                        <td>100</td>
                                        <td>2025-12-31</td>
                                        <td>STORE-001</td>
                                        <td>SHELF-A1</td>
                                        <td>1500</td>
                                    </tr>
                                    <tr>
                                        <td>Ampicillin 250mg</td>
                                        <td>BATCH-002</td>
                                        <td>150</td>
                                        <td>2025-06-30</td>
                                        <td>STORE-001</td>
                                        <td>SHELF-A2</td>
                                        <td>2000</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="downloadTemplate()">
                            <i class="fas fa-download me-1"></i>Download Template CSV
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="processImport()" id="importBtn">
                        <i class="fas fa-upload me-1"></i>Import Stock (Method 1)
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Medicine Modal -->
    <div class="modal fade" id="addMedicineModal" tabindex="-1" aria-labelledby="addMedicineModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-green text-white">
                    <h5 class="modal-title" id="addMedicineModalLabel">
                        <i class="fas fa-plus-circle me-2"></i>Add New Medicine
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('medicine.store') }}" method="POST" id="addMedicineForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Medicine Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Type *</label>
                                    <select class="form-select" id="type" name="type" required>
                                        <option value="">Select Type</option>
                                        <option value="tablet">Tablet</option>
                                        <option value="capsule">Capsule</option>
                                        <option value="syrup">Syrup</option>
                                        <option value="injection">Injection</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="batch_number" class="form-label">Batch Number *</label>
                                    <input type="text" class="form-control" id="batch_number" name="batch_number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Quantity *</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" min="0" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="unit_price" class="form-label">Unit Price (UGX) *</label>
                                    <input type="number" class="form-control" id="unit_price" name="unit_price" min="0" step="0.01" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expiry_date" class="form-label">Expiry Date *</label>
                                    <input type="date" class="form-control" id="expiry_date" name="expiry_date" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="manufacturer" class="form-label">Manufacturer</label>
                                    <input type="text" class="form-control" id="manufacturer" name="manufacturer">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="store_number" class="form-label">Store *</label>
                                    <input type="text" class="form-control" id="store_number" name="store_number" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="shelf_number" class="form-label">Shelf *</label>
                                    <input type="text" class="form-control" id="shelf_number" name="shelf_number" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-green">
                            <i class="fas fa-save me-1"></i>Add Medicine
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Medicine Modal -->
    <div class="modal fade" id="editMedicineModal" tabindex="-1" aria-labelledby="editMedicineModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="editMedicineModalLabel">
                        <i class="fas fa-edit me-2"></i>Edit Medicine
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editMedicineForm" method="POST">
                    @csrf
                    @method('POST')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editName" class="form-label">Medicine Name *</label>
                                    <input type="text" class="form-control" id="editName" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editType" class="form-label">Type *</label>
                                    <select class="form-select" id="editType" name="type" required>
                                        <option value="">Select Type</option>
                                        <option value="tablet">Tablet</option>
                                        <option value="capsule">Capsule</option>
                                        <option value="syrup">Syrup</option>
                                        <option value="injection">Injection</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editBatchNumber" class="form-label">Batch Number *</label>
                                    <input type="text" class="form-control" id="editBatchNumber" name="batch_number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editQuantity" class="form-label">Quantity *</label>
                                    <input type="number" class="form-control" id="editQuantity" name="quantity" min="0" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editUnitPrice" class="form-label">Unit Price (UGX) *</label>
                                    <input type="number" class="form-control" id="editUnitPrice" name="unit_price" min="0" step="0.01" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editExpiryDate" class="form-label">Expiry Date *</label>
                                    <input type="date" class="form-control" id="editExpiryDate" name="expiry_date" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editManufacturer" class="form-label">Manufacturer</label>
                                    <input type="text" class="form-control" id="editManufacturer" name="manufacturer">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="editStoreNumber" class="form-label">Store *</label>
                                    <input type="text" class="form-control" id="editStoreNumber" name="store_number" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="editShelfNumber" class="form-label">Shelf *</label>
                                    <input type="text" class="form-control" id="editShelfNumber" name="shelf_number" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-1"></i>Update Medicine
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Medicine Modal -->
    <div class="modal fade" id="viewMedicineModal" tabindex="-1" aria-labelledby="viewMedicineModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="viewMedicineModalLabel">
                        <i class="fas fa-eye me-2"></i>Medicine Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="medicineDetailsBody">
                    <!-- Details will be loaded by JS -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/inventory.js') }}"></script>
</body>
</html>