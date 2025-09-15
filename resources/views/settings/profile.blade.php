
<!-- filepath: /Users/harishn/Work/Solarbee/onehub_web/resources/views/settings/profile.blade.php -->
<div class="settings-section">
    <div class="section-header">
        <div class="section-icon">
            <i class="fas fa-user-circle"></i>
        </div>
        <div class="section-title">
            <h3>Profile Settings</h3>
            <p>Update your personal information and password</p>
        </div>
    </div>

    <div class="row">
        <!-- Profile Information -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Personal Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('settings') }}" method="POST" class="settings-form">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_section" value="profile">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" 
                                           value="{{ old('name', $settings['profile']['name'] ?? $user['name']) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" name="username" class="form-control" 
                                           value="{{ old('username', $settings['profile']['username'] ?? $user['username'] ?? '') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" 
                                           value="{{ old('email', $settings['profile']['email'] ?? $user['email']) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control" 
                                           value="{{ old('phone', $settings['profile']['phone'] ?? $user['phone'] ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" 
                                   value="{{ $user['role']['name'] ?? 'User' }}" readonly>
                            <small class="text-muted">Contact administrator to change your role</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Company</label>
                            <input type="text" class="form-control" 
                                   value="{{ $user['company']['name'] ?? 'Not Assigned' }}" readonly>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save">
                                <i class="fas fa-save me-2"></i>Update Profile
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="fas fa-undo me-2"></i>Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Profile Picture & Security -->
        <div class="col-lg-4">
            <!-- Profile Picture -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-gradient-info text-white">
                    <h6 class="mb-0"><i class="fas fa-camera me-2"></i>Profile Picture</h6>
                </div>
                <div class="card-body text-center">
                    <div class="profile-picture-container mb-3">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user['name'] ?? 'User') }}&background=667eea&color=fff&size=120" 
                             alt="Profile Picture" class="profile-picture">
                        <div class="profile-picture-overlay">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                    <button class="btn btn-outline-primary btn-sm" onclick="document.getElementById('profilePictureInput').click()">
                        <i class="fas fa-upload me-2"></i>Upload New Picture
                    </button>
                    <input type="file" id="profilePictureInput" accept="image/*" style="display: none;">
                    <small class="text-muted d-block mt-2">JPG, PNG or GIF (max. 2MB)</small>
                </div>
            </div>

            <!-- Account Security -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-warning text-white">
                    <h6 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Account Security</h6>
                </div>
                <div class="card-body">
                    <div class="security-item d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="fw-bold">Two-Factor Authentication</div>
                            <small class="text-muted">Add extra security to your account</small>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="twoFactor">
                        </div>
                    </div>
                    <div class="security-item d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="fw-bold">Login Alerts</div>
                            <small class="text-muted">Get notified of new logins</small>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="loginAlerts" checked>
                        </div>
                    </div>
                    <button class="btn btn-warning btn-sm w-100" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                        <i class="fas fa-key me-2"></i>Change Password
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-key me-2"></i>Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/settings/profile/password" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" required>
                        <div class="password-strength mt-1">
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <small class="text-muted">Password strength: <span id="strength-text">None</span></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.profile-picture-container {
    position: relative;
    display: inline-block;
}

.profile-picture {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #667eea;
}

.profile-picture-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    opacity: 0;
    transition: opacity 0.3s ease;
    cursor: pointer;
}

.profile-picture-container:hover .profile-picture-overlay {
    opacity: 1;
}

.security-item {
    padding: 0.5rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.security-item:last-child {
    border-bottom: none;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}
</style>

<script>
// Password strength checker
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.querySelector('input[name="new_password"]');
    const progressBar = document.querySelector('.progress-bar');
    const strengthText = document.querySelector('#strength-text');
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strength = checkPasswordStrength(password);
            
            progressBar.style.width = strength.percentage + '%';
            progressBar.className = 'progress-bar ' + strength.class;
            strengthText.textContent = strength.text;
        });
    }
});

function checkPasswordStrength(password) {
    let score = 0;
    
    if (password.length >= 8) score++;
    if (/[a-z]/.test(password)) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;
    
    switch (score) {
        case 0:
        case 1:
            return { percentage: 20, class: 'bg-danger', text: 'Very Weak' };
        case 2:
            return { percentage: 40, class: 'bg-warning', text: 'Weak' };
        case 3:
            return { percentage: 60, class: 'bg-info', text: 'Fair' };
        case 4:
            return { percentage: 80, class: 'bg-primary', text: 'Good' };
        case 5:
            return { percentage: 100, class: 'bg-success', text: 'Strong' };
        default:
            return { percentage: 0, class: '', text: 'None' };
    }
}
</script>