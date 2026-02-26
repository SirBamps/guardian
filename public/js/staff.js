/**
 * Staff Management - Traditional Laravel Way
 * Uses form submissions instead of API calls for CRUD operations
 */

document.addEventListener('DOMContentLoaded', function() {
    setupEventListeners();
    showFlashMessages();
});

/**
 * Setup all event listeners for buttons and forms
 */
function setupEventListeners() {
    const searchInput = document.getElementById('staffSearch');
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', filterStaffTable);
    }
    
    if (roleFilter) {
        roleFilter.addEventListener('change', filterStaffTable);
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', filterStaffTable);
    }
    
    // Handle refresh button
    const refreshBtn = document.querySelector('[onclick="refreshStaffData()"]');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', refreshStaffData);
    }
}

/**
 * Show Create Staff Modal
 */
function showCreateStaffForm() {
    // Clear the form
    document.getElementById('createStaffForm').reset();
    
    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById('createStaffModal'));
    modal.show();
}

/**
 * Edit staff member - populate modal with data and show it
 */
function editStaff(staffId, staffName, staffEmail, staffPhone, staffRole) {
    // Update the form action with correct staff ID
    const form = document.getElementById('editStaffForm');
    
    // Set the form action to the correct update route
    form.action = `/staff/${staffId}/update`;
    
    // Populate form fields
    document.getElementById('editStaffName').value = staffName;
    document.getElementById('editStaffEmail').value = staffEmail;
    document.getElementById('editStaffPhone').value = staffPhone || '';
    document.getElementById('editStaffRole').value = staffRole || 'pharmacist';
    
    // Clear password fields
    document.getElementById('editStaffPassword').value = '';
    document.getElementById('editStaffConfirmPassword').value = '';
    
    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById('editStaffModal'));
    modal.show();
}

/**
 * Update staff account via form submission
 */
function updateStaffAccount() {
    const form = document.getElementById('editStaffForm');
    
    // Basic validation
    const name = document.getElementById('editStaffName').value.trim();
    const email = document.getElementById('editStaffEmail').value.trim();
    const role = document.getElementById('editStaffRole').value;
    
    if (!name || !email || !role) {
        alert('Please fill in all required fields');
        return;
    }
    
    // Check if passwords match if they were entered
    const password = document.getElementById('editStaffPassword').value;
    const confirmPassword = document.getElementById('editStaffConfirmPassword').value;
    
    if (password || confirmPassword) {
        if (password !== confirmPassword) {
            alert('Passwords do not match!');
            return;
        }
        if (password.length < 6) {
            alert('Password must be at least 6 characters long');
            return;
        }
    }
    
    // Submit the form
    form.submit();
}

/**
 * Filter staff table by search term, role, and status
 */
function filterStaffTable() {
    const searchTerm = document.getElementById('staffSearch').value.toLowerCase();
    const roleFilter = document.getElementById('roleFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const table = document.querySelector('table tbody');
    
    if (!table) return;
    
    const rows = table.querySelectorAll('tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        // Skip empty state row
        if (row.children.length === 1) return;
        
        // Extract data from columns
        const nameColumn = row.children[0].textContent.toLowerCase();
        const name = nameColumn.split('\n')[0]; // Get only the name, not the role
        const email = row.children[1].textContent.toLowerCase();
        
        // Extract role from the small text in the first column
        const roleText = row.children[0].innerHTML.toLowerCase();
        let userRole = 'pharmacist'; // default
        if (roleText.includes('administrator')) {
            userRole = 'admin';
        } else if (roleText.includes('pharmacist')) {
            userRole = 'pharmacist';
        }
        
        // Extract status from the badge in column 3
        const statusColumn = row.children[3].innerHTML.toLowerCase();
        let userStatus = 'inactive'; // default
        if (statusColumn.includes('bg-success')) {
            userStatus = 'active';
        } else if (statusColumn.includes('bg-danger')) {
            userStatus = 'inactive';
        }
        
        // Check if row matches all filters
        let showRow = true;
        
        // Check search term (search in name and email)
        if (searchTerm && !name.includes(searchTerm) && !email.includes(searchTerm)) {
            showRow = false;
        }
        
        // Check role filter
        if (roleFilter && userRole !== roleFilter) {
            showRow = false;
        }
        
        // Check status filter
        if (statusFilter && userStatus !== statusFilter) {
            showRow = false;
        }
        
        // Show or hide row
        row.style.display = showRow ? '' : 'none';
        if (showRow) visibleCount++;
    });
    
    // Show empty state if no matches
    const emptyState = document.getElementById('emptyState');
    if (emptyState) {
        if (visibleCount === 0) {
            emptyState.classList.remove('d-none');
        } else {
            emptyState.classList.add('d-none');
        }
    }
}

/**
 * Show flash messages from Laravel session
 */
function showFlashMessages() {
    // Check if there's a success message in the HTML
    // (Laravel passes flash messages through the Blade view)
    
    // You can also check for any message divs that might be in the template
    const successElements = document.querySelectorAll('[data-message="success"]');
    const errorElements = document.querySelectorAll('[data-message="error"]');
    
    successElements.forEach(el => {
        showNotification(el.textContent, 'success');
    });
    
    errorElements.forEach(el => {
        showNotification(el.textContent, 'danger');
    });
}

/**
 * Show notification toast
 */
function showNotification(message, type = 'info') {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toastId = 'toast-' + Date.now();
    const bgClass = {
        'success': 'bg-success',
        'danger': 'bg-danger',
        'warning': 'bg-warning',
        'info': 'bg-info'
    }[type] || 'bg-info';
    
    const toast = document.createElement('div');
    toast.id = toastId;
    toast.className = `alert ${bgClass} text-white alert-dismissible fade show`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        const element = document.getElementById(toastId);
        if (element) {
            element.remove();
        }
    }, 5000);
}

/**
 * Refresh staff data (page reload)
 */
function refreshStaffData() {
    location.reload();
}

/**
 * Export staff data to CSV
 */
function exportStaffData() {
    const table = document.querySelector('table');
    if (!table) {
        alert('No staff data to export');
        return;
    }

    // Get all visible rows (not hidden by filters)
    const rows = table.querySelectorAll('tbody tr');
    let csvContent = 'data:text/csv;charset=utf-8,';
    
    // Add headers
    const headers = ['Name', 'Email', 'Phone', 'Role', 'Status', 'Date Joined'];
    csvContent += headers.join(',') + '\n';
    
    // Add data rows
    rows.forEach(row => {
        // Skip empty state row
        if (row.children.length === 1) return;
        
        // Skip if row is hidden by filters
        if (row.style.display === 'none') return;
        
        const cells = row.children;
        
        // Extract data from each cell
        const nameCell = cells[0].innerHTML;
        const name = cells[0].textContent.split('\n')[0].trim();
        const email = cells[1].textContent.trim();
        const phone = cells[2].textContent.trim();
        
        // Extract role from the HTML
        let role = 'N/A';
        if (nameCell.includes('Administrator')) {
            role = 'Administrator';
        } else if (nameCell.includes('Pharmacist')) {
            role = 'Pharmacist';
        }
        
        // Extract status from badge
        const statusCell = cells[3].innerHTML.toLowerCase();
        let status = 'Inactive';
        if (statusCell.includes('bg-success')) {
            status = 'Active';
        }
        
        // Get date joined
        const dateJoined = cells[4].textContent.trim();
        
        // Create CSV row (escape commas in fields with quotes)
        const rowData = [
            `"${name}"`,
            `"${email}"`,
            `"${phone}"`,
            `"${role}"`,
            `"${status}"`,
            `"${dateJoined}"`
        ];
        
        csvContent += rowData.join(',') + '\n';
    });
    
    // Create blob and download
    const link = document.createElement('a');
    const encodedUri = encodeURI(csvContent);
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', `staff-report-${new Date().toISOString().split('T')[0]}.csv`);
    document.body.appendChild(link);
    
    // Show notification
    showNotification('📊 Exporting staff report...', 'info');
    
    // Trigger download
    link.click();
    
    // Clean up
    document.body.removeChild(link);
    
    // Show success notification
    setTimeout(() => {
        showNotification('✅ Staff report exported successfully!', 'success');
    }, 500);
}
