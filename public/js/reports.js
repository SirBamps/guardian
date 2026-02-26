/**
 * Reports & Analytics JavaScript
 * Handles report generation and data visualization
 */

// Global variable to track the current report type being displayed
let currentReportType = 'all';

// Store current date range
let currentDateRange = {
    fromDate: null,
    toDate: null
};

document.addEventListener('DOMContentLoaded', function() {
    setupReportListeners();
    initializeDateInputs();
});

/**
 * Initialize date inputs with values
 */
function initializeDateInputs() {
    const fromDateInput = document.getElementById('fromDate');
    const toDateInput = document.getElementById('toDate');
    
    if (fromDateInput && fromDateInput.value) {
        currentDateRange.fromDate = fromDateInput.value;
    }
    if (toDateInput && toDateInput.value) {
        currentDateRange.toDate = toDateInput.value;
    }
    
    // Add enter key listener to date inputs
    if (fromDateInput) {
        fromDateInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyDateFilter();
            }
        });
    }
    
    if (toDateInput) {
        toDateInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyDateFilter();
            }
        });
    }
}

/**
 * Apply date filter and reload page
 */
function applyDateFilter() {
    const fromDate = document.getElementById('fromDate').value;
    const toDate = document.getElementById('toDate').value;
    
    // Validate dates
    if (!fromDate || !toDate) {
        alert('Please select both from and to dates');
        return;
    }
    
    if (new Date(fromDate) > new Date(toDate)) {
        alert('From date cannot be later than To date');
        return;
    }
    
    currentDateRange.fromDate = fromDate;
    currentDateRange.toDate = toDate;
    
    // Build URL with date parameters
    const url = `/reports?fromDate=${fromDate}&toDate=${toDate}`;
    window.location.href = url;
}

/**
 * Format URL with date parameters
 */
function getDateFilteredUrl(baseUrl) {
    const fromDateInput = document.getElementById('fromDate');
    const toDateInput = document.getElementById('toDate');
    
    const params = new URLSearchParams();
    
    if (fromDateInput && fromDateInput.value) {
        params.append('fromDate', fromDateInput.value);
    }
    if (toDateInput && toDateInput.value) {
        params.append('toDate', toDateInput.value);
    }
    
    const separator = baseUrl.includes('?') ? '&' : '?';
    return baseUrl + (params.toString() ? separator + params.toString() : '');
}

/**
 * Setup report event listeners
 */
function setupReportListeners() {
    // Event listeners can be added here
}

/**
 * Generate Expiry Report
 */
function generateExpiryReport() {
    // Show loading state
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating...';

    // Build URL with date parameters
    const url = getDateFilteredUrl('/reports/expiry/generate');

    // Fetch the expiry report data
    fetch(url)
        .then(response => response.json())
        .then(data => {
            // Set current report type for PDF download
            currentReportType = 'expiry';
            
            // Populate modal with report data
            document.getElementById('reportTitle').textContent = 'Expiry Report Generated';
            document.getElementById('reportMessage').innerHTML = `
                <p><strong>Report Generated:</strong> ${data.generated_at}</p>
                <p><strong>Critical Items (≤7 days):</strong> ${data.critical.length}</p>
                <p><strong>Warning Items (This Month):</strong> ${data.expiring_this_month.length}</p>
                <p><strong>Expired Items:</strong> ${data.expired.length}</p>
                <hr>
                <p><strong>Total At Risk:</strong> ${data.total_at_risk_count} items</p>
                <p><strong>Total Value At Risk:</strong> UGX ${formatCurrency(data.total_at_risk_value)}</p>
            `;

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('reportModal'));
            modal.show();

            // Reset button
            btn.disabled = false;
            btn.innerHTML = originalText;
        })
        .catch(error => {
            console.error('Error generating report:', error);
            alert('Error generating report. Please try again.');
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
}

/**
 * View Critical Items
 */
function viewCriticalItems() {
    window.location.href = '/reports/critical/items';
}

/**
 * View Warning Items
 */
function viewWarningItems() {
    window.location.href = '/reports/warning/items';
}

/**
 * Generate Financial Report
 */
function generateFinancialReport() {
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating...';

    // Build URL with date parameters
    const url = getDateFilteredUrl('/reports/financial/generate');

    // Fetch the financial report data
    fetch(url)
        .then(response => response.json())
        .then(data => {
            // Build waste breakdown table
            let wasteBreakdownHtml = '';
            if (data.waste_breakdown && data.waste_breakdown.length > 0) {
                data.waste_breakdown.forEach(item => {
                    wasteBreakdownHtml += `
                        <tr>
                            <td>${item.resolve_reason || 'Unknown'}</td>
                            <td><span class="badge bg-info">${item.count}</span></td>
                            <td>UGX ${formatCurrency(item.value)}</td>
                        </tr>
                    `;
                });
            } else {
                wasteBreakdownHtml = '<tr><td colspan="3" class="text-center text-muted">No waste records</td></tr>';
            }

            // Populate modal with report data
            document.getElementById('reportTitle').textContent = 'Financial Impact Report';
            document.getElementById('reportMessage').innerHTML = `
                <div class="financial-report-details">
                    <p class="text-muted"><i class="fas fa-calendar-alt me-1"></i><small>Report Generated: ${data.generated_at}</small></p>
                    
                    <div class="row mt-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-success">Waste Prevention</h6>
                                    <h4 class="mb-2">UGX ${formatCurrency(data.waste_prevented)}</h4>
                                    <p class="mb-1"><small><strong>${data.items_resolved}</strong> items resolved</small></p>
                                    <p class="mb-0"><small>Avg: UGX ${formatCurrency(data.avg_value_per_item)} per item</small></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-primary">Current Inventory</h6>
                                    <h4 class="mb-2">UGX ${formatCurrency(data.total_stock_value)}</h4>
                                    <p class="mb-1"><small><strong>${data.total_stock_count}</strong> items in stock</small></p>
                                    <p class="mb-0"><small>Active inventory value</small></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-info">This Month Activity</h6>
                                    <p class="mb-1"><small><strong>Resolved:</strong> ${data.items_resolved_this_month} items (UGX ${formatCurrency(data.value_resolved_this_month)})</small></p>
                                    <p class="mb-0"><small><strong>Received:</strong> ${data.items_received_this_month} items (UGX ${formatCurrency(data.value_received_this_month)})</small></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-warning">Performance Metrics</h6>
                                    <p class="mb-1"><small><strong>System Efficiency:</strong> ${data.system_efficiency}%</small></p>
                                    <p class="mb-0"><small><strong>Waste Prevention ROI:</strong> ${data.roi}%</small></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h6>Waste Breakdown by Category</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Category</th>
                                        <th>Count</th>
                                        <th>Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${wasteBreakdownHtml}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <p class="text-muted mt-3"><small><i class="fas fa-info-circle me-1"></i>All values are calculated from current database records. Report includes all properly tracked items.</small></p>
                </div>
            `;

            // Set current report type for PDF download
            currentReportType = 'financial';
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('reportModal'));
            modal.show();

            // Reset button
            btn.disabled = false;
            btn.innerHTML = originalText;
        })
        .catch(error => {
            console.error('Error generating financial report:', error);
            alert('Error generating financial report. Please try again.');
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
}

/**
 * Download Report as PDF
 */
function downloadReport() {
    const downloadBtn = event.target.closest('button');
    const originalText = downloadBtn.innerHTML;
    downloadBtn.disabled = true;
    downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating PDF...';

    // Create a hidden form to trigger the download
    const form = document.createElement('form');
    form.method = 'GET';
    form.action = getDateFilteredUrl('/reports/download-pdf');
    
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'type';
    input.value = currentReportType;
    
    form.appendChild(input);
    document.body.appendChild(form);
    
    // Submit form after a short delay to ensure button text updates
    setTimeout(() => {
        form.submit();
        document.body.removeChild(form);
        
        // Reset button after submission
        setTimeout(() => {
            downloadBtn.disabled = false;
            downloadBtn.innerHTML = originalText;
        }, 1000);
    }, 100);
}

/**
 * Generate Stock Report
 */
function generateStockReport() {
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating...';

    const url = getDateFilteredUrl('/reports/stock/generate');
    fetch(url)
        .then(response => response.json())
        .then(data => {
            let categoryTableHtml = '';
            if (data.stock_by_category && data.stock_by_category.length > 0) {
                data.stock_by_category.forEach(cat => {
                    categoryTableHtml += `
                        <tr>
                            <td>${cat.type || 'Uncategorized'}</td>
                            <td><span class="badge bg-info">${cat.count}</span></td>
                            <td><span class="badge bg-secondary">${cat.quantity}</span></td>
                            <td>UGX ${formatCurrency(cat.value)}</td>
                        </tr>
                    `;
                });
            }

            let lowStockHtml = '';
            if (data.low_stock_items && data.low_stock_items.length > 0) {
                data.low_stock_items.forEach(item => {
                    lowStockHtml += `
                        <tr>
                            <td>${item.medicine_name}</td>
                            <td><span class="badge bg-danger">${item.quantity}</span></td>
                            <td>UGX ${formatCurrency(item.value)}</td>
                        </tr>
                    `;
                });
            } else {
                lowStockHtml = '<tr><td colspan="3" class="text-center text-muted">No low stock items</td></tr>';
            }

            // Set current report type for PDF download
            currentReportType = 'stock';
            
            document.getElementById('reportTitle').textContent = 'Stock Report Generated';
            document.getElementById('reportMessage').innerHTML = `
                <div class="stock-report-details">
                    <p class="text-muted"><i class="fas fa-calendar-alt me-1"></i><small>Report Generated: ${data.generated_at}</small></p>
                    
                    <div class="row mt-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-info">Inventory Summary</h6>
                                    <p class="mb-1"><small><strong>Total Items:</strong> ${data.total_stock_count}</small></p>
                                    <p class="mb-1"><small><strong>Total Units:</strong> ${data.total_stock_quantity}</small></p>
                                    <p class="mb-0"><small><strong>Total Value:</strong> UGX ${formatCurrency(data.total_stock_value)}</small></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-warning">Expiry Alert Summary</h6>
                                    <p class="mb-1"><small><strong>Expiring Soon (≤7 days):</strong> ${data.expiring_soon}</small></p>
                                    <p class="mb-1"><small><strong>Expiring This Month:</strong> ${data.expiring_this_month}</small></p>
                                    <p class="mb-0"><small><strong>Already Expired:</strong> ${data.expired_stock}</small></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h6>Stock by Category</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr><th>Category</th><th>Items</th><th>Units</th><th>Value</th></tr>
                                </thead>
                                <tbody>${categoryTableHtml}</tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h6>Low Stock Items (< 5 units)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr><th>Medicine</th><th>Quantity</th><th>Value</th></tr>
                                </thead>
                                <tbody>${lowStockHtml}</tbody>
                            </table>
                        </div>
                    </div>

                    <p class="text-muted mt-3"><small><i class="fas fa-info-circle me-1"></i>Average stock age: ${data.avg_stock_age_days} days</small></p>
                </div>
            `;

            const modal = new bootstrap.Modal(document.getElementById('reportModal'));
            modal.show();

            btn.disabled = false;
            btn.innerHTML = originalText;
        })
        .catch(error => {
            console.error('Error generating stock report:', error);
            alert('Error generating stock report. Please try again.');
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
}

/**
 * Generate Performance Report
 */
function generatePerformanceReport() {
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating...';

    const url = getDateFilteredUrl('/reports/performance/generate');
    fetch(url)
        .then(response => response.json())
        .then(data => {
            let staffTableHtml = '';
            if (data.staff_performance && data.staff_performance.length > 0) {
                data.staff_performance.forEach(staff => {
                    staffTableHtml += `
                        <tr>
                            <td>${staff.resolved_by}</td>
                            <td><span class="badge bg-primary">${staff.count}</span></td>
                            <td>UGX ${formatCurrency(staff.value)}</td>
                        </tr>
                    `;
                });
            } else {
                staffTableHtml = '<tr><td colspan="3" class="text-center text-muted">No data available</td></tr>';
            }

            // Set current report type for PDF download
            currentReportType = 'performance';
            
            document.getElementById('reportTitle').textContent = 'Performance Report Generated';
            document.getElementById('reportMessage').innerHTML = `
                <div class="performance-report-details">
                    <p class="text-muted"><i class="fas fa-calendar-alt me-1"></i><small>Report Generated: ${data.generated_at}</small></p>
                    
                    <div class="row mt-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-success">Overall Performance</h6>
                                    <p class="mb-1"><small><strong>Total Medicines:</strong> ${data.total_medicines}</small></p>
                                    <p class="mb-1"><small><strong>Resolved:</strong> ${data.resolved_medicines}</small></p>
                                    <p class="mb-0"><small><strong>Resolution Rate:</strong> ${data.resolution_rate}%</small></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-info">Quality Metrics</h6>
                                    <p class="mb-1"><small><strong>Documentation Rate:</strong> ${data.documentation_rate}%</small></p>
                                    <p class="mb-0"><small><strong>Avg Resolution Time:</strong> ${data.avg_resolution_time_days} days</small></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h6>Top Performing Staff</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr><th>Staff Member</th><th>Resolutions</th><th>Value Handled</th></tr>
                                </thead>
                                <tbody>${staffTableHtml}</tbody>
                            </table>
                        </div>
                    </div>

                    <p class="text-muted mt-3"><small><i class="fas fa-info-circle me-1"></i>Data includes last 6 months of activity</small></p>
                </div>
            `;

            const modal = new bootstrap.Modal(document.getElementById('reportModal'));
            modal.show();

            btn.disabled = false;
            btn.innerHTML = originalText;
        })
        .catch(error => {
            console.error('Error generating performance report:', error);
            alert('Error generating performance report. Please try again.');
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
}

/**
 * Generate Resolution History Report
 */
function generateResolutionReport() {
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating...';

    const url = getDateFilteredUrl('/reports/resolution/generate');
    fetch(url)
        .then(response => response.json())
        .then(data => {
            let methodsTableHtml = '';
            if (data.resolution_methods && data.resolution_methods.length > 0) {
                data.resolution_methods.forEach(method => {
                    methodsTableHtml += `
                        <tr>
                            <td>${method.resolve_reason}</td>
                            <td><span class="badge bg-info">${method.count}</span></td>
                            <td><span class="badge bg-secondary">${method.quantity}</span></td>
                            <td>UGX ${formatCurrency(method.value)}</td>
                        </tr>
                    `;
                });
            }

            let staffTableHtml = '';
            if (data.staff_statistics && data.staff_statistics.length > 0) {
                data.staff_statistics.forEach(staff => {
                    staffTableHtml += `
                        <tr>
                            <td><strong>${staff.resolved_by || 'Unknown'}</strong></td>
                            <td><span class="badge bg-info">${staff.count}</span></td>
                            <td>UGX ${formatCurrency(staff.value)}</td>
                        </tr>
                    `;
                });
            }

            let recentTableHtml = '';
            if (data.recent_resolutions && data.recent_resolutions.length > 0) {
                data.recent_resolutions.slice(0, 10).forEach(res => {
                    const date = new Date(res.resolved_date).toLocaleDateString();
                    recentTableHtml += `
                        <tr>
                            <td>${res.medicine_name || 'Unknown'}</td>
                            <td><span class="badge bg-info">${res.quantity}</span></td>
                            <td>${res.resolve_reason}</td>
                            <td><strong>${res.resolved_by || 'Unknown'}</strong></td>
                            <td>${date}</td>
                        </tr>
                    `;
                });
            }
            // Set current report type for PDF download
            currentReportType = 'resolution';
                        document.getElementById('reportTitle').textContent = 'Resolution History Report';
            document.getElementById('reportMessage').innerHTML = `
                <div class="resolution-report-details">
                    <p class="text-muted"><i class="fas fa-calendar-alt me-1"></i><small>Report Generated: ${data.generated_at}</small></p>
                    
                    <div class="row mt-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-primary">Resolution Summary</h6>
                                    <p class="mb-0"><small><strong>Total Resolved:</strong> ${data.total_resolved}</small></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-success">Waste Prevention</h6>
                                    <p class="mb-0"><small><strong>Value Prevented:</strong> UGX ${formatCurrency(data.total_waste_prevented)}</small></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h6>Resolution Methods</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr><th>Method</th><th>Count</th><th>Quantity</th><th>Value</th></tr>
                                </thead>
                                <tbody>${methodsTableHtml}</tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h6>Staff Resolution Statistics</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr><th>Staff Member</th><th>Resolutions</th><th>Total Value</th></tr>
                                </thead>
                                <tbody>${staffTableHtml}</tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h6>Recent Resolutions (Last 10)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr><th>Medicine</th><th>Qty</th><th>Reason</th><th>Resolved By</th><th>Date</th></tr>
                                </thead>
                                <tbody>${recentTableHtml}</tbody>
                            </table>
                        </div>
                    </div>

                    <p class="text-muted mt-3"><small><i class="fas fa-info-circle me-1"></i>Includes last 30 days of resolution activity</small></p>
                </div>
            `;

            const modal = new bootstrap.Modal(document.getElementById('reportModal'));
            modal.show();

            btn.disabled = false;
            btn.innerHTML = originalText;
        })
        .catch(error => {
            console.error('Error generating resolution report:', error);
            alert('Error generating resolution report. Please try again.');
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
}

/**
 * Export All Reports at once
 */
function exportAllReports() {
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Exporting...';

    const url = getDateFilteredUrl('/reports/export/all');
    fetch(url)
        .then(response => response.json())
        .then(data => {
            document.getElementById('reportTitle').textContent = 'Complete Report Package Generated';
            document.getElementById('reportMessage').innerHTML = `
                <div class="export-all-details">
                    <p class="text-muted"><i class="fas fa-calendar-alt me-1"></i><small>Report Generated: ${data.generated_at}</small></p>
                    <p class="text-muted"><small>Generated by: ${data.generated_by}</small></p>
                    
                    <div class="mt-3">
                        <h6>Report Package Contents</h6>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-clock text-warning me-2"></i><strong>Expiry Report</strong>
                                </div>
                                <span class="badge bg-warning">
                                    ${data.expiry_report.total} at risk
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-chart-line text-info me-2"></i><strong>Financial Report</strong>
                                </div>
                                <span class="badge bg-info">
                                    UGX ${formatCurrency(data.financial_report.total_stock_value)}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-boxes text-primary me-2"></i><strong>Stock Report</strong>
                                </div>
                                <span class="badge bg-primary">
                                    ${data.stock_report.total_items} items
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-tachometer-alt text-success me-2"></i><strong>Performance Report</strong>
                                </div>
                                <span class="badge bg-success">
                                    ${data.performance_report.resolution_rate}% resolved
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-check-circle text-secondary me-2"></i><strong>Resolution History</strong>
                                </div>
                                <span class="badge bg-secondary">
                                    ${data.resolution_report.total_resolved} resolved
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>All reports have been generated successfully. Click "Download PDF" to export the complete package.</small>
                    </div>
                </div>
            `;

            // Set current report type for PDF download
            currentReportType = 'all';

            const modal = new bootstrap.Modal(document.getElementById('reportModal'));
            modal.show();

            btn.disabled = false;
            btn.innerHTML = originalText;
        })
        .catch(error => {
            console.error('Error exporting all reports:', error);
            alert('Error exporting reports. Please try again.');
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
}

/**
 * Load Report Data based on period selection
 */
function loadReportData() {
    const period = document.getElementById('reportPeriod').value;
    console.log('Loading data for period:', period);
    // Data reload logic would go here
}

/**
 * Generate Comprehensive Report
 */
function generateComprehensiveReport() {
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating...';

    setTimeout(() => {
        document.getElementById('reportTitle').textContent = 'Comprehensive Report Generated';
        document.getElementById('reportMessage').innerHTML = `
            <p><strong>Full System Analysis Report</strong></p>
            <p><strong>Generated:</strong> ${new Date().toLocaleDateString()}</p>
            <p>Complete pharmacy management analytics ready for download.</p>
        `;

        const modal = new bootstrap.Modal(document.getElementById('reportModal'));
        modal.show();

        btn.disabled = false;
        btn.innerHTML = originalText;
    }, 500);
}

/**
 * Format currency value
 */
function formatCurrency(value) {
    return parseFloat(value).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}

/**
 * Show Profile
 */
function showProfile() {
    alert('Profile function coming soon!');
}

/**
 * Show Settings
 */
function showSettings() {
    alert('Settings function coming soon!');
}

function displayDashboard(report) {
    const html = `
        <div class="row">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Total Medicines</h5>
                        <h2>${report.totalMedicines || 0}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Expiring Soon</h5>
                        <h2 class="text-warning">${report.expiringMedicines || 0}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Expired</h5>
                        <h2 class="text-danger">${report.expiredMedicines || 0}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Active Alerts</h5>
                        <h2 class="text-info">${report.activeAlerts || 0}</h2>
                    </div>
                </div>
            </div>
        </div>
    `;
    $('#dashboardReport').html(html);
}

function displayAnalytics(analytics) {
    const html = `
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Analytics</h5>
                <p><strong>Total Medicines:</strong> ${analytics.total_medicines || 0}</p>
                <p><strong>Active Medicines:</strong> ${analytics.active_medicines || 0}</p>
                <p><strong>Resolved Medicines:</strong> ${analytics.resolved_medicines || 0}</p>
                <p><strong>Average Expiry Range:</strong> ${analytics.avg_days_to_expiry || 'N/A'} days</p>
            </div>
        </div>
    `;
    $('#analyticsReport').html(html);
}

function displayDisposal(disposal) {
    let html = '<table class="table"><thead><tr><th>Medicine</th><th>Quantity Disposed</th><th>Reason</th><th>Date</th></tr></thead><tbody>';
    
    if (disposal.length === 0) {
        html += '<tr><td colspan="4" class="text-center text-muted">No disposal records</td></tr>';
    } else {
        disposal.forEach(record => {
            html += `
                <tr>
                    <td>${record.medicine_name || 'Unknown'}</td>
                    <td>${record.quantity_disposed || 0}</td>
                    <td>${record.reason || 'N/A'}</td>
                    <td>${new Date(record.created_at).toLocaleDateString()}</td>
                </tr>
            `;
        });
    }
    
    html += '</tbody></table>';
    $('#disposalReport').html(html);
}

function showNotification(message, type) {
    const bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
    const notif = $(`
        <div class="toast align-items-center text-white ${bgClass} border-0 position-fixed top-0 end-0 m-3" role="alert">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `);
    $('body').append(notif);
    const toast = new bootstrap.Toast(notif[0]);
    toast.show();
    notif.on('hidden.bs.toast', function() { $(this).remove(); });
}

async function handleLogout() {
    try {
        await api.logout();
        window.location.href = '/login';
    } catch {
        window.location.href = '/login';
    }
}

$(document).on('click', '#logoutBtn', handleLogout);
