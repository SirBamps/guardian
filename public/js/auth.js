// Guardian Health Pharmacy - API-based Authentication System
$(document).ready(function() {
    console.log("🔐 API Authentication System Initialized");
    
    initializeAuthSystem();
    setupAuthEventListeners();
});

function initializeAuthSystem() {
    // Session-based authentication - no localStorage token needed
    // Login page is protected by Laravel guest middleware
    console.log("✅ Auth system ready");
}

function setupAuthEventListeners() {
    // Form submissions
    $('#loginForm').on('submit', handleLogin);
    $('#firstTimeForm').on('submit', handleFirstTimeUpdate);
    $('#passwordResetForm').on('submit', handlePasswordReset);
    
    // Password visibility toggles
    $('#toggleLoginPassword').on('click', function() {
        togglePasswordVisibility('loginPassword', $(this));
    });
    
    $('#toggleNewPassword').on('click', function() {
        togglePasswordVisibility('newPassword', $(this));
    });
}

async function handleLogin(e) {
    e.preventDefault();
    
    const email = $('#loginUsername').val().trim();
    const password = $('#loginPassword').val();
    
    if (!email || !password) {
        showNotification('Please enter both email and password', 'danger');
        return;
    }
    
    console.log('[handleLogin] Form submitted for email:', email);
    
    try {
        console.log('[handleLogin] Calling api.login()...');
        const response = await api.login(email, password);
        console.log('[handleLogin] Got response:', response);
        
        // Check if there was an error
        if (response?.error) {
            console.error('[handleLogin] Login error:', response.error);
            showNotification('❌ Login Error: ' + response.error, 'danger');
            return;
        }
        
        // Check if token was stored
        const token = localStorage.getItem('auth_token');
        if (!token) {
            console.error('[handleLogin] No token in localStorage');
            showNotification('❌ Authentication failed', 'danger');
            return;
        }
        
        console.log('[handleLogin] Token stored successfully');
        
        // Get user info
        const userName = response?.user?.name || 'User';
        const userRole = response?.user?.role || 'staff';
        
        console.log('[handleLogin] Login successful! User:', userName, 'Role:', userRole);
        showNotification(`✅ Welcome, ${userName}!`, 'success');
        
        // Try to log activity (non-critical)
        try {
            await api.logActivity('User logged in');
        } catch (e) {
            console.warn('[handleLogin] Activity log failed (non-critical)', e);
        }
        
        // Redirect
        setTimeout(() => {
            redirectToDashboard(userRole);
        }, 1000);
        
    } catch (error) {
        console.error('[handleLogin] Exception:', error);
        showNotification('❌ Error: ' + error.message, 'danger');
    }
}

function handleFirstTimeUpdate(e) {
    e.preventDefault();
    
    const newName = $('#newUsername').val().trim();
    const newEmail = $('#newEmail').val().trim();
    const newPassword = $('#newPassword').val();
    const confirmPassword = $('#confirmNewPassword').val();
    
    // Validation
    if (!newName || !newEmail || !newPassword || !confirmPassword) {
        showNotification('Please fill all fields', 'danger');
        return;
    }
    
    if (newPassword !== confirmPassword) {
        showNotification('Passwords do not match', 'danger');
        return;
    }
    
    if (!validatePassword(newPassword)) {
        showNotification('Password must be at least 6 characters', 'danger');
        return;
    }
    
    // Update user profile via API
    updateUserProfile(newName, newEmail, newPassword);
}

async function updateUserProfile(name, email, password) {
    try {
        const updateResult = await api.updateUser({ name, email });
        
        if (updateResult.error) {
            showNotification('❌ Update failed: ' + updateResult.error, 'danger');
            return;
        }
        
        // Update password
        const changeResult = await api.changePassword(password, password);
        
        if (changeResult.error) {
            showNotification('❌ Could not update password: ' + changeResult.error, 'danger');
            return;
        }
        
        showNotification('✅ Profile updated successfully! Redirecting...', 'success');
        
        await api.logActivity(`User profile updated`);
        
        setTimeout(() => {
            $('#firstTimeLoginModal').modal('hide');
            // Redirect to dashboard (Laravel will handle role-based routing)
            window.location.href = '/admin';
        }, 1500);
    } catch (error) {
        console.error('Profile update error:', error);
        showNotification('❌ Error updating profile', 'danger');
    }
}

async function handlePasswordReset(e) {
    e.preventDefault();
    
    const currentPassword = $('#currentPassword').val();
    const newPassword = $('#resetNewPassword').val();
    const confirmPassword = $('#resetConfirmPassword').val();
    
    // Validation
    if (!currentPassword || !newPassword || !confirmPassword) {
        showNotification('Please fill all fields', 'danger');
        return;
    }
    
    if (newPassword !== confirmPassword) {
        showNotification('New passwords do not match', 'danger');
        return;
    }
    
    if (!validatePassword(newPassword)) {
        showNotification('Password must be at least 6 characters', 'danger');
        return;
    }
    
    try {
        const result = await api.changePassword(currentPassword, newPassword);
        
        if (result.error) {
            showNotification('❌ ' + result.error, 'danger');
            return;
        }
        
        showNotification('✅ Password changed successfully!', 'success');
        await api.logActivity(`Password changed`);
        
        setTimeout(() => {
            $('#passwordResetModal').modal('hide');
            $('#passwordResetForm')[0].reset();
        }, 1500);
    } catch (error) {
        console.error('Password change error:', error);
        showNotification('❌ Error changing password', 'danger');
    }
}

// Function to show password reset modal
function showPasswordResetModal() {
    $('#passwordResetModal').modal('show');
}

function validatePassword(password) {
    return password.length >= 6;
}

function togglePasswordVisibility(passwordFieldId, button) {
    const passwordField = $('#' + passwordFieldId);
    const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
    const icon = button.find('i');
    
    passwordField.attr('type', type);
    icon.toggleClass('fa-eye fa-eye-slash');
}

// Redirect based on role
function redirectToDashboard(role) {
    if (role === 'admin') {
        window.location.href = '/admin';
    } else {
        window.location.href = '/user';
    }
}

// Notification function
function showNotification(message, type) {
    const notification = $(
        '<div class="toast align-items-center text-white bg-' + type + ' border-0 position-fixed top-0 end-0 m-3" role="alert">' +
        '<div class="d-flex">' +
        '<div class="toast-body">' +
        '<i class="fas fa-' + (type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-triangle' : 'info-circle') + ' me-2"></i>' +
        message +
        '</div>' +
        '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
        '</div>' +
        '</div>'
    );
    
    $('body').append(notification);
    const toast = new bootstrap.Toast(notification[0]);
    toast.show();
    
    notification.on('hidden.bs.toast', function() {
        $(this).remove();
    });
}

