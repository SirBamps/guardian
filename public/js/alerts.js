/**
 * Alerts Centre JavaScript
 * Handles alert filtering and resolution actions using Laravel forms
 */

document.addEventListener('DOMContentLoaded', function() {
    setupAlertListeners();
    highlightMedicineFromNotification();
});

/**
 * Setup event listeners for alerts
 */
function setupAlertListeners() {
    // Handle resolve form submission
    const resolveForm = document.getElementById('resolveMedicineForm');
    if (resolveForm) {
        resolveForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('resolveMedicineId').value;
            // Check if we're on a pharmacist page
            const isPharmacistPage = window.location.pathname.includes('/user-alerts');
            this.action = isPharmacistPage ? `/user-alerts/${id}/resolve` : `/alerts/${id}/resolve`;
            this.submit();
        });
    }
}

/**
 * Highlight and scroll to specific medicine from notification
 */
function highlightMedicineFromNotification() {
    // Get medicine ID from URL parameter
    const params = new URLSearchParams(window.location.search);
    const medicineId = params.get('medicine_id');
    
    if (!medicineId) {
        return;
    }
    
    // Find the medicine row/card
    const medicineRow = document.querySelector(`[data-medicine-id="${medicineId}"]`);
    
    if (medicineRow) {
        // Add highlight class
        medicineRow.classList.add('medicine-highlight');
        
        // Scroll into view with smooth behavior
        setTimeout(() => {
            medicineRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 300);
        
        // Show info toast
        showNotification('Medicine located and highlighted', 'info');
    }
}

/**
 * Open resolve medicine modal
 */
function resolveStock(medicineId, medicineName) {
    document.getElementById('resolveMedicineId').value = medicineId;
    document.getElementById('resolveReason').value = '';
    document.getElementById('resolveNotes').value = '';
    document.getElementById('resolveMedicineModalLabel').innerHTML = `<i class='fas fa-check-circle me-2'></i>Resolve Stock: <span class='text-gold'>${medicineName}</span>`;
    const modal = new bootstrap.Modal(document.getElementById('resolveMedicineModal'));
    modal.show();
}

/**
 * View medicine details in modal
 */
function viewMedicine(medicineId, medicineName, batchNumber, expiryDate, quantity, manufacturer) {
    // Populate modal with medicine details
    document.getElementById('viewMedicineName').textContent = medicineName;
    document.getElementById('viewMedicineBatch').textContent = batchNumber;
    document.getElementById('viewMedicineExpiry').textContent = expiryDate;
    document.getElementById('viewMedicineQuantity').textContent = quantity + ' units';
    document.getElementById('viewMedicineManufacturer').textContent = manufacturer;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('viewMedicineModal'));
    modal.show();
}

/**
 * Filter alerts by type (not used with current implementation but kept for future)
 */
function filterAlerts(type) {
    // Update active button
    document.querySelectorAll('.filter-tabs .btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Filter sections
    const sections = document.querySelectorAll('.alert-section');
    sections.forEach(section => {
        if (type === 'all') {
            section.style.display = 'block';
        } else {
            // Hide sections that don't match the type
            if (type === 'critical' && section.classList.contains('critical-alerts')) {
                section.style.display = 'block';
            } else if (type === 'warning' && section.classList.contains('warning-alerts')) {
                section.style.display = 'block';
            } else if (type === 'expired' && section.classList.contains('expired-alerts')) {
                section.style.display = 'block';
            } else if (type === 'all') {
                section.style.display = 'block';
            } else {
                section.style.display = 'none';
            }
        }
    });
}

/**
 * Show notification alert
 */
function showNotification(message, type) {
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
        
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
}
