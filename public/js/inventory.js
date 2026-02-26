/**
 * Medicine/Inventory Management JavaScript
 * Handles form interactions, filtering, and UI updates
 */

let activeFilter = null; // Track active filter

document.addEventListener('DOMContentLoaded', function() {
    // Initialize event listeners
    setupEventListeners();
    // Initial filter update
    filterMedicineTable();
});

/**
 * Setup all event listeners for medicine management
 */
function setupEventListeners() {
    // Search input
    const searchInput = document.getElementById('medicineSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', filterMedicineTable);
    }

    // Filter buttons
    const filterExpiringWeek = document.getElementById('filterExpiringWeek');
    const filterExpiringMonth = document.getElementById('filterExpiringMonth');
    const filterSafe = document.getElementById('filterSafe');
    
    if (filterExpiringWeek) {
        filterExpiringWeek.addEventListener('click', function() {
            setActiveFilter('expiring-week');
            filterMedicineTable();
        });
    }
    
    if (filterExpiringMonth) {
        filterExpiringMonth.addEventListener('click', function() {
            setActiveFilter('expiring-month');
            filterMedicineTable();
        });
    }
    
    if (filterSafe) {
        filterSafe.addEventListener('click', function() {
            setActiveFilter('safe');
            filterMedicineTable();
        });
    }

    // Form submissions
    const addForm = document.getElementById('addMedicineForm');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            this.submit();
        });
    }

    const editForm = document.getElementById('editMedicineForm');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();
            this.submit();
        });
    }
}

/**
 * Set active filter and update button styling
 */
function setActiveFilter(filter) {
    activeFilter = activeFilter === filter ? null : filter; // Toggle filter
    
    // Update button styles
    document.getElementById('filterExpiringWeek').classList.toggle('active', activeFilter === 'expiring-week');
    document.getElementById('filterExpiringMonth').classList.toggle('active', activeFilter === 'expiring-month');
    document.getElementById('filterSafe').classList.toggle('active', activeFilter === 'safe');
}

/**
 * Open edit medicine modal with data
 */
function editMedicine(id, name, type, batchNumber, quantity, manufacturer, storeNumber, shelfNumber, expiryDate, unitPrice) {
    // Populate form fields
    document.getElementById('editName').value = name || '';
    document.getElementById('editType').value = type || '';
    document.getElementById('editBatchNumber').value = batchNumber || '';
    document.getElementById('editQuantity').value = quantity || '';
    document.getElementById('editManufacturer').value = manufacturer || '';
    document.getElementById('editStoreNumber').value = storeNumber || '';
    document.getElementById('editShelfNumber').value = shelfNumber || '';
    document.getElementById('editExpiryDate').value = expiryDate || '';
    document.getElementById('editUnitPrice').value = unitPrice || '';

    // Update form action to point to correct update route
    const form = document.getElementById('editMedicineForm');
    form.action = `/inventory/${id}/update`;

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('editMedicineModal'));
    modal.show();
}

/**
 * Filter medicines table based on search, type, and status
 */
function filterMedicineTable() {
    const table = document.querySelector('.table tbody');
    if (!table) return;

    const rows = table.querySelectorAll('tr');
    const searchValue = document.getElementById('medicineSearch')?.value.toLowerCase() || '';

    let visibleCount = 0;
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    rows.forEach(row => {
        // Skip empty state rows
        if (row.querySelector('td[colspan]')) return;

        const name = row.querySelector('td:nth-child(1)')?.textContent.toLowerCase() || '';
        const batch = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';
        const expiryDateText = row.querySelector('td:nth-child(5)')?.textContent.trim() || '';

        let visible = true;

        // Search filter
        if (searchValue && !name.includes(searchValue) && !batch.includes(searchValue)) {
            visible = false;
        }

        // Apply active filter
        if (visible && activeFilter) {
            const expiryDate = new Date(expiryDateText);
            expiryDate.setHours(0, 0, 0, 0);
            
            const daysUntilExpiry = Math.floor((expiryDate - today) / (1000 * 60 * 60 * 24));

            if (activeFilter === 'expiring-week') {
                // Show medicines expiring within 7 days (including expired)
                visible = daysUntilExpiry <= 7 && daysUntilExpiry >= 0;
            } else if (activeFilter === 'expiring-month') {
                // Show medicines expiring within 30 days (including expired)
                visible = daysUntilExpiry <= 30 && daysUntilExpiry >= 0;
            } else if (activeFilter === 'safe') {
                // Show safe medicines (expiring after 30 days)
                visible = daysUntilExpiry > 30;
            }
        }

        row.style.display = visible ? '' : 'none';
        if (visible) visibleCount++;
    });

    // Show/hide empty state
    const emptyState = document.getElementById('emptyState');
    if (emptyState) {
        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

/**
 * Export medicines table to CSV
 */
function exportInventory() {
    const table = document.querySelector('.table');
    if (!table) {
        showNotification('error', 'No medicines to export');
        return;
    }

    let csv = 'Medicine Name,Batch Number,Manufacturer,Quantity,Expiry Date,Storage,Price (UGX)\n';
    
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        // Skip empty rows and header
        if (row.querySelector('td[colspan]')) return;

        const name = row.querySelector('td:nth-child(1)')?.textContent.trim() || '';
        const batch = row.querySelector('td:nth-child(2)')?.textContent.trim() || '';
        const manufacturer = row.querySelector('td:nth-child(3)')?.textContent.trim() || '';
        const quantity = row.querySelector('td:nth-child(4)')?.textContent.trim() || '';
        const expiry = row.querySelector('td:nth-child(5)')?.textContent.trim() || '';
        const storage = row.querySelector('td:nth-child(6)')?.textContent.trim() || '';
        const price = row.querySelector('td:nth-child(8)')?.textContent.trim() || '';

        csv += `"${name}","${batch}","${manufacturer}","${quantity}","${expiry}","${storage}","${price}"\n`;
    });

    // Create and download file
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    const today = new Date().toISOString().split('T')[0];
    link.setAttribute('href', url);
    link.setAttribute('download', `medicine-report-${today}.csv`);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    showNotification('success', 'Medicines exported successfully');
}

/**
 * Refresh inventory page
 */
function refreshInventory() {
    location.reload();
}

/**
 * Show notification toast message
 */
function showNotification(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert ${alertClass} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        <i class="fas ${icon} me-2"></i>${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('main .container-fluid');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        
        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
}

/**
 * Clear all filters and show all medicines
 */
function clearFilters() {
    const searchInput = document.getElementById('medicineSearch');
    const typeFilter = document.getElementById('medicineTypeFilter');
    const statusFilter = document.getElementById('medicineStatusFilter');
    
    if (searchInput) searchInput.value = '';
    if (typeFilter) typeFilter.value = '';
    if (statusFilter) statusFilter.value = '';
    
    filterMedicineTable();
    showNotification('success', 'Filters cleared');
}

/**
 * Reset add medicine form
 */
function resetAddMedicineForm() {
    const form = document.getElementById('addMedicineForm');
    if (form) form.reset();
}

/**
 * Delete medicine with confirmation (form handles actual deletion)
 */
function deleteMedicine(id) {
    if (confirm('Are you sure you want to delete this medicine?')) {
        // Form submission handled by inline form
        return true;
    }
    return false;
}

// Reset form when modal closes
const addModal = document.getElementById('addMedicineModal');
if (addModal) {
    addModal.addEventListener('hidden.bs.modal', resetAddMedicineForm);
}

/**
 * Show medicine details in a modal
 */
function viewMedicine(id, name, type, batchNumber, quantity, manufacturer, storeNumber, shelfNumber, expiryDate, unitPrice, resolvedBy, resolvedDate, resolveReason, resolveNotes) {
    let html = `<div class='row'>`;
    html += `<div class='col-md-6 mb-2'><strong>Name:</strong> ${name}</div>`;
    html += `<div class='col-md-6 mb-2'><strong>Type:</strong> ${type || 'N/A'}</div>`;
    html += `<div class='col-md-6 mb-2'><strong>Batch Number:</strong> ${batchNumber}</div>`;
    html += `<div class='col-md-6 mb-2'><strong>Quantity:</strong> ${quantity}</div>`;
    html += `<div class='col-md-6 mb-2'><strong>Manufacturer:</strong> ${manufacturer || 'N/A'}</div>`;
    html += `<div class='col-md-6 mb-2'><strong>Store/Shelf:</strong> ${storeNumber}/${shelfNumber}</div>`;
    html += `<div class='col-md-6 mb-2'><strong>Expiry Date:</strong> ${expiryDate}</div>`;
    html += `<div class='col-md-6 mb-2'><strong>Unit Price:</strong> UGX ${unitPrice ? Number(unitPrice).toLocaleString() : 'N/A'}</div>`;
    if (resolveReason) {
        html += `<div class='col-12 mt-3'><span class='badge bg-success'><i class='fas fa-check-circle me-1'></i>Resolved</span></div>`;
        html += `<div class='col-md-6 mb-2'><strong>Resolved By:</strong> ${resolvedBy || 'N/A'}</div>`;
        html += `<div class='col-md-6 mb-2'><strong>Resolved Date:</strong> ${resolvedDate || 'N/A'}</div>`;
        html += `<div class='col-md-6 mb-2'><strong>Reason:</strong> ${resolveReason}</div>`;
        html += `<div class='col-md-6 mb-2'><strong>Notes:</strong> ${resolveNotes || 'N/A'}</div>`;
    }
    html += `</div>`;
    document.getElementById('medicineDetailsBody').innerHTML = html;
    const modal = new bootstrap.Modal(document.getElementById('viewMedicineModal'));
    modal.show();
}

/**
 * Show resolve medicine modal and set up form
 */
function resolveMedicineModal(id, name) {
    document.getElementById('resolveMedicineId').value = id;
    document.getElementById('resolveReason').value = '';
    document.getElementById('resolveNotes').value = '';
    document.getElementById('resolveMedicineModalLabel').innerHTML = `<i class='fas fa-check-circle me-2'></i>Resolve Medicine: <span class='text-gold'>${name}</span>`;
    const modal = new bootstrap.Modal(document.getElementById('resolveMedicineModal'));
    modal.show();
}

// Handle resolve form submission
const resolveForm = document.getElementById('resolveMedicineForm');
if (resolveForm) {
    resolveForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('resolveMedicineId').value;
        // Check if we're on a pharmacist page
        const isPharmacistPage = window.location.pathname.includes('/user-inventory');
        this.action = isPharmacistPage ? `/user-inventory/${id}/resolve` : `/inventory/${id}/resolve`;
        this.submit();
    });
}

/**
 * Download CSV import template
 */
function downloadTemplate() {
    window.location.href = '/inventory/template/download';
}

/**
 * Process medicine import from CSV file
 */
function processImport() {
    const fileInput = document.getElementById('csvFile');
    const file = fileInput.files[0];

    if (!file) {
        showNotification('error', 'Please select a CSV file to import');
        return;
    }

    // Show progress bar
    document.getElementById('importProgress').style.display = 'block';
    document.getElementById('progressBar').style.width = '0%';
    document.getElementById('progressText').textContent = 'Preparing file...';
    document.getElementById('importBtn').disabled = true;

    const formData = new FormData();
    formData.append('file', file);

    // Simulate progress
    let progress = 0;
    const progressInterval = setInterval(() => {
        if (progress < 90) {
            progress += Math.random() * 30;
            document.getElementById('progressBar').style.width = Math.min(progress, 90) + '%';
            document.getElementById('progressText').textContent = 'Processing CSV file...';
        }
    }, 300);

    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // Submit the import
    fetch('/inventory/import', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => {
        clearInterval(progressInterval);
        document.getElementById('progressBar').style.width = '100%';
        document.getElementById('progressText').textContent = 'Completing import...';
        
        // Get the response as JSON
        return response.json().then(data => {
            return {
                status: response.status,
                body: data
            };
        });
    })
    .then(({ status, body }) => {
        document.getElementById('importBtn').disabled = false;
        
        if (body.success) {
            // Success
            showNotification('success', body.message || 'Import completed successfully!');
            
            // Show imported count
            if (body.imported > 0) {
                console.log(`Imported ${body.imported} medicines:`);
                if (body.medicines && body.medicines.length > 0) {
                    console.log(body.medicines.slice(0, 5).join(', '));
                }
            }
            
            // Show errors if any
            if (body.errors && body.errors.length > 0) {
                const errorMsg = body.errors.slice(0, 3).join(' ');
                showNotification('warning', 'Some rows had errors: ' + errorMsg);
            }
            
            // Close modal and refresh after 2 seconds
            setTimeout(() => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('importModal'));
                if (modal) modal.hide();
                
                // Reset file input
                document.getElementById('csvFile').value = '';
                document.getElementById('importProgress').style.display = 'none';
                
                // Refresh page
                location.reload();
            }, 2000);
        } else {
            // Error
            throw new Error(body.message || 'Import failed');
        }
    })
    .catch(error => {
        clearInterval(progressInterval);
        document.getElementById('importProgress').style.display = 'none';
        document.getElementById('importBtn').disabled = false;
        console.error('Import error:', error);
        showNotification('error', 'Import failed: ' + error.message);
    });
}

/**
 * Get CSRF token from page
 */
function getCSRFToken() {
    return document.querySelector('input[name="_token"]')?.value || 
           document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}


