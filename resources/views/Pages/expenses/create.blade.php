@extends('Layout.Fizadashboard')

@section('title', 'Create Expense')
@section('page-name', 'Expenses')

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
        --exp-purple: #8b5cf6;
        --exp-purple-hover: #7c3aed;
        --exp-purple-light: #f5f3ff;
        --exp-purple-border: #d8b4fe;
        --exp-text-main: #1e293b;
        --exp-text-muted: #94a3b8;
        --exp-border: #e2e8f0;
    }

    .exp-page-wrapper {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 40px 20px;
        min-height: 80vh;
        font-family: 'Inter', sans-serif;
    }

    /* Main Card */
    .exp-modal-card {
        background: #ffffff;
        width: 100%;
        max-width: 700px;
        border-radius: 12px;
        border: 1px solid var(--exp-border);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    /* Header */
    .exp-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid var(--exp-border);
    }

    .exp-modal-header h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: var(--exp-text-main);
    }

    .exp-close-btn {
        background: transparent;
        border: none;
        font-size: 20px;
        color: var(--exp-text-muted);
        cursor: pointer;
        transition: 0.2s;
    }
    .exp-close-btn:hover { color: #ef4444; }

    /* Form Content */
    #expenseForm {
        padding: 24px;
    }

    .exp-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .exp-form-group {
        margin-bottom: 10px;
        position: relative;
    }

    .exp-form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--exp-text-main);
        margin-bottom: 8px;
    }

    .text-danger { color: #ef4444; }

    /* 3D Inputs & Select Triggers */
    .exp-input, .exp-select-trigger {
        width: 100%;
        padding: 12px 16px;
        font-size: 14px;
        color: var(--exp-text-main);
        background-color: var(--exp-purple-light);
        border: 1px solid var(--exp-purple-border);
        border-radius: 8px;
        outline: none;
        box-sizing: border-box;
        transition: all 0.2s ease;
        box-shadow: inset 0 2px 4px 0 rgba(139, 92, 246, 0.05);
        font-family: 'Inter', sans-serif;
    }

    .exp-input:focus, .exp-custom-select.open .exp-select-trigger {
        border-color: var(--exp-purple);
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15), inset 0 2px 4px 0 rgba(139, 92, 246, 0.05);
    }

    /* Input Icons */
    .exp-input-icon-wrap { position: relative; }
    .exp-input-icon {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--exp-text-muted); font-size: 14px; pointer-events: none;
    }
    .exp-input-icon-wrap .exp-input { padding-left: 40px; }

    .exp-currency-symbol {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--exp-text-muted); font-size: 14px; font-weight: 500;
    }
    .exp-input.has-currency { padding-left: 30px; }

    /* Remove number arrows */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] { -moz-appearance: textfield; }

    /* Custom Dropdowns */
    .exp-custom-select {
        position: relative;
        user-select: none;
    }
    .exp-select-trigger {
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }
    .exp-select-trigger i {
        color: var(--exp-purple);
        font-size: 12px;
        transition: transform 0.3s ease;
    }
    .exp-custom-select.open .exp-select-trigger i { transform: rotate(180deg); }

    .exp-select-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        width: 100%;
        background: #ffffff;
        border: 1px solid var(--exp-purple-border);
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.15);
        z-index: 100;
        display: none;
        overflow: hidden;
        max-height: 200px;
        overflow-y: auto;
    }
    .exp-custom-select.open .exp-select-menu { display: block; }

    .exp-select-option {
        padding: 12px 16px;
        font-size: 14px;
        color: var(--exp-text-main);
        cursor: pointer;
        transition: all 0.2s;
    }
    .exp-select-option:hover {
        background-color: var(--exp-purple-light);
        color: var(--exp-purple);
        font-weight: 500;
        padding-left: 20px;
    }

    /* Footer */
    .exp-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--exp-border);
    }

    .exp-btn-cancel {
        background: #ffffff;
        color: var(--exp-text-main);
        border: 1px solid #cbd5e1;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: 0.2s;
    }
    .exp-btn-cancel:hover { background: #f1f5f9; }

    .exp-btn-create {
        background: var(--exp-purple);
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
    .exp-btn-create:hover {
        background: var(--exp-purple-hover);
        transform: translateY(-2px);
    }
</style>

<div class="exp-page-wrapper">
    <div class="exp-modal-card">
        
        <!-- Header -->
        <div class="exp-modal-header">
            <h2>Create Expense</h2>
            <button class="exp-close-btn" onclick="window.history.back()"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <!-- Form -->
        <form id="expenseForm">
            @csrf

            <div class="exp-form-grid">
                
                <!-- Expense Date -->
                <div class="exp-form-group">
                    <label>Expense Date <span class="text-danger">*</span></label>
                    <div class="exp-input-icon-wrap">
                        <i class="fa-regular fa-calendar exp-input-icon"></i>
                        <input type="text" id="expenseDate" class="exp-input" placeholder="Select Date" required>
                    </div>
                </div>

                <!-- Category Dropdown -->
                <div class="exp-form-group">
                    <label>Category <span class="text-danger">*</span></label>
                    <div class="exp-custom-select" id="categoryDropdown">
                        <div class="exp-select-trigger">
                            <span class="exp-selected-text" style="color: #94a3b8;">Select Category</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="exp-select-menu">
                            <div class="exp-select-option" data-value="Office Supplies">Office Supplies</div>
                            <div class="exp-select-option" data-value="Utilities">Utilities</div>
                            <div class="exp-select-option" data-value="Travel">Travel</div>
                        </div>
                    </div>
                </div>

                <!-- Bank Account Dropdown -->
                <div class="exp-form-group">
                    <label>Bank Account <span class="text-danger">*</span></label>
                    <div class="exp-custom-select" id="bankDropdown">
                        <div class="exp-select-trigger">
                            <span class="exp-selected-text" style="color: #94a3b8;">Select Bank Account</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="exp-select-menu">
                            <div class="exp-select-option" data-value="HBL Main">HBL Main</div>
                            <div class="exp-select-option" data-value="Meezan Bank">Meezan Bank</div>
                        </div>
                    </div>
                </div>

                <!-- Chart of Account Dropdown -->
                <div class="exp-form-group">
                    <label>Chart of Account <span class="text-danger">*</span></label>
                    <div class="exp-custom-select" id="coaDropdown">
                        <div class="exp-select-trigger">
                            <span class="exp-selected-text" style="color: #94a3b8;">Select Chart of Account</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="exp-select-menu">
                            <div class="exp-select-option" data-value="Rent Expense">Rent Expense</div>
                            <div class="exp-select-option" data-value="Salary Expense">Salary Expense</div>
                        </div>
                    </div>
                </div>

                <!-- Amount -->
                <div class="exp-form-group">
                    <label>Amount <span class="text-danger">*</span></label>
                    <div class="exp-input-icon-wrap">
                        <span class="exp-currency-symbol">$</span>
                        <input type="number" step="0.01" id="expenseAmount" class="exp-input has-currency" placeholder="0.00" required>
                    </div>
                </div>

                <!-- Reference Number -->
                <div class="exp-form-group">
                    <label>Reference Number</label>
                    <input type="text" id="expenseRef" class="exp-input" placeholder="Enter Reference Number">
                </div>

                <!-- Description (Full Width) -->
                <div class="exp-form-group" style="grid-column: span 2;">
                    <label>Description</label>
                    <textarea id="expenseDesc" class="exp-input" rows="3" placeholder="Enter Description" style="resize: vertical;"></textarea>
                </div>

            </div>

            <!-- Footer -->
            <div class="exp-modal-footer">
                <button type="button" class="exp-btn-cancel" onclick="window.history.back()">Cancel</button>
                <button type="submit" class="exp-btn-create">Create</button>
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
                flatpickr("#expenseDate", {
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "F j, Y",
                    defaultDate: "today",
                    disableMobile: true,
                });
            }

            // 2. CUSTOM DROPDOWNS LOGIC
            const customSelects = document.querySelectorAll('.exp-custom-select');

            customSelects.forEach(select => {
                const trigger = select.querySelector('.exp-select-trigger');
                const options = select.querySelectorAll('.exp-select-option');
                const selectedText = select.querySelector('.exp-selected-text');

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
            const form = document.getElementById('expenseForm');
            if(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const categoryText = document.querySelector('#categoryDropdown .exp-selected-text').textContent;
                    const bankText = document.querySelector('#bankDropdown .exp-selected-text').textContent;
                    const coaText = document.querySelector('#coaDropdown .exp-selected-text').textContent;

                    if(categoryText === 'Select Category' || bankText === 'Select Bank Account' || coaText === 'Select Chart of Account') {
                        alert("⚠️ Please select all required dropdown fields.");
                        return;
                    }

                    alert("✅ Expense Created Successfully! (Frontend Demo)");
                });
            }

        });
    </script>
@endsection