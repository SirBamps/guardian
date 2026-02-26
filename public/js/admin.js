// Guardian Health Pharmacy - Admin Dashboard (Session-Based)
$(document).ready(function() {
    console.log("🚀 Guardian Health Pharmacy Admin Dashboard Initialized");
    initializeSystem();
    setupEventListeners();
    setupNotifications();
    displayRecentActivities();
});

async function initializeSystem() {
    try {
        // Load user name from session
        loadUserInfo();
        // Dashboard data is already loaded from server-side rendering
        
        // Log dashboard access
        const lastAccess = sessionStorage.getItem('dashboard_access');
        if (!lastAccess) {
            logActivity('system', 'Dashboard accessed', 'fa-chart-pie');
            sessionStorage.setItem('dashboard_access', 'true');
        }
        
        console.log("✅ Admin dashboard ready");
    } catch (error) {
        console.error('Error initializing:', error);
    }
}

function loadUserInfo() {
    try {
        // Get user name from the navbar span that now has the actual username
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
    
    // Password reset modal
    const passwordResetForm = document.getElementById('passwordResetForm');
    if (passwordResetForm) {
        passwordResetForm.addEventListener('submit', handlePasswordReset);
    }
    
    // Log page navigation activities
    logPageNavigation();
}

function setupNotifications() {
    // Update last update time
    updateLastUpdateTime();
    
    // Auto-refresh notifications every 5 minutes
    setInterval(function() {
        console.log('Auto-refreshing notifications...');
        location.reload();
    }, 5 * 60 * 1000);
}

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

function updateLastUpdateTime() {
    const timeValueElement = document.getElementById('updateTimeValue');
    if (timeValueElement) {
        const now = new Date();
        const timeString = now.toLocaleString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
        timeValueElement.textContent = timeString;
    }
}

function showProfile() {
    const profileModal = new bootstrap.Modal(document.getElementById('profileModal'));
    profileModal.show();
}

function loadProfileData() {
    // Profile data is already loaded from server-side rendering
    // Just ensure display is correct
    const userElement = document.querySelector('a.dropdown-toggle span.text-light');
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
            
            // Log activity
            const updatedFields = [];
            if (data.name) updatedFields.push('Name');
            if (data.email) updatedFields.push('Email');
            if (data.phone) updatedFields.push('Phone');
            
            logActivity('profile', 'Profile information updated', 'fa-user-edit', `Updated: ${updatedFields.join(', ')}`);
            displayRecentActivities();
            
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

function showPasswordResetModal() {
    console.log('Password reset feature removed');
}

async function handlePasswordReset(e) {
    e.preventDefault();
    console.log('Password reset feature removed');
}

function clearActivity() {
    if (confirm('Clear all activity logs? This cannot be undone.')) {
        alert('Activity logs cleared!');
        location.reload();
    }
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

// ============================================
// ACTIVITY TRACKING SYSTEM (JavaScript Only)
// ============================================

const ACTIVITY_STORAGE_KEY = 'guardian_activities';
const MAX_ACTIVITIES = 20;

function logPageNavigation() {
    // Attach click handlers to navigation links
    const navLinks = document.querySelectorAll('a[href*="/"], button[onclick*="location"]');
    navLinks.forEach(link => {
        if (link.textContent && !link.classList.contains('activity-tracked')) {
            link.classList.add('activity-tracked');
            const originalOnClick = link.onclick;
            
            link.addEventListener('click', function(e) {
                const linkText = this.textContent.trim();
                const href = this.getAttribute('href') || '';
                
                // Log specific page visits
                if (linkText.includes('Inventory')) {
                    logActivity('inventory', 'Accessed Inventory management', 'fa-pills');
                } else if (linkText.includes('Alerts')) {
                    logActivity('alert', 'Viewed Alert center', 'fa-bell');
                } else if (linkText.includes('Reports')) {
                    logActivity('report', 'Generated/Viewed Reports', 'fa-chart-bar');
                } else if (linkText.includes('Staff')) {
                    logActivity('profile', 'Managed Staff', 'fa-users');
                }
            });
        }
    });
}

function getCurrentUsername() {
    // Get username from the navbar element
    const userElement = document.getElementById('userName');
    if (userElement && userElement.textContent.trim()) {
        return userElement.textContent.trim();
    }
    return 'User';
}

function logActivity(type, description, icon = 'fa-info-circle', details = null) {
    try {
        // Get existing activities from localStorage
        let activities = JSON.parse(localStorage.getItem(ACTIVITY_STORAGE_KEY)) || [];
        
        // Get current username
        const username = getCurrentUsername();
        
        // Create new activity object
        const activity = {
            id: Date.now(),
            type: type,
            username: username,
            description: description,
            icon: icon,
            details: details,
            timestamp: new Date().toISOString(),
            displayTime: formatActivityTime(new Date())
        };
        
        // Add to beginning of array
        activities.unshift(activity);
        
        // Keep only the latest MAX_ACTIVITIES
        activities = activities.slice(0, MAX_ACTIVITIES);
        
        // Save back to localStorage
        localStorage.setItem(ACTIVITY_STORAGE_KEY, JSON.stringify(activities));
        
        console.log('📝 Activity logged:', activity.description);
        return activity;
    } catch (error) {
        console.error('Error logging activity:', error);
    }
}

function displayRecentActivities() {
    try {
        const activityContainer = document.getElementById('recentActivityContent');
        if (!activityContainer) return;
        
        // Get activities from localStorage
        let activities = JSON.parse(localStorage.getItem(ACTIVITY_STORAGE_KEY)) || [];
        
        if (activities.length === 0) {
            activityContainer.innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>No recent activity recorded</p>
                    <small>Activities will appear here as you use the system</small>
                </div>
            `;
            return;
        }
        
        // Build HTML for activities
        let html = '<div class="timeline">';
        
        activities.forEach((activity, index) => {
            const isLast = index === activities.length - 1;
            html += `
                <div class="timeline-item mb-3 pb-3 ${!isLast ? 'border-bottom' : ''}">
                    <div class="d-flex">
                        <div class="timeline-marker me-3">
                            <div class="activity-badge bg-${getActivityColor(activity.type)} text-white rounded-circle p-2" 
                                 style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas ${activity.icon}"></i>
                            </div>
                        </div>
                        <div class="timeline-content flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="mb-2">
                                        <strong class="text-dark" title="${activity.description}">${activity.description}</strong>
                                    </p>
                                    <div class="activity-meta">
                                        <small class="text-muted d-block">
                                            <i class="fas fa-user me-1" style="color: #6c757d;"></i><strong>${activity.username}</strong>
                                        </small>
                                        <small class="text-muted d-block">
                                            <i class="fas fa-clock me-1" style="color: #6c757d;"></i>${activity.displayTime}
                                        </small>
                                    </div>
                                    ${activity.details ? `<div class="small text-muted mt-2 ps-3 border-start border-2" style="border-color: #e9ecef !important;">${activity.details}</div>` : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        activityContainer.innerHTML = html;
        
    } catch (error) {
        console.error('Error displaying activities:', error);
    }
}

function formatActivityTime(date) {
    const now = new Date();
    const diff = now - date;
    
    // Less than a minute
    if (diff < 60000) {
        return 'Just now';
    }
    
    // Minutes
    const minutes = Math.floor(diff / 60000);
    if (minutes < 60) {
        return `${minutes} minute${minutes > 1 ? 's' : ''} ago`;
    }
    
    // Hours
    const hours = Math.floor(diff / 3600000);
    if (hours < 24) {
        return `${hours} hour${hours > 1 ? 's' : ''} ago`;
    }
    
    // Days
    const days = Math.floor(diff / 86400000);
    if (days < 7) {
        return `${days} day${days > 1 ? 's' : ''} ago`;
    }
    
    // Format as date
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
}

function getActivityColor(type) {
    const colors = {
        'profile': 'primary',
        'inventory': 'success',
        'alert': 'warning',
        'report': 'info',
        'stock': 'secondary',
        'medicine': 'primary',
        'system': 'dark',
        'login': 'success',
        'logout': 'danger'
    };
    return colors[type] || 'secondary';
}

function clearActivity() {
    if (confirm('Clear all activity logs? This cannot be undone.')) {
        localStorage.removeItem(ACTIVITY_STORAGE_KEY);
        logActivity('system', 'Activity logs cleared', 'fa-trash-alt', 'All previous activities removed');
        displayRecentActivities();
        showNotification('success', 'Activity logs cleared!');
    }
}
