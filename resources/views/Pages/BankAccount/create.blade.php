@extends('Layout.Fizadashboard')

@section('title', 'Create Bank Account')
@section('page-name', 'Bank Accounts')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/bank-account.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')

<div class="ba-page-wrapper">
    
    <!-- Page Header -->
    <div class="ba-top-header">
        <div>
            <div class="ba-breadcrumb">Dashboard &gt; Accounting &gt; Bank Accounts &gt; Create</div>
            <h1 class="ba-title">Create Bank Account</h1>
            <p class="ba-subtitle">Add a new bank account with its account number, bank details, and initial balances.</p>
        </div>
        <a href="{{ url('/bank-accounts') }}" class="ba-btn-outline">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="ba-layout">
        
        <!-- LEFT COLUMN -->
        <div class="ba-col-left">
            
            <!-- Account Details Card -->
            <div class="ba-card">
                <div class="ba-card-header">
                    <h3 class="ba-card-title">Account Details</h3>
                </div>
                <div class="ba-form-grid">
                    <div class="ba-form-group">
                        <label>Account Number <span class="text-danger">*</span></label>
                        <input type="text" class="ba-input" placeholder="Enter Account Number" required>
                    </div>
                    <div class="ba-form-group">
                        <label>Account Name <span class="text-danger">*</span></label>
                        <input type="text" class="ba-input" placeholder="Enter Account Name" required>
                    </div>
                    
                    <div class="ba-form-group">
                        <label>GI Account <span class="text-danger">*</span></label>
                        <div class="ba-custom-select" id="giAccountDropdown">
                            <div class="ba-select-trigger">
                                <span class="ba-selected-text" style="color: #94a3b8;">Select GI Account</span>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="ba-select-menu">
                                <div class="ba-select-option" data-value="1001">1001 - Cash</div>
                                <div class="ba-select-option" data-value="1002">1002 - Bank</div>
                            </div>
                        </div>
                    </div>

                    <div class="ba-form-group">
                        <label>Account Type <span class="text-danger">*</span></label>
                        <div class="ba-radio-group">
                            <label><input type="radio" name="accountType" value="checking" checked> Checking</label>
                            <label><input type="radio" name="accountType" value="savings"> Savings</label>
                            <label><input type="radio" name="accountType" value="credit"> Credit</label>
                            <label><input type="radio" name="accountType" value="loan"> Loan</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Details Card -->
            <div class="ba-card">
                <div class="ba-card-header">
                    <h3 class="ba-card-title">Financial Details</h3>
                </div>
                <div class="ba-form-grid">
                    <div class="ba-form-group">
                        <label>Opening Balance <span class="text-danger">*</span></label>
                        <div class="ba-input-icon-wrap">
                            <span class="ba-currency-symbol">$</span>
                            <input type="number" class="ba-input has-currency" placeholder="0.00" required>
                        </div>
                    </div>
                    <div class="ba-form-group">
                        <label>Current Balance <span class="text-danger">*</span></label>
                        <div class="ba-input-icon-wrap">
                            <span class="ba-currency-symbol">$</span>
                            <input type="number" class="ba-input has-currency" placeholder="0.00" required>
                        </div>
                    </div>
                    
                    <div class="ba-form-group" style="grid-column: span 2;">
                        <div class="ba-toggle-wrapper">
                            <label class="ba-toggle">
                                <input type="checkbox" id="statusToggle" checked>
                                <span class="ba-slider"></span>
                            </label>
                            <span class="ba-toggle-label">Status (Active/Inactive)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="ba-col-right">
            <div class="ba-card sticky-card">
                <div class="ba-card-header">
                    <h3 class="ba-card-title">Bank Information</h3>
                </div>
                <div class="ba-form-group">
                    <label>Bank Name <span class="text-danger">*</span></label>
                    <input type="text" class="ba-input" placeholder="Enter Bank Name" required>
                </div>
                <div class="ba-form-group">
                    <label>Branch Name</label>
                    <input type="text" class="ba-input" placeholder="Enter Branch Name">
                </div>
                <div class="ba-form-group">
                    <label>Iban</label>
                    <input type="text" class="ba-input" placeholder="Enter Iban">
                </div>
                <div class="ba-form-group">
                    <label>Swift Code</label>
                    <input type="text" class="ba-input" placeholder="Enter Swift Code">
                </div>
                <div class="ba-form-group">
                    <label>Routing Number</label>
                    <input type="text" class="ba-input" placeholder="Enter Routing Number">
                </div>

                <!-- Footer Buttons -->
                <div class="ba-form-footer">
                    <button type="button" class="ba-btn-cancel" onclick="window.history.back()">Cancel</button>
                    <button type="button" class="ba-btn-create" onclick="submitForm()">Create</button>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@section('scripts')
    <script src="{{ asset('js/bank-account.js') }}"></script>
@endsection