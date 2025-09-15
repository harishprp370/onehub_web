
<!-- filepath: /Users/harishn/Work/Solarbee/onehub_web/resources/views/settings/currency.blade.php -->
<div class="settings-section">
    <div class="section-header">
        <div class="section-icon">
            <i class="fas fa-coins"></i>
        </div>
        <div class="section-title">
            <h3>Currency Settings</h3>
            <p>Configure currency and formatting preferences</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Currency Configuration</h5>
                </div>
                <div class="card-body">
                    <form action="/settings/currency" method="POST" class="settings-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Base Currency <span class="text-danger">*</span></label>
                                    <select name="currency_code" class="form-select" required>
                                        @foreach($availableCurrencies as $currency)
                                            <option value="{{ $currency['code'] }}" 
                                                    {{ ($settings['currency']['currency']['code'] ?? 'INR') == $currency['code'] ? 'selected' : '' }}>
                                                {{ $currency['symbol'] }} - {{ $currency['name'] }} ({{ $currency['code'] }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Decimal Places</label>
                                    <select name="decimal_places" class="form-select">
                                        <option value="0" {{ ($settings['currency']['decimal_places'] ?? 2) == 0 ? 'selected' : '' }}>No decimals (1000)</option>
                                        <option value="1" {{ ($settings['currency']['decimal_places'] ?? 2) == 1 ? 'selected' : '' }}>1 decimal (1000.0)</option>
                                        <option value="2" {{ ($settings['currency']['decimal_places'] ?? 2) == 2 ? 'selected' : '' }}>2 decimals (1000.00)</option>
                                        <option value="3" {{ ($settings['currency']['decimal_places'] ?? 2) == 3 ? 'selected' : '' }}>3 decimals (1000.000)</option>
                                        <option value="4" {{ ($settings['currency']['decimal_places'] ?? 2) == 4 ? 'selected' : '' }}>4 decimals (1000.0000)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Thousand Separator</label>
                                    <select name="thousand_separator" class="form-select">
                                        <option value="," {{ ($settings['currency']['thousand_separator'] ?? ',') == ',' ? 'selected' : '' }}>Comma (1,000)</option>
                                        <option value="." {{ ($settings['currency']['thousand_separator'] ?? ',') == '.' ? 'selected' : '' }}>Period (1.000)</option>
                                        <option value=" " {{ ($settings['currency']['thousand_separator'] ?? ',') == ' ' ? 'selected' : '' }}>Space (1 000)</option>
                                        <option value="" {{ ($settings['currency']['thousand_separator'] ?? ',') == '' ? 'selected' : '' }}>None (1000)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Decimal Separator</label>
                                    <select name="decimal_separator" class="form-select">
                                        <option value="." {{ ($settings['currency']['decimal_separator'] ?? '.') == '.' ? 'selected' : '' }}>Period (100.50)</option>
                                        <option value="," {{ ($settings['currency']['decimal_separator'] ?? '.') == ',' ? 'selected' : '' }}>Comma (100,50)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Section -->
                        <div class="currency-preview-card">
                            <h6><i class="fas fa-eye me-2"></i>Format Preview</h6>
                            <div class="preview-examples">
                                <div class="preview-item">
                                    <span class="label">Small Amount:</span>
                                    <span class="value" id="preview-small">₹ 1,234.56</span>
                                </div>
                                <div class="preview-item">
                                    <span class="label">Large Amount:</span>
                                    <span class="value" id="preview-large">₹ 12,34,567.89</span>
                                </div>
                                <div class="preview-item">
                                    <span class="label">Invoice Total:</span>
                                    <span class="value" id="preview-invoice">₹ 98,765.00</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save">
                                <i class="fas fa-save me-2"></i>Update Currency Settings
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="fas fa-undo me-2"></i>Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Currency Information -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-info text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Current Currency</h6>
                </div>
                <div class="card-body text-center">
                    <div class="currency-display">
                        <div class="currency-symbol">{{ $settings['currency']['currency']['symbol'] ?? '₹' }}</div>
                        <h5>{{ $settings['currency']['currency']['name'] ?? 'Indian Rupee' }}</h5>
                        <span class="badge bg-primary">{{ $settings['currency']['currency']['code'] ?? 'INR' }}</span>
                    </div>
                    
                    <div class="currency-stats mt-4">
                        <div class="stat-row">
                            <span class="stat-label">Decimal Places:</span>
                            <span class="stat-value">{{ $settings['currency']['decimal_places'] ?? 2 }}</span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Thousand Sep:</span>
                            <span class="stat-value">"{{ $settings['currency']['thousand_separator'] ?? ',' }}"</span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Decimal Sep:</span>
                            <span class="stat-value">"{{ $settings['currency']['decimal_separator'] ?? '.' }}"</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Exchange Rates -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-gradient-warning text-white">
                    <h6 class="mb-0"><i class="fas fa-exchange-alt me-2"></i>Exchange Rates</h6>
                </div>
                <div class="card-body">
                    <small class="text-muted">Reference rates (for information only)</small>
                    <div class="exchange-rates mt-3">
                        <div class="rate-item">
                            <span class="rate-currency">USD</span>
                            <span class="rate-value">82.50</span>
                        </div>
                        <div class="rate-item">
                            <span class="rate-currency">EUR</span>
                            <span class="rate-value">89.25</span>
                        </div>
                        <div class="rate-item">
                            <span class="rate-currency">GBP</span>
                            <span class="rate-value">101.75</span>
                        </div>
                        <div class="rate-item">
                            <span class="rate-currency">AUD</span>
                            <span class="rate-value">55.30</span>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">Last updated: {{ date('M j, Y H:i') }}</small>
                </div>
            </div>

            <!-- Popular Currencies -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-gradient-success text-white">
                    <h6 class="mb-0"><i class="fas fa-star me-2"></i>Quick Select</h6>
                </div>
                <div class="card-body">
                    <div class="quick-currency-grid">
                        @foreach($availableCurrencies as $currency)
                            <button type="button" class="btn btn-outline-primary btn-sm quick-currency-btn" 
                                    data-code="{{ $currency['code'] }}" 
                                    data-symbol="{{ $currency['symbol'] }}">
                                {{ $currency['symbol'] }} {{ $currency['code'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.currency-preview-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1.5rem;
    margin: 1.5rem 0;
    border: 2px solid #e9ecef;
}

.preview-examples {
    margin-top: 1rem;
}

.preview-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid #e9ecef;
}

.preview-item:last-child {
    border-bottom: none;
}

.preview-item .label {
    font-weight: 500;
    color: #6c757d;
}

.preview-item .value {
    font-weight: 600;
    color: #28a745;
    font-family: monospace;
}

.currency-display {
    text-align: center;
    padding: 1rem 0;
}

.currency-symbol {
    font-size: 3rem;
    color: #667eea;
    font-weight: bold;
}

.currency-stats {
    border-top: 1px solid #e9ecef;
    padding-top: 1rem;
}

.stat-row {
    display: flex;
    justify-content: space-between;
    padding: 0.25rem 0;
}

.stat-label {
    font-size: 0.9rem;
    color: #6c757d;
}

.stat-value {
    font-weight: 600;
    font-family: monospace;
}

.exchange-rates {
    max-height: 200px;
    overflow-y: auto;
}

.rate-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem;
    margin: 0.25rem 0;
    background: #f8f9fa;
    border-radius: 5px;
}

.rate-currency {
    font-weight: 600;
    color: #495057;
}

.rate-value {
    font-family: monospace;
    color: #28a745;
}

.quick-currency-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.5rem;
}

.quick-currency-btn {
    font-size: 0.8rem;
    padding: 0.375rem 0.5rem;
}

.quick-currency-btn.active {
    background-color: #667eea;
    border-color: #667eea;
    color: white;
}
</style>

<script>
// Update preview when settings change
document.addEventListener('DOMContentLoaded', function() {
    const currencySelect = document.querySelector('select[name="currency_code"]');
    const decimalPlacesSelect = document.querySelector('select[name="decimal_places"]');
    const thousandSepSelect = document.querySelector('select[name="thousand_separator"]');