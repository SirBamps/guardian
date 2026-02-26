<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.8">
    <title>Reports & Analytics - Guardian Health Pharmacy</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom CSS -->
    <link href="css/admin.css" rel="stylesheet">
    <link href="css/reports.css" rel="stylesheet">
    <link href="css/global-scale.css" rel="stylesheet">
    
    <style>
        .date-filter-section {
            display: flex;
            align-items: flex-end;
            gap: 15px;
            flex-wrap: wrap;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .date-filter-section .form-group {
            margin-bottom: 0;
            flex: 1;
            min-width: 160px;
        }
        
        .date-filter-section .form-group label {
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            color: #333;
        }
        
        .date-filter-section .form-control {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 10px 12px;
            font-size: 0.95rem;
            background-color: white;
        }
        
        .date-filter-section .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
            outline: none;
        }
        
        .date-filter-section .btn {
            padding: 10px 25px;
            font-size: 0.95rem;
            font-weight: 500;
        }
        
        .date-separator {
            align-self: flex-end;
            margin-bottom: 2px;
            color: #999;
            font-weight: bold;
        }
    </style>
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
                    <i class="fas fa-chart-bar text-gold"></i>
                </div>
                <span class="fw-bold">GUARDIAN HEALTH PHARMACY</span>
                <small class="ms-2 text-light opacity-75">| REPORTS & ANALYTICS</small>
            </a>

            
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
                            <a class="nav-link" href="/alerts">
                                <i class="fas fa-bell me-2"></i>The Alerts Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="/reports">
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
                                                <small class="text-muted">Pharmacy Management System - Reports & Analytics</small>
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

                    <!-- Page Header -->
                    <div class="reports-header">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <h2 class="h3 text-dark mb-1">
                                    <i class="fas fa-chart-bar text-primary me-2"></i>Reports & Analytics
                                </h2>
                                <p class="text-muted mb-0">Comprehensive insights and performance metrics</p>
                            </div>
                        </div>
                        
                        <!-- Date Filter Section -->
                        <div class="date-filter-section mt-3">
                            <div class="form-group">
                                <label for="fromDate"><i class="fas fa-calendar-alt me-1"></i>From Date:</label>
                                <input type="date" id="fromDate" class="form-control" value="{{ request('fromDate') ?? now()->startOfMonth()->format('Y-m-d') }}">
                            </div>
                            
                            <div class="date-separator">→</div>
                            
                            <div class="form-group">
                                <label for="toDate"><i class="fas fa-calendar-alt me-1"></i>To Date:</label>
                                <input type="date" id="toDate" class="form-control" value="{{ request('toDate') ?? now()->format('Y-m-d') }}">
                            </div>
                            
                            <button class="btn btn-primary" onclick="applyDateFilter()">
                                <i class="fas fa-search me-2"></i>Generate Reports
                            </button>
                        </div>
                        
                        <!-- Active Date Range Display -->
                        @php
                            $fromDate = request('fromDate') ? \Carbon\Carbon::createFromFormat('Y-m-d', request('fromDate')) : now()->startOfMonth();
                            $toDate = request('toDate') ? \Carbon\Carbon::createFromFormat('Y-m-d', request('toDate')) : now();
                        @endphp
                        <div class="alert alert-info mt-3" style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-info-circle"></i>
                            <strong>Report Period:</strong> {{ $fromDate->format('M d, Y') }} to {{ $toDate->format('M d, Y') }}
                            <small class="ms-auto text-muted">({{ $fromDate->diffInDays($toDate) + 1 }} days)</small>
                        </div>
                    </div>

                    <!-- Key Metrics -->
                    <div class="key-metrics">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="metric-card revenue">
                                    <div class="metric-icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <div class="metric-content">
                                        <div class="metric-value">UGX {{ $stats['total_stock_value'] }}</div>
                                        <div class="metric-label">Total Stock Value</div>
                                        <div class="metric-change">
                                            <i class="fas fa-warehouse text-info me-1"></i> {{ $stats['active_stock'] }} items
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="metric-card savings">
                                    <div class="metric-icon">
                                        <i class="fas fa-piggy-bank"></i>
                                    </div>
                                    <div class="metric-content">
                                        <div class="metric-value">UGX {{ $stats['waste_prevented'] }}</div>
                                        <div class="metric-label">Waste Prevented</div>
                                        <div class="metric-change">
                                            <i class="fas fa-check-circle text-success me-1"></i> {{ $stats['resolved_stock'] }} resolved
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="metric-card efficiency">
                                    <div class="metric-icon">
                                        <i class="fas fa-tachometer-alt"></i>
                                    </div>
                                    <div class="metric-content">
                                        <div class="metric-value">{{ $stats['system_efficiency'] }}%</div>
                                        <div class="metric-label">System Efficiency</div>
                                        <div class="metric-change">
                                            <i class="fas fa-arrow-up text-success me-1"></i> {{ $stats['total_medicines'] }} medicines
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="metric-card alerts">
                                    <div class="metric-icon">
                                        <i class="fas fa-exclamation-circle"></i>
                                    </div>
                                    <div class="metric-content">
                                        <div class="metric-value">{{ $stats['critical_alerts'] + $stats['expired_alerts'] }}</div>
                                        <div class="metric-label">Active Alerts</div>
                                        <div class="metric-change">
                                            <i class="fas fa-bell text-warning me-1"></i> {{ $stats['critical_alerts'] }} critical
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="detailed-reports">
                        <div class="row">
                            <!-- Expiry Report -->
                            <div class="col-lg-6 mb-4">
                                <div class="report-card">
                                    <div class="report-header">
                                        <h5>
                                            <i class="fas fa-clock text-warning me-2"></i>
                                            Expiry Report
                                        </h5>
                                        <button class="btn btn-sm btn-warning" onclick="generateExpiryReport()">
                                            <i class="fas fa-file-export me-1"></i>Generate
                                        </button>
                                    </div>
                                    <div class="report-body">
                                        <div class="alert alert-warning" style="font-size: 0.85rem; margin-bottom: 10px; padding: 8px 12px;">
                                            <i class="fas fa-check-circle me-1"></i>
                                            <strong>Filtered for:</strong> {{ $fromDate->format('M d') }} - {{ $toDate->format('M d, Y') }}
                                        </div>
                                        <div class="report-summary">
                                            <div class="summary-item">
                                                <span class="label">Critical Items (≤7 days):</span>
                                                <span class="value text-danger">{{ $stats['critical_alerts'] }}</span>
                                            </div>
                                            <div class="summary-item">
                                                <span class="label">Expiring This Month:</span>
                                                <span class="value text-warning">{{ $stats['expiring_this_month'] }}</span>
                                            </div>
                                            <div class="summary-item">
                                                <span class="label">Expired Items:</span>
                                                <span class="value text-dark">{{ $stats['expired_alerts'] }}</span>
                                            </div>
                                            <div class="summary-item">
                                                <span class="label">Total at Risk:</span>
                                                <span class="value text-primary fw-bold">{{ $stats['critical_alerts'] + $stats['expired_alerts'] }}</span>
                                            </div>
                                        </div>
                                        <div class="report-actions">
                                            <button class="btn btn-outline-danger btn-sm" onclick="generateExpiryReport()">
                                                <i class="fas fa-search me-1"></i>View Details
                                            </button>
                                            <button class="btn btn-outline-primary btn-sm" onclick="downloadReport('expiry')">
                                                <i class="fas fa-download me-1"></i>Download PDF
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <!-- Financial Report -->
                            <div class="col-lg-6 mb-4">
                                <div class="report-card">
                                    <div class="report-header">
                                        <h5>
                                            <i class="fas fa-chart-line text-info me-2"></i>
                                            Financial Impact Report
                                        </h5>
                                        <button class="btn btn-sm btn-info" onclick="generateFinancialReport()">
                                            <i class="fas fa-file-export me-1"></i>Generate
                                        </button>
                                    </div>
                                    <div class="report-body">
                                        <div class="alert alert-info" style="font-size: 0.85rem; margin-bottom: 10px; padding: 8px 12px;">
                                            <i class="fas fa-check-circle me-1"></i>
                                            <strong>Filtered for:</strong> {{ $fromDate->format('M d') }} - {{ $toDate->format('M d, Y') }}
                                        </div>
                                        <div class="financial-metrics">
                                            <div class="metric-row">
                                                <div class="metric">
                                                    <div class="metric-value text-success">UGX {{ $stats['waste_prevented'] }}</div>
                                                    <div class="metric-label">Waste Prevented</div>
                                                </div>
                                                <div class="metric">
                                                    <div class="metric-value text-primary">UGX {{ $stats['total_stock_value'] }}</div>
                                                    <div class="metric-label">Stock Value</div>
                                                </div>
                                            </div>
                                            <div class="metric-row">
                                                <div class="metric">
                                                    <div class="metric-value text-info">{{ $stats['resolved_stock'] }}</div>
                                                    <div class="metric-label">Items Resolved</div>
                                                </div>
                                                <div class="metric">
                                                    <div class="metric-value text-warning">{{ $stats['monthly_disposal'] }}</div>
                                                    <div class="metric-label">Disposed This Month</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="roi-calculation">
                                            <small class="text-muted">
                                                <i class="fas fa-calculator me-1"></i>
                                                System Efficiency: <strong>{{ $stats['system_efficiency'] }}%</strong>
                                            </small>
                                        </div>
                                        <div class="report-actions mt-3">
                                            <button class="btn btn-outline-info btn-sm" onclick="generateFinancialReport()">
                                                <i class="fas fa-search me-1"></i>View Full Report
                                            </button>
                                            <button class="btn btn-outline-primary btn-sm" onclick="downloadReport('financial')">
                                                <i class="fas fa-download me-1"></i>Download PDF
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Stock Report -->
                            <div class="col-lg-6 mb-4">
                                <div class="report-card">
                                    <div class="report-header">
                                        <h5>
                                            <i class="fas fa-boxes text-primary me-2"></i>
                                            Stock Report
                                        </h5>
                                        <button class="btn btn-sm btn-primary" onclick="generateStockReport()">
                                            <i class="fas fa-file-export me-1"></i>Generate
                                        </button>
                                    </div>
                                    <div class="report-body">
                                        <div class="alert alert-primary" style="font-size: 0.85rem; margin-bottom: 10px; padding: 8px 12px;">
                                            <i class="fas fa-check-circle me-1"></i>
                                            <strong>Filtered for:</strong> {{ $fromDate->format('M d') }} - {{ $toDate->format('M d, Y') }}
                                        </div>
                                        <div class="financial-metrics">
                                            <div class="metric-row">
                                                <div class="metric">
                                                    <div class="metric-value text-primary">{{ $stats['active_stock'] }}</div>
                                                    <div class="metric-label">Active Items</div>
                                                </div>
                                                <div class="metric">
                                                    <div class="metric-value text-success">UGX {{ $stats['total_stock_value'] }}</div>
                                                    <div class="metric-label">Total Value</div>
                                                </div>
                                            </div>
                                            <div class="metric-row">
                                                <div class="metric">
                                                    <div class="metric-value text-info">{{ $stats['total_medicines'] }}</div>
                                                    <div class="metric-label">Medicine Types</div>
                                                </div>
                                                <div class="metric">
                                                    <div class="metric-value text-warning">{{ $stats['low_stock'] ?? 0 }}</div>
                                                    <div class="metric-label">Low Stock Items</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="roi-calculation">
                                            <small class="text-muted">
                                                <i class="fas fa-boxes me-1"></i>
                                                Stock Distribution Analyzed
                                            </small>
                                        </div>
                                        <div class="report-actions mt-3">
                                            <button class="btn btn-outline-primary btn-sm" onclick="generateStockReport()">
                                                <i class="fas fa-search me-1"></i>View Full Report
                                            </button>
                                            <button class="btn btn-outline-primary btn-sm" onclick="downloadReport('stock')">
                                                <i class="fas fa-download me-1"></i>Download PDF
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Performance Report -->
                            <div class="col-lg-6 mb-4">
                                <div class="report-card">
                                    <div class="report-header">
                                        <h5>
                                            <i class="fas fa-tachometer-alt text-success me-2"></i>
                                            Performance Report
                                        </h5>
                                        <button class="btn btn-sm btn-success" onclick="generatePerformanceReport()">
                                            <i class="fas fa-file-export me-1"></i>Generate
                                        </button>
                                    </div>
                                    <div class="report-body">
                                        <div class="alert alert-success" style="font-size: 0.85rem; margin-bottom: 10px; padding: 8px 12px;">
                                            <i class="fas fa-check-circle me-1"></i>
                                            <strong>Filtered for:</strong> {{ $fromDate->format('M d') }} - {{ $toDate->format('M d, Y') }}
                                        </div>
                                        <div class="financial-metrics">
                                            <div class="metric-row">
                                                <div class="metric">
                                                    <div class="metric-value text-success">{{ $stats['system_efficiency'] }}%</div>
                                                    <div class="metric-label">Efficiency Rate</div>
                                                </div>
                                                <div class="metric">
                                                    <div class="metric-value text-info">{{ $stats['critical_alerts'] }}</div>
                                                    <div class="metric-label">Critical Alerts</div>
                                                </div>
                                            </div>
                                            <div class="metric-row">
                                                <div class="metric">
                                                    <div class="metric-value text-warning">{{ $stats['expired_alerts'] }}</div>
                                                    <div class="metric-label">Expired Items</div>
                                                </div>
                                                <div class="metric">
                                                    <div class="metric-value text-primary">{{ $stats['resolved_stock'] }}</div>
                                                    <div class="metric-label">Items Resolved</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="roi-calculation">
                                            <small class="text-muted">
                                                <i class="fas fa-chart-pie me-1"></i>
                                                Response Performance Tracked
                                            </small>
                                        </div>
                                        <div class="report-actions mt-3">
                                            <button class="btn btn-outline-success btn-sm" onclick="generatePerformanceReport()">
                                                <i class="fas fa-search me-1"></i>View Full Report
                                            </button>
                                            <button class="btn btn-outline-primary btn-sm" onclick="downloadReport('performance')">
                                                <i class="fas fa-download me-1"></i>Download PDF
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Resolution History -->
                            <div class="col-lg-6 mb-4">
                                <div class="report-card">
                                    <div class="report-header">
                                        <h5>
                                            <i class="fas fa-check-circle text-dark me-2"></i>
                                            Resolution History
                                        </h5>
                                        <button class="btn btn-sm btn-dark" onclick="generateResolutionReport()">
                                            <i class="fas fa-file-export me-1"></i>Generate
                                        </button>
                                    </div>
                                    <div class="report-body">
                                        <div class="alert alert-secondary" style="font-size: 0.85rem; margin-bottom: 10px; padding: 8px 12px;">
                                            <i class="fas fa-check-circle me-1"></i>
                                            <strong>Filtered for:</strong> {{ $fromDate->format('M d') }} - {{ $toDate->format('M d, Y') }}
                                        </div>
                                        <div class="financial-metrics">
                                            <div class="metric-row">
                                                <div class="metric">
                                                    <div class="metric-value text-success">{{ $stats['resolved_stock'] }}</div>
                                                    <div class="metric-label">Total Resolved</div>
                                                </div>
                                                <div class="metric">
                                                    <div class="metric-value text-primary">UGX {{ $stats['waste_prevented'] }}</div>
                                                    <div class="metric-label">Value Recovered</div>
                                                </div>
                                            </div>
                                            <div class="metric-row">
                                                <div class="metric">
                                                    <div class="metric-value text-info">{{ $stats['monthly_disposal'] }}</div>
                                                    <div class="metric-label">Disposed Items</div>
                                                </div>
                                                <div class="metric">
                                                    <div class="metric-value text-warning">{{ $stats['critical_alerts'] + $stats['expired_alerts'] }}</div>
                                                    <div class="metric-label">Still Pending</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="roi-calculation">
                                            <small class="text-muted">
                                                <i class="fas fa-history me-1"></i>
                                                Resolution Timeline Tracked
                                            </small>
                                        </div>
                                        <div class="report-actions mt-3">
                                            <button class="btn btn-outline-secondary btn-sm" onclick="generateResolutionReport()">
                                                <i class="fas fa-search me-1"></i>View Full Report
                                            </button>
                                            <button class="btn btn-outline-primary btn-sm" onclick="downloadReport('resolution')">
                                                <i class="fas fa-download me-1"></i>Download PDF
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                    <div class="quick-actions">
                        <div class="row">
                            <div class="col-12">
                                <div class="actions-card">
                                    <h5 class="mb-3">Quick Report Actions</h5>
                                    <div class="actions-grid">

                                        <button class="action-btn" onclick="generateStockReport()">
                                            <i class="fas fa-boxes"></i>
                                            <span>Stock Report</span>
                                        </button>
                                        <button class="action-btn" onclick="generateExpiryReport()">
                                            <i class="fas fa-clock"></i>
                                            <span>Expiry Report</span>
                                        </button>
                                        <button class="action-btn" onclick="generateFinancialReport()">
                                            <i class="fas fa-chart-line"></i>
                                            <span>Financial Report</span>
                                        </button>
                                        <button class="action-btn" onclick="generatePerformanceReport()">
                                            <i class="fas fa-tachometer-alt"></i>
                                            <span>Performance Report</span>
                                        </button>
                                        <button class="action-btn" onclick="generateResolutionReport()">
                                            <i class="fas fa-check-circle"></i>
                                            <span>Resolution History</span>
                                        </button>
                                        <button class="action-btn" onclick="exportAllReports()">
                                            <i class="fas fa-file-archive"></i>
                                            <span>Export All</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Report Modal -->
    <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-hospital text-success me-2" style="font-size: 1.5rem;"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">GUARDIAN HEALTH PHARMACY</h6>
                                <small class="text-muted">Report Generation System</small>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center" style="padding: 2rem;">
                    <i class="fas fa-file-pdf fa-4x text-primary mb-3"></i>
                    <h4 id="reportTitle">Report Ready</h4>
                    <p class="text-muted" id="reportMessage">Your report has been generated successfully.</p>
                    <div class="report-preview mt-3">
                        <div class="preview-placeholder">
                            <i class="fas fa-chart-bar fa-2x text-muted"></i>
                            <p class="mt-2">Report Preview</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="downloadReport()">
                        <i class="fas fa-download me-1"></i>Download PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/api.js"></script>
    <script src="js/reports.js"></script>
</body>
</html>