
<!-- filepath: /Users/harishn/Work/Solarbee/onehub_web/resources/views/settings/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Settings Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="settings-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="mb-2">
                            <i class="fas fa-cog text-primary me-3"></i>Settings
                        </h1>
                        <p class="text-muted mb-0">Manage your account, company, and system preferences</p>
                    </div>
                    <div class="settings-actions">
                        <button class="btn btn-outline-primary" onclick="exportSettings()">
                            <i class="fas fa-download me-2"></i>Export Settings
                        </button>
                        <button class="btn btn-primary" onclick="saveAllSettings()">
                            <i class="fas fa-save me-2"></i>Save All Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Navigation Tabs -->
    <div class="row">
        <div class="col-12">
            <div class="settings-nav-container">
                <ul class="nav nav-pills settings-nav" id="settingsTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="profile-tab" data-bs-toggle="pill" data-bs-target="#profile-settings" type="button" role="tab">
                            <i class="fas fa-user-circle"></i>
                            <span>Profile</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="company-tab" data-bs-toggle="pill" data-bs-target="#company-settings" type="button" role="tab">
                            <i class="fas fa-building"></i>
                            <span>Company</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="currency-tab" data-bs-toggle="pill" data-bs-target="#currency-settings" type="button" role="tab">
                            <i class="fas fa-coins"></i>
                            <span>Currency</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="general-tab" data-bs-toggle="pill" data-bs-target="#general-settings" type="button" role="tab">
                            <i class="fas fa-sliders-h"></i>
                            <span>General</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="templates-tab" data-bs-toggle="pill" data-bs-target="#templates-settings" type="button" role="tab">
                            <i class="fas fa-file-alt"></i>
                            <span>Templates</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Settings Content -->
    <div class="row">
        <div class="col-12">
            <div class="tab-content settings-content" id="settingsTabContent">
                <!-- Profile Settings -->
                <div class="tab-pane fade show active" id="profile-settings" role="tabpanel">
                    @include('settings.profile')
                </div>

                <!-- Company Settings -->
                <div class="tab-pane fade" id="company-settings" role="tabpanel">
                    @include('settings.company')
                </div>

                <!-- Currency Settings -->
                <div class="tab-pane fade" id="currency-settings" role="tabpanel">
                    @include('settings.currency')
                </div>

                <!-- General Settings -->
                <div class="tab-pane fade" id="general-settings" role="tabpanel">
                    @include('settings.general')
                </div>

                <!-- Templates Settings -->
                <div class="tab-pane fade" id="templates-settings" role="tabpanel">
                    @include('settings.templates')
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.settings-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    border-radius: 20px;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.settings-actions .btn {
    margin-left: 0.5rem;
    border-radius: 25px;
    padding: 0.5rem 1.5rem;
}

.settings-nav-container {
    background: white;
    border-radius: 15px;
    padding: 1rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 2rem;
}

.settings-nav {
    border: none;
    gap: 0.5rem;
}

.settings-nav .nav-link {
    background: transparent;
    border: 2px solid transparent;
    border-radius: 15px;
    padding: 1rem 1.5rem;
    color: #6c757d;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
}

.settings-nav .nav-link:hover {
    background: #f8f9ff;
    color: #667eea;
    border-color: #e3e8ff;
}

.settings-nav .nav-link.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: transparent;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.settings-nav .nav-link i {
    font-size: 1.1rem;
}

.settings-content {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    min-height: 600px;
}

.settings-section {
    margin-bottom: 3rem;
}

.settings-section:last-child {
    margin-bottom: 0;
}

.section-header {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #f8f9fa;
}

.section-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin-right: 1rem;
}

.section-title h3 {
    margin: 0;
    color: #2d3436;
    font-weight: 600;
}

.section-title p {
    margin: 0;
    color: #636e72;
    font-size: 0.9rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 600;
    color: #2d3436;
    margin-bottom: 0.5rem;
}

.form-control, .form-select {
    border: 2px solid #e3e8ff;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.1);
}

.btn-save {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 25px;
    padding: 0.75rem 2rem;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

@media (max-width: 768px) {
    .settings-header {
        text-align: center;
    }
    
    .settings-actions {
        margin-top: 1rem;
    }
    
    .settings-nav {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .settings-nav .nav-link {
        flex-direction: column;
        text-align: center;
        padding: 1rem;
        min-width: 100px;
    }
    
    .settings-nav .nav-link span {
        font-size: 0.8rem;
        margin-top: 0.25rem;
    }
}
</style>
@endsection

@section('scripts')
<script>
function saveAllSettings() {
    // Implementation for saving all settings
    alert('Save all settings functionality to be implemented');
}

function exportSettings() {
    // Implementation for exporting settings
    alert('Export settings functionality to be implemented');
}

// Auto-save functionality
let autoSaveTimeout;
function autoSave() {
    clearTimeout(autoSaveTimeout);
    autoSaveTimeout = setTimeout(() => {
        console.log('Auto-saving settings...');
        // Implement auto-save logic here
    }, 2000);
}

// Add event listeners for form changes
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.settings-form');
    forms.forEach(form => {
        form.addEventListener('input', autoSave);
        form.addEventListener('change', autoSave);
    });
});
</script>
@endsection