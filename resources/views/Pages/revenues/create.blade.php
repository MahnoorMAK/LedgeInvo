@extends('Layout.Fizadashboard')

@section('title', 'Create Revenue')
@section('page-name', 'Revenues')

@section('styles')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_purple.css">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')

<style>
    /* =========================================
       Global Theme (Purple) - Inline CSS
       ========================================= */
    :root {
        --rev-purple: #8b5cf6;
        --rev-purple-hover: #7c3aed;
        --rev-purple-light: #f5f3ff;
        --rev-purple-border: #d8b4fe;
        --rev-text-main: #1e293b;
        --rev-text-muted: #94a3b8;
        --rev-border: #e2e8f0;
    }

    .rev-page-wrapper {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 40px 20px;
        min-height: 80vh;
        font-family: 'Inter', sans-serif;
    }

    /* Main Card */
    .rev-modal-card {
        background: #ffffff;
        width: 100%;
        max-width: 700px;
        border-radius: 12px;
        border: 1px solid var(--rev-border);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    /* Header */
    .rev-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid var(--rev-border);
    }

    .rev-modal-header h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: var(--rev-text-main);
    }

    .rev-close-btn {
        background: transparent;
        border: none;
        font-size: 20px;
        color: var(--rev-text-muted);
        cursor: pointer;
        transition: 0.2s;
    }
    .rev-close-btn:hover { color: #ef4444; }

    /* Form Content */
    #revenueForm {
        padding: 24px;
    }

    .rev-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .rev-form-group {
        margin-bottom: 10px;
        position: relative;
    }

    .rev-form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--rev-text-main);
        margin-bottom: 8px;
    }

    .text-danger { color: #ef4444; }

    /* 3D Inputs & Select Triggers */
    .rev-input, .rev-select-trigger {
        width: 100%;
        padding: 12px 16px;
        font-size: 14px;
        color: var(--rev-text-main);
        background-color: var(--rev-purple-light);
        border: 1px solid var(--rev-purple-border);
        border-radius: 8px;
        outline: none;
        box-sizing: border-box;
        transition: all 0.2s ease;
        box-shadow: inset 0 2px 4px 0 rgba(139, 92, 246, 0.05);
        font-family: 'Inter', sans-serif;
    }

    .rev-input:focus, .rev-custom-select.open .rev-select-trigger {
        border-color: var(--rev-purple);
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15), inset 0 2px 4px 0 rgba(139, 92, 246, 0.05);
    }

    /* Input Icons */
    .rev-input-icon-wrap { position: relative; }
    .rev-input-icon {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--rev-text-muted); font-size: 14px; pointer-events: none;
    }
    .rev-input-icon-wrap .rev-input { padding-left: 40px; }

    .rev-currency-symbol {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--rev-text-muted); font-size: 14px; font-weight: 500;
    }
    .rev-input.has-currency { padding-left: 30px; }

    /* Remove number arrows */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] { -moz-appearance: textfield; }

    /* Custom Dropdowns */
    .rev-custom-select {
        position: relative;
        user-select: none;
    }
    .rev-select-trigger {
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }
    .rev-select-trigger i {
        color: var(--rev-purple);
        font-size: 12px;
        transition: transform 0.3s ease;
    }
    .rev-custom-select.open .rev-select-trigger i { transform: rotate(180deg); }

    .rev-select-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        width: 100%;
        background: #ffffff;
        border: 1px solid var(--rev-purple-border);
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.15);
        z-index: 100;
        display: none;
        overflow: hidden;
        max-height: 200px;
        overflow-y: auto;
    }
    .rev-custom-select.open .rev-select-menu { display: block; }

    .rev-select-option {
        padding: 12px 16px;
        font-size: 14px;
        color: var(--rev-text-main);
        cursor: pointer;
        transition: all 0.2s;
    }
    .rev-select-option:hover {
        background-color: var(--rev-purple-light);
        color: var(--rev-purple);
        font-weight: 500;
        padding-left: 20px;
    }

    /* Footer */
    .rev-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--rev-border);
    }

    .rev-btn-cancel {
        background: #ffffff;
        color: var(--rev-text-main);
        border: 1px solid #cbd5e1;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: 0.2s;
    }
    .rev-btn-cancel:hover { background: #f1f5f9; }

    .rev-btn-create {
        background: var(--rev-purple);
        color: #ffffff;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
        box-shadow: 0 4px 10px rgba(139, 92, 246, 0.3);
    }
    .rev-btn-create:hover {
        background: var(--rev-purple-hover);
        transform: translateY(-2px);
    }
</style>

<div class="rev-page-wrapper">
    <div class="rev-modal-card">
        
        <!-- Header -->
        <div class="rev-modal-header">
            <h2>Create Revenue</h2>
            <button class="rev-close-btn" onclick="window.history.back()"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <!-- Form -->
        <form id="revenueForm">
            @csrf

            <div class="rev-form-grid">
                
                <!-- Revenue Date -->
                <div class="rev-form-group">
                    <label>Revenue Date <span class="text-danger">*</span></label>
                    <div class="rev-input-icon-wrap">
                        <i class="fa-regular fa-calendar rev-input-icon"></i>
                        <input type="text" id="revenueDate" class="rev-input" placeholder="Select Date" required>
                    </div>
                </div>

                <!-- Category Dropdown -->
                <div class="rev-form-group">
                    <label>Category <span class="text-danger">*</span></label>
                    <div class="rev-custom-select" id="categoryDropdown">
                        <div class="rev-select-trigger">
                            <span class="rev-selected-text" style="color: #94a3b8;">Select Category</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="rev-select-menu">
                            <div class="rev-select-option" data-value="Sales">Sales</div>
                            <div class="rev-select-option" data-value="Services">Services</div>
                            <div class="rev-select-option" data-value="Consulting">Consulting</div>
                        </div>
                    </div>
                </div>

                <!-- Bank Account Dropdown -->
                <div class="rev-form-group">
                    <label>Bank Account <span class="text-danger">*</span></label>
                    <div class="rev-custom-select" id="bankDropdown">
                        <div class="rev-select-trigger">
                            <span class="rev-selected-text" style="color: #94a3b8;">Select Bank Account</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="rev-select-menu">
                            <div class="rev-select-option" data-value="HBL Main">HBL Main</div>
                            <div class="rev-select-option" data-value="Meezan Bank">Meezan Bank</div>
                        </div>
                    </div>
                </div>

                <!-- Chart of Account Dropdown -->
                <div class="rev-form-group">
                    <label>Chart of Account <span class="text-danger">*</span></label>
                    <div class="rev-custom-select" id="coaDropdown">
                        <div class="rev-select-trigger">
                            <span class="rev-selected-text" style="color: #94a3b8;">Select Chart of Account</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="rev-select-menu">
                            <div class="rev-select-option" data-value="Sales Revenue">Sales Revenue</div>
                            <div class="rev-select-option" data-value="Service Revenue">Service Revenue</div>
                        </div>
                    </div>
                </div>

                <!-- Amount -->
                <div class="rev-form-group">
                    <label>Amount <span class="text-danger">*</span></label>
                    <div class="rev-input-icon-wrap">
                        <span class="rev-currency-symbol">$</span>
                        <input type="number" step="0.01" id="revenueAmount" class="rev-input has-currency" placeholder="0.00" required>
                    </div>
                </div>

                <!-- Reference Number -->
                <div class="rev-form-group">
                    <label>Reference Number</label>
                    <input type="text" id="revenueRef" class="rev-input" placeholder="Enter Reference Number">
                </div>

                <!-- Description (Full Width) -->
                <div class="rev-form-group" style="grid-column: span 2;">
                    <label>Description</label>
                    <textarea id="revenueDesc" class="rev-input" rows="3" placeholder="Enter Description" style="resize: vertical;"></textarea>
                </div>

            </div>

            <!-- Footer -->
            <div class="rev-modal-footer">
                <button type="button" class="rev-btn-cancel" onclick="window.history.back()">Cancel</button>
                <button type="submit" class="rev-btn-create">Create</button>
            </div>

        </form>
    </div>
</div>

@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- Inline JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // 1. FLATPICKR CALENDAR
            if (typeof flatpickr !== 'undefined') {
                flatpickr("#revenueDate", {
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "F j, Y",
                    defaultDate: "today",
                    disableMobile: true,
                });
            }

            // 2. CUSTOM DROPDOWNS LOGIC
            const customSelects = document.querySelectorAll('.rev-custom-select');

            customSelects.forEach(select => {
                const trigger = select.querySelector('.rev-select-trigger');
                const options = select.querySelectorAll('.rev-select-option');
                const selectedText = select.querySelector('.rev-selected-text');

                trigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    customSelects.forEach(s => {
                        if (s !== select) s.classList.remove('open');
                    });
                    select.classList.toggle('open');
                });

                options.forEach(option => {
                    option.addEventListener('click', function() {
                        let textValue = this.textContent;
                        selectedText.textContent = textValue;
                        selectedText.style.color = '#1e293b';
                        selectedText.style.fontWeight = '500';
                        select.classList.remove('open');
                    });
                });
            });

            document.addEventListener('click', function() {
                customSelects.forEach(select => select.classList.remove('open'));
            });

            // 3. FORM SUBMISSION VALIDATION
            const form = document.getElementById('revenueForm');
            if(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const categoryText = document.querySelector('#categoryDropdown .rev-selected-text').textContent;
                    const bankText = document.querySelector('#bankDropdown .rev-selected-text').textContent;
                    const coaText = document.querySelector('#coaDropdown .rev-selected-text').textContent;

                    if(categoryText === 'Select Category' || bankText === 'Select Bank Account' || coaText === 'Select Chart of Account') {
                        alert("⚠️ Please select all required dropdown fields.");
                        return;
                    }

                    alert("✅ Revenue Created Successfully! (Frontend Demo)");
                });
            }

        });
    </script>
@endsection