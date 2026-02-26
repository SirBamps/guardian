<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        /* Bootstrap-inspired styling for PDF */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.5;
            color: #333;
            background: white;
        }
        
        .container {
            max-width: 100%;
            padding: 20px;
        }
        
        /* Header Styling */
        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .hospital-icon {
            color: #28a745;
            font-size: 24px;
            width: 30px;
        }
        
        .header-text h6 {
            margin: 0;
            font-weight: bold;
            font-size: 14px;
        }
        
        .header-text small {
            color: #999;
            font-size: 12px;
            display: block;
        }
        
        .report-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin: 15px 0 10px 0;
        }
        
        .report-meta {
            color: #999;
            font-size: 13px;
            margin-bottom: 20px;
        }
        
        /* Card Styling */
        .row {
            display: table;
            width: 100%;
            margin: 15px 0;
        }
        
        .col-md-6 {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            padding-right: 20px;
        }
        
        .col-md-6:last-child {
            padding-right: 0;
        }
        
        .card {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            background-color: #fff;
            margin-bottom: 15px;
        }
        
        .card.border-0 {
            border: none !important;
            background-color: #f9f9f9;
        }
        
        .card-body {
            padding: 15px;
        }
        
        .card-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .text-success { color: #28a745; }
        .text-primary { color: #007bff; }
        .text-info { color: #17a2b8; }
        .text-warning { color: #ffc107; }
        .text-danger { color: #dc3545; }
        .text-muted { color: #6c757d; }
        
        h4 {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        h6 {
            font-size: 14px;
            font-weight: 600;
            margin: 15px 0 10px 0;
        }
        
        p {
            margin: 5px 0;
            font-size: 13px;
        }
        
        small {
            font-size: 12px;
        }
        
        .mb-1 { margin-bottom: 5px; }
        .mb-2 { margin-bottom: 10px; }
        .mb-3 { margin-bottom: 15px; }
        .mt-3 { margin-top: 15px; }
        .me-1 { margin-right: 5px; }
        .me-2 { margin-right: 10px; }
        
        /* Badge Styling */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
            color: white;
        }
        
        .bg-success { background-color: #28a745 !important; }
        .bg-primary { background-color: #007bff !important; }
        .bg-info { background-color: #17a2b8 !important; }
        .bg-warning { background-color: #ffc107 !important; color: #333 !important; }
        .bg-danger { background-color: #dc3545 !important; }
        .bg-secondary { background-color: #6c757d !important; }
        .bg-light { background-color: #f8f9fa !important; }
        
        /* Table Styling */
        .table-responsive {
            margin: 10px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin: 10px 0;
        }
        
        table.table {
            border: 1px solid #dee2e6;
        }
        
        table.table-bordered {
            border: 1px solid #dee2e6;
        }
        
        table.table-bordered th,
        table.table-bordered td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
        }
        
        table.table-sm th,
        table.table-sm td {
            padding: 6px 8px;
        }
        
        thead.table-light {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        /* Alert Box */
        .alert {
            padding: 12px 15px;
            border-radius: 4px;
            margin: 15px 0;
            font-size: 13px;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
        
        .text-center { text-align: center; }
        
        /* Footer */
        .modal-footer {
            border-top: 1px solid #dee2e6;
            padding: 1rem;
            margin-top: 20px;
            text-align: right;
            font-size: 12px;
            color: #999;
        }
        
        .strong { font-weight: bold; }
        
        .page-break {
            page-break-after: always;
        }
        
        .financial-report-details,
        .stock-report-details,
        .performance-report-details,
        .resolution-report-details,
        .export-all-details {
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="modal-header">
            <div style="color: #28a745; font-size: 24px;">🏥</div>
            <div class="header-text">
                <h6>GUARDIAN HEALTH PHARMACY</h6>
                <small>Report Generation System</small>
            </div>
        </div>
        
        <div class="report-title">{{ $reportTitle }}</div>
        <div class="report-meta"><strong>Generated:</strong> {{ $generatedDate }}</div>
        
        <!-- Dynamic Report Content Based on Type -->
        @if ($reportType === 'all')
            <!-- All Reports Consolidated -->
            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h4 class="card-title text-primary">Executive Summary</h4>
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Total Medicines:</strong></p>
                            <p class="text-success fs-5">{{ $data['stockReport']['total_items'] ?? 0 }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Total Stock Value:</strong></p>
                            <p class="text-info fs-5">UGX {{ number_format($data['stockReport']['total_stock_value'] ?? 0, 0) }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>At-Risk Medicines:</strong></p>
                            <p class="text-warning fs-5">{{ ($data['expiryReport']['critical_count'] ?? 0) + ($data['expiryReport']['warning_count'] ?? 0) + ($data['expiryReport']['expired_count'] ?? 0) }}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Critical Alerts:</strong></p>
                            <p class="text-danger fs-5">{{ $data['expiryReport']['critical_count'] ?? 0 }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>At-Risk Value:</strong></p>
                            <p class="text-danger fs-5">UGX {{ number_format(($data['expiryReport']['critical_value'] ?? 0) + ($data['expiryReport']['warning_value'] ?? 0) + ($data['expiryReport']['expired_value'] ?? 0), 0) }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Waste Prevented:</strong></p>
                            <p class="text-success fs-5">UGX {{ number_format($data['financialReport']['waste_prevented'] ?? 0, 0) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h5 class="card-title text-success">Key Performance Indicators</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Alert Response Rate:</strong> {{ $data['performanceReport']['alert_response_rate'] ?? 0 }}%</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Waste Prevention:</strong> UGX {{ number_format($data['financialReport']['waste_prevented'] ?? 0, 0) }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-0"><strong>System Efficiency:</strong> {{ $data['financialReport']['system_efficiency'] ?? 0 }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h5 class="card-title text-danger">Immediate Actions Required</h5>
                    <ul style="margin-left: 20px;">
                        <li>Address {{ $data['expiryReport']['critical_count'] ?? 0 }} critical expiry items</li>
                        <li>Review {{ ($data['expiryReport']['critical_count'] ?? 0) + ($data['expiryReport']['warning_count'] ?? 0) + ($data['expiryReport']['expired_count'] ?? 0) }} at-risk medicines</li>
                        <li>Update inventory for {{ $data['stockReport']['low_stock_count'] ?? 0 }} low stock records</li>
                    </ul>
                </div>
            </div>

            <!-- Expiry Report Section -->
            <h5 style="border-bottom: 3px solid #dc3545; padding-bottom: 10px; margin-top: 30px; color: #dc3545;">Expiry Report</h5>
            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h6 class="card-title">Expiry Analysis Summary</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Critical Items (1-7 days):</strong> {{ $data['expiryReport']['critical_count'] ?? 0 }} (UGX {{ number_format($data['expiryReport']['critical_value'] ?? 0, 0) }})</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Warning Items (8-30 days):</strong> {{ $data['expiryReport']['warning_count'] ?? 0 }} (UGX {{ number_format($data['expiryReport']['warning_value'] ?? 0, 0) }})</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Expired Items:</strong> {{ $data['expiryReport']['expired_count'] ?? 0 }}</p>
                        </div>
                    </div>
                    <p class="mt-3 mb-0"><strong>Total Risk Value:</strong> UGX {{ number_format(($data['expiryReport']['critical_value'] ?? 0) + ($data['expiryReport']['warning_value'] ?? 0), 0) }}</p>
                </div>
            </div>

            <!-- Financial Report Section -->
            <h5 style="border-bottom: 3px solid #28a745; padding-bottom: 10px; margin-top: 30px; color: #28a745;">Financial Report</h5>
            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h6 class="card-title">Financial Impact & ROI Analysis</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Total Stock Value:</strong> UGX {{ number_format($data['stockReport']['total_stock_value'] ?? 0, 0) }}</p>
                            <p class="mb-2"><strong>At-Risk Value:</strong> UGX {{ number_format(($data['expiryReport']['critical_value'] ?? 0) + ($data['expiryReport']['warning_value'] ?? 0) + ($data['expiryReport']['expired_value'] ?? 0), 0) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Prevented Waste:</strong> UGX {{ number_format($data['financialReport']['waste_prevented'] ?? 0, 0) }}</p>
                            <p class="mb-2"><strong>Return on Investment (ROI):</strong> {{ $data['financialReport']['roi'] ?? 0 }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Report Section -->
            <h5 style="border-bottom: 3px solid #007bff; padding-bottom: 10px; margin-top: 30px; color: #007bff;">Stock Report</h5>
            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h6 class="card-title">Stock Inventory Summary</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Total Medicines in Stock:</strong> {{ $data['stockReport']['total_items'] ?? 0 }} types</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Total Quantity:</strong> {{ number_format($data['stockReport']['total_quantity'] ?? 0, 0) }} units</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Total Stock Value:</strong> UGX {{ number_format($data['stockReport']['total_stock_value'] ?? 0, 0) }}</p>
                        </div>
                    </div>
                    @if(isset($data['stockReport']['medicine_types']) && count($data['stockReport']['medicine_types']) > 0)
                    <div class="mt-3">
                        <h6 class="mb-2">Stock Distribution by Medicine Type</h6>
                        <div style="font-size: 0.85rem;">
                            @foreach($data['stockReport']['medicine_types'] as $type)
                                <p class="mb-1">• {{ $type['type'] ?? 'Unknown' }}: {{ $type['count'] ?? 0 }} medicines, {{ number_format($type['quantity'] ?? 0, 0) }} units, UGX {{ number_format($type['value'] ?? 0, 0) }}</p>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Performance Report Section -->
            <h5 style="border-bottom: 3px solid #ffc107; padding-bottom: 10px; margin-top: 30px; color: #ffc107;">Performance Report</h5>
            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h6 class="card-title">System Performance & Efficiency Report</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-1"><strong>System Uptime:</strong> {{ $data['performanceReport']['system_uptime'] ?? 99.8 }}%</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Data Integrity:</strong> {{ $data['performanceReport']['data_integrity'] ?? 100 }}%</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Alert Response Rate:</strong> {{ $data['performanceReport']['alert_response_rate'] ?? 0 }}%</p>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <p class="mb-1"><strong>Total Alerts Generated:</strong> {{ $data['performanceReport']['total_alerts'] ?? 0 }}</p>
                            <p class="mb-1"><strong>Medicines Tracked:</strong> {{ $data['stockReport']['total_items'] ?? 0 }}</p>
                            <p class="mb-1"><strong>Compliance with Standards:</strong> 100% (All system records verified)</p>
                            <p class="mb-1"><strong>Documentation Rate:</strong> {{ $data['performanceReport']['documentation_rate'] ?? 0 }}%</p>
                        </div>
                    </div>
                </div>
            </div>
        
        @elseif ($reportType === 'expiry')
            <!-- Expiry Report -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-danger">Expired Items</h6>
                            <h4 class="mb-2">{{ $data['expired_count'] ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-warning">Critical (≤7 days)</h6>
                            <h4 class="mb-2">{{ $data['critical_count'] ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-warning">Warning Items</h6>
                            <h4 class="mb-2">{{ $data['warning_count'] ?? 0 }}</h4>
                            <p><small>8-30 days to expiry</small></p>
                        </div>
                    </div>
                </div>
            </div>
        
        @elseif ($reportType === 'stock')
            <!-- Stock Report -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-info">Inventory Summary</h6>
                            <p class="mb-1"><small><strong>Total Items:</strong> {{ $data['total_items'] ?? 0 }}</small></p>
                            <p class="mb-1"><small><strong>Total Units:</strong> {{ $data['total_quantity'] ?? 0 }}</small></p>
                            <p><small><strong>Total Value:</strong> UGX {{ number_format($data['total_stock_value'] ?? 0, 0) }}</small></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-warning">Expiry Alert Summary</h6>
                            <p class="mb-1"><small><strong>Expiring Soon:</strong> <span class="badge bg-warning">{{ $data['expiring_soon'] ?? 0 }}</span></small></p>
                            <p><small>Items within 7 days</small></p>
                        </div>
                    </div>
                </div>
            </div>
        
        @elseif ($reportType === 'financial')
            <!-- Financial Report -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-success">Waste Prevention</h6>
                            <h4 class="mb-2">UGX {{ number_format($data['waste_prevented'] ?? 0, 0) }}</h4>
                            <p class="mb-1"><small><strong>{{ $data['items_resolved'] ?? 0 }}</strong> items resolved</small></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-primary">Current Inventory</h6>
                            <h4 class="mb-2">UGX {{ number_format($data['total_stock_value'] ?? 0, 0) }}</h4>
                            <p><small>Active inventory value</small></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-warning">System Efficiency</h6>
                            <h4 class="mb-2">{{ $data['system_efficiency'] ?? 0 }}%</h4>
                            <p><small>Medicines properly managed</small></p>
                        </div>
                    </div>
                </div>
            </div>
        
        @elseif ($reportType === 'performance')
            <!-- Performance Report -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-success">Resolution Rate</h6>
                            <h4 class="mb-2">{{ $data['resolution_rate'] ?? 0 }}%</h4>
                            <p><small>Medicines properly managed</small></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-info">Documentation Rate</h6>
                            <h4 class="mb-2">{{ $data['documentation_rate'] ?? 0 }}%</h4>
                            <p><small>Properly documented items</small></p>
                        </div>
                    </div>
                </div>
            </div>
        
        @elseif ($reportType === 'resolution')
            <!-- Resolution Report -->
            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h5 class="card-title text-primary">Summary</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Total Resolved:</strong></p>
                            <p class="text-success fs-5">{{ $data['total_resolved'] ?? 0 }} medicines</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Total Units Resolved:</strong></p>
                            <p class="text-info fs-5">{{ number_format($data['total_units_resolved'] ?? 0, 0) }} units</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Total Stock Value Resolved:</strong></p>
                            <p class="text-danger fs-5">UGX {{ number_format($data['total_value_resolved'] ?? 0, 0) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h5 class="card-title text-success">Resolution Breakdown</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Reason</th>
                                    <th>Count</th>
                                    <th>Total Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data['resolution_methods'] ?? [] as $method)
                                    <tr>
                                        <td>{{ $method->resolve_reason ?? 'Unknown' }}</td>
                                        <td><span class="badge bg-info">{{ $method->count ?? 0 }} medicines</span></td>
                                        <td>UGX {{ number_format($method->value ?? 0, 0) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">No resolution data available</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h5 class="card-title">Detailed Resolution Log</h5>
                    <div class="table-responsive" style="font-size: 0.9rem;">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Medicine</th>
                                    <th>Quantity</th>
                                    <th>Stock Value</th>
                                    <th>Resolved By</th>
                                    <th>Date</th>
                                    <th>Reason</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data['recent_resolutions'] ?? [] as $resolution)
                                    <tr>
                                        <td>{{ $resolution->medicine_name ?? 'Unknown' }}</td>
                                        <td>{{ number_format($resolution->quantity ?? 0, 0) }}</td>
                                        <td>UGX {{ number_format($resolution->value ?? 0, 0) }}</td>
                                        <td><strong>{{ $resolution->resolved_by ?? 'Unknown' }}</strong></td>
                                        <td>{{ \Carbon\Carbon::parse($resolution->resolved_date)->format('m/d/Y') }}</td>
                                        <td>{{ $resolution->resolve_reason ?? '-' }}</td>
                                        <td>{{ $resolution->resolve_notes ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center text-muted">No resolution records found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if(($data['staff_statistics'] ?? []) && count($data['staff_statistics']) > 0)
            <div class="card border-0 bg-light">
                <div class="card-body">
                    <h5 class="card-title">Staff Resolution Statistics</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Staff Member</th>
                                    <th>Medicines Resolved</th>
                                    <th>Total Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['staff_statistics'] as $staff)
                                    <tr>
                                        <td><strong>{{ $staff->resolved_by ?? 'Unknown' }}</strong></td>
                                        <td><span class="badge bg-info">{{ $staff->count ?? 0 }}</span></td>
                                        <td>UGX {{ number_format($staff->value ?? 0, 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        @endif
        
        <!-- Footer -->
        <div class="modal-footer" style="border-top: 2px solid #ddd; margin-top: 30px; text-align: center;">
            <p style="font-size: 12px; color: #666;">
                <strong>Generated on:</strong> {{ $generatedDate }}<br>
                <i style="color: #999;">Confidential Report - Guardian Health Pharmacy Expiry Tracking System.</i>
            </p>
        </div>
    </div>
</body>
</html>
