
<!-- filepath: /Users/harishn/Work/Solarbee/onehub_web/resources/views/settings/company.blade.php -->
<div class="settings-section">
    <div class="section-header">
        <div class="section-icon">
            <i class="fas fa-building"></i>
        </div>
        <div class="section-title">
            <h3>Company Profile</h3>
            <p>Manage your company information and branding</p>
        </div>
    </div>

    <div class="row">
        <!-- Company Information -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Company Information</h5>
                </div>
                <div class="card-body">
                    <form action="/settings/company" method="POST" class="settings-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" 
                                           value="{{ old('name', $settings['company']['name'] ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Company Type</label>
                                    <select name="type" class="form-select">
                                        <option value="mother" {{ ($settings['company']['type'] ?? '') == 'mother' ? 'selected' : '' }}>Mother Company</option>
                                        <option value="franchise" {{ ($settings['company']['type'] ?? '') == 'franchise' ? 'selected' : '' }}>Franchise</option>
                                        <option value="independent" {{ ($settings['company']['type'] ?? '') == 'independent' ? 'selected' : '' }}>Independent</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="3">{{ old('address', $settings['company']['address'] ?? '') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">GST Number</label>
                                    <input type="text" name="gst_number" class="form-control" 
                                           value="{{ old('gst_number', $settings['company']['gst_number'] ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Contact Person</label>
                                    <input type="text" name="contact_person" class="form-control" 
                                           value="{{ old('contact_person', $settings['company']['contact_person'] ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" 
                                           value="{{ old('email', $settings['company']['email'] ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control" 
                                           value="{{ old('phone', $settings['company']['phone'] ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="company-status-card">
                            <h6><i class="fas fa-toggle-on me-2"></i>Company Status</h6>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="status" id="companyStatus" 
                                       {{ ($settings['company']['status'] ?? 'active') == 'active' ? 'checked' : '' }}>
                                <label class="form-check-label" for="companyStatus">
                                    Active Company
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save">
                                <i class="fas fa-save me-2"></i>Update Company Info
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="fas fa-undo me-2"></i>Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Banking Information -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-gradient-success text-white">
                    <h5 class="mb-0"><i class="fas fa-university me-2"></i>Banking Information</h5>
                </div>
                <div class="card-body">
                    <form action="/settings/company" method="POST" class="settings-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Bank Name</label>
                                    <input type="text" name="bank_name" class="form-control" 
                                           value="{{ old('bank_name', $settings['company']['bank_name'] ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Account Number</label>
                                    <input type="text" name="bank_account_number" class="form-control" 
                                           value="{{ old('bank_account_number', $settings['company']['bank_account_number'] ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">IFSC Code</label>
                                    <input type="text" name="bank_ifsc_code" class="form-control" 
                                           value="{{ old('bank_ifsc_code', $settings['company']['bank_ifsc_code'] ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Branch</label>
                                    <input type="text" name="bank_branch" class="form-control" 
                                           value="{{ old('bank_branch', $settings['company']['bank_branch'] ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">UPI ID</label>
                            <input type="text" name="upi_id" class="form-control" 
                                   value="{{ old('upi_id', $settings['company']['upi_id'] ?? '') }}"
                                   placeholder="yourcompany@upi">
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i>Update Banking Info
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Company Logo & Branding -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-info text-white">
                    <h6 class="mb-0"><i class="fas fa-image me-2"></i>Company Logo</h6>
                </div>
                <div class="card-body text-center">
                    <div class="logo-container mb-3">
                        @if(isset($settings['company']['logo']) && $settings['company']['logo'])
                            <img src="{{ $settings['company']['logo'] }}" alt="Company Logo" class="company-logo">
                        @else
                            <div class="logo-placeholder">
                                <i class="fas fa-building"></i>
                                <p>No logo uploaded</p>
                            </div>
                        @endif
                    </div>
                    
                    <form action="/settings/company/logo" method="POST" enctype="multipart/form-data" id="logoForm">
                        @csrf
                        <input type="file" name="logo" id="logoInput" accept="image/*" style="display: none;">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('logoInput').click()">
                                <i class="fas fa-upload me-2"></i>Upload Logo
                            </button>
                            @if(isset($settings['company']['logo']) && $settings['company']['logo'])
                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteLogo()">
                                    <i class="fas fa-trash me-2"></i>Remove Logo
                                </button>
                            @endif
                        </div>
                    </form>
                    
                    <small class="text-muted d-block mt-2">
                        Recommended: 200x200px, JPG/PNG (max. 2MB)
                    </small>
                </div>
            </div>

            <!-- Company Statistics -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-gradient-warning text-white">
                    <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Company Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="stat-item d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="fw-bold">Created</div>
                            <small class="text-muted">{{ isset($settings['company']['created_at']) ? date('M j, Y', strtotime($settings['company']['created_at'])) : 'Unknown' }}</small>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-calendar-plus text-primary"></i>
                        </div>
                    </div>
                    
                    <div class="stat-item d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="fw-bold">Last Updated</div>
                            <small class="text-muted">{{ isset($settings['company']['updated_at']) ? date('M j, Y', strtotime($settings['company']['updated_at'])) : 'Unknown' }}</small>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-edit text-success"></i>
                        </div>
                    </div>
                    
                    <div class="stat-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">Status</div>
                            <small class="text-muted">
                                <span class="badge bg-{{ ($settings['company']['status'] ?? 'active') == 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($settings['company']['status'] ?? 'active') }}
                                </span>
                            </small>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-info-circle text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #00c851 0%, #007e33 100%);
}

.company-logo {
    width: 150px;
    height: 150px;
    object-fit: contain;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
}

.logo-placeholder {
    width: 150px;
    height: 150px;
    border: 2px dashed #ccc;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #999;
    margin: 0 auto;
}

.logo-placeholder i {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.company-status-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1rem;
    margin: 1rem 0;
}

.stat-item {
    padding: 0.5rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.stat-item:last-child {
    border-bottom: none;
}

.stat-icon {
    font-size: 1.2rem;
}
</style>

<script>
// Handle logo upload
document.getElementById('logoInput').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        document.getElementById('logoForm').submit();
    }
});

// Delete logo function
function deleteLogo() {
    if (confirm('Are you sure you want to remove the company logo?')) {
        // Create a form to delete the logo
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/settings/company/logo';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>