<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.8">
    <title>Warning Items - Guardian Health Pharmacy</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="/css/admin.css" rel="stylesheet">
    <link href="/css/reports.css" rel="stylesheet">
    <link href="/css/global-scale.css" rel="stylesheet">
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
                    <i class="fas fa-exclamation text-gold"></i>
                </div>
                <span class="fw-bold">GUARDIAN HEALTH PHARMACY</span>
                <small class="ms-2 text-light opacity-75">| WARNING ITEMS (Expiring This Month)</small>
            </a>

            <div class="navbar-nav ms-auto align-items-center flex-row">
                <div class="nav-item dropdown me-3">
                    <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-bell text-light fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notificationBadge" style="display: none;">0</span>
                    </a>
                </div>

                <div class="nav-item dropdown">
                    <div class="bg-gold rounded-circle p-1 me-2">
                        <i class="fas fa-user-md text-dark"></i>
                    </div>
                    <span class="text-light" id="userName">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <div class="dropdown-menu dropdown-menu-end shadow">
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

    <div class="container-fluid" style="margin-top: 80px;">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 col-md-3 d-md-block sidebar bg-green">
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
                            <a class="nav-link" href="/alerts">
                                <i class="fas fa-bell me-2"></i>The Alerts Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="/reports">
                                <i class="fas fa-chart-bar me-2"></i>Reports & Analytics
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/staff">
                                <i class="fas fa-users me-2"></i>Staff Management
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-10 col-md-9 p-4">
                <!-- Pharmacy Header -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 bg-light">
                            <div class="card-body py-3 px-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fas fa-hospital text-success" style="font-size: 2.5rem;"></i>
                                        </div>
                                        <div>
                                            <h4 class="mb-0 fw-bold">GUARDIAN HEALTH PHARMACY</h4>
                                            <small class="text-muted">Pharmacy Management System</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted"><i class="fas fa-calendar-alt me-1"></i>{{ now()->format('F d, Y') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-1">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>Warning Items
                        </h2>
                        <p class="text-muted mb-0">Medicines expiring this month (8-30 days remaining)</p>
                    </div>
                    <a href="/reports" class="btn btn-outline-dark">
                        <i class="fas fa-arrow-left me-2"></i>Back to Reports
                    </a>
                </div>

                @if(count($items) > 0)
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Medicine Name</th>
                                        <th>Batch No.</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Unit Price (UGX)</th>
                                        <th>Total Value (UGX)</th>
                                        <th>Expiry Date</th>
                                        <th>Days Remaining</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($items as $item)
                                        @php
                                            $daysRemaining = \Carbon\Carbon::parse($item->expiry_date)->diffInDays(\Carbon\Carbon::now(), false);
                                            $totalValue = $item->quantity * $item->unit_price;
                                        @endphp
                                        <tr class="border-bottom">
                                            <td class="fw-semibold">{{ $item->name ?? 'N/A' }}</td>
                                            <td>{{ $item->batch_number ?? 'N/A' }}</td>
                                            <td>{{ $item->type ?? 'Uncategorized' }}</td>
                                            <td><span class="badge bg-info">{{ $item->quantity }}</span></td>
                                            <td>{{ number_format($item->unit_price, 2) }}</td>
                                            <td class="fw-semibold">{{ number_format($totalValue, 2) }}</td>
                                            <td>
                                                <span class="text-warning fw-semibold">
                                                    {{ \Carbon\Carbon::parse($item->expiry_date)->format('Y-m-d') }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($daysRemaining <= 0)
                                                    <span class="badge bg-danger">Expired</span>
                                                @elseif($daysRemaining <= 7)
                                                    <span class="badge bg-danger">{{ $daysRemaining }} days</span>
                                                @elseif($daysRemaining <= 15)
                                                    <span class="badge bg-warning">{{ $daysRemaining }} days</span>
                                                @else
                                                    <span class="badge bg-info">{{ $daysRemaining }} days</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="/inventory" class="btn btn-sm btn-outline-primary" title="View in Inventory">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">
                                                <i class="fas fa-check-circle text-success fs-1 mb-2"></i>
                                                <br>No warning items at this time
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-muted text-sm">
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>Total Warning Items:</strong> {{ count($items) }} | <strong>Total Value At Risk:</strong> UGX {{ number_format($items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}
                    </p>
                </div>
                @else
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Excellent!</strong> No medicines expiring later this month (after 7 days). Your inventory is well managed.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
