<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.8">
    <title>Guardian Health Pharmacy - Authentication</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="css/auth.css" rel="stylesheet">
    <link href="css/global-scale.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <!-- Pharmacy Header -->
         <!-- Add this in the pharmacy-header section -->
        <div class="company-logo">
            <img src="images/logo.png" alt="Guardian Health Pharmacy" class="logo-image">
        </div>
        <div class="pharmacy-header text-center mb-5">
            <div class="pharmacy-logo">
                <i class="fas fa-plus-circle"></i>
            </div>
            <h1 class="pharmacy-title">GUARDIAN HEALTH PHARMACY</h1>
            <p class="pharmacy-subtitle">Medicine Expiry Tracking System</p>
        </div>

        <!-- Auth Card -->
        <div class="auth-card">
            <!-- Login Form -->
            <div class="mb-4 text-center">
                <h4 class="text-dark"><i class="fas fa-sign-in-alt me-2"></i>Administrator Login</h4>
                <p class="text-muted">Enter your credentials to access the system</p>
            </div>
            
            <div id="login">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    <form id="loginForm" method="POST" action="/login">
                        @csrf
                        <div class="mb-3">
                            <label for="loginUsername" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="loginUsername" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="loginPassword" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to System
                        </button>

                        <div class="text-center">
                            <small class="text-muted">Contact administrator for password assistance</small>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="system-info text-center mt-4">
            <p class="text-muted">
                <small><strong>Please read our README.md file for setup instructions so that you are able to login and use the system.</strong></small>
            </p>
        </div>
    </div>

    <!-- First Time Login Modal -->
    <div class="modal fade" id="firstTimeLoginModal" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>First Time Login - Change Credentials</h5>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Security Required!</strong><br>
                        You must change your username, password, and provide your email before continuing.
                    </div>
                    
                    <form id="firstTimeForm">
                        <div class="mb-3">
                            <label for="newUsername" class="form-label">New Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="newUsername" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="newEmail" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="newEmail" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="newPassword" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleNewPassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Min 8 characters with letters and numbers</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirmNewPassword" class="form-label">Confirm New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="confirmNewPassword" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="fas fa-save me-2"></i>Update Credentials & Continue
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Reset Modal (For logged-in admins) -->
    <div class="modal fade" id="passwordResetModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-key me-2"></i>Change Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="passwordResetForm">
                        <div class="mb-3">
                            <label for="currentPassword" class="form-label">Current Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="currentPassword" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="resetNewPassword" class="form-label">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="resetNewPassword" required>
                            </div>
                            <small class="text-muted">Min 8 characters with letters and numbers</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="resetConfirmPassword" class="form-label">Confirm New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="resetConfirmPassword" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i>Change Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Simple password visibility toggle
        $(document).ready(function() {
            $('#toggleLoginPassword').on('click', function() {
                const input = $('#loginPassword');
                const icon = $(this).find('i');
                
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
        });
    </script>
</body>
</html>