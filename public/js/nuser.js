// Guardian Health Pharmacy - Pharmacist Dashboard (Session-Based)
$(document).ready(function() {
    console.log("🚀 Guardian Health Pharmacy Pharmacist Dashboard Initialized");
    initializeSystem();
    setupEventListeners();
});

async function initializeSystem() {
    try {
        // Load user name from session
        loadUserInfo();
        // Dashboard data is already loaded from server-side rendering
        console.log("✅ Pharmacist dashboard ready");
    } catch (error) {
        console.error('Error initializing:', error);
    }
}

function loadUserInfo() {
    try {
        // Get username from the navbar element
        const userElement = document.getElementById('userName');
        if (userElement && userElement.textContent.trim()) {
            console.log('User loaded:', userElement.textContent.trim());
        }
    } catch (error) {
        console.error('Error loading user info:', error);
    }
}

function setupEventListeners() {
    // Profile modal
    const profileModal = document.getElementById('profileModal');
    if (profileModal) {
        profileModal.addEventListener('show.bs.modal', function() {
            loadProfileData();
        });
    }
}

/**
 * Open profile modal
 */
function showProfile() {
    const profileModal = new bootstrap.Modal(document.getElementById('profileModal'));
    profileModal.show();
}

function loadProfileData() {
    // Profile data is already loaded from server-side rendering
    // Just ensure display is correct
    const userElement = document.getElementById('userName');
    if (userElement) {
        const userName = userElement.textContent.trim();
        document.getElementById('profileUserName').textContent = userName || 'User';
    }
}

function updateProfile() {
    // Clear previous errors
    document.getElementById('nameError').textContent = '';
    document.getElementById('emailError').textContent = '';
    document.getElementById('phoneError').textContent = '';

    const name = document.getElementById('profileName').value.trim();
    const email = document.getElementById('profileEmail').value.trim();
    const phone = document.getElementById('profilePhone').value.trim();

    // Validation
    let hasErrors = false;

    if (!name) {
        document.getElementById('nameError').textContent = 'Name is required';
        hasErrors = true;
    }

    if (!email) {
        document.getElementById('emailError').textContent = 'Email is required';
        hasErrors = true;
    }

    if (hasErrors) return;

    // Build request data
    const data = {
        name: name,
        email: email,
        phone: phone || null
    };

    updateProfileData(data);
}

function updateProfileData(data) {
    return fetch('/profile/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showNotification('success', result.message || 'Profile updated successfully!');
            
            // Close modal after short delay
            setTimeout(() => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('profileModal'));
                if (modal) modal.hide();
            }, 1500);
        } else {
            if (result.errors) {
                if (result.errors.name) document.getElementById('nameError').textContent = result.errors.name[0];
                if (result.errors.email) document.getElementById('emailError').textContent = result.errors.email[0];
                if (result.errors.phone) document.getElementById('phoneError').textContent = result.errors.phone[0];
            }
            showNotification('error', result.message || 'Error updating profile');
        }
    })
    .catch(error => {
        console.error('Profile update error:', error);
        showNotification('error', 'Error updating profile: ' + error.message);
    });
}

function showNotification(type, message) {
    // Create a toast notification
    const toastContainer = document.querySelector('.toast-container') || createToastContainer();
    
    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    toastContainer.appendChild(toastEl);
    
    const toast = new bootstrap.Toast(toastEl);
    toast.show();
    
    // Remove toast from DOM after it's hidden
    toastEl.addEventListener('hidden.bs.toast', () => {
        toastEl.remove();
    });
    
    console.log(`[${type.toUpperCase()}] ${message}`);
}

function createToastContainer() {
    const container = document.createElement('div');
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    document.body.appendChild(container);
    return container;
}
/**
 * Close the notification dropdown
 */
function closeNotificationDropdown() {
    // Close the notification dropdown
    const notificationDropdown = document.getElementById('notificationDropdown');
    if (notificationDropdown) {
        const bsDropdown = bootstrap.Dropdown.getInstance(notificationDropdown);
        if (bsDropdown) {
            bsDropdown.hide();
        }
    }
}