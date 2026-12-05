@extends('Layout.Fizadashboard')

@section('title', 'Create Budget Allocation')
@section('page-name', 'Budget Allocation')

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')

<style>
    /* =========================================
       Global Theme (Purple) - Inline CSS
       ========================================= */
    :root {
        --ba-purple: #8b5cf6;
        --ba-purple-hover: #7c3aed;
        --ba-purple-light: #f5f3ff;
        --ba-purple-border: #d8b4fe;
        --ba-text-main: #1e293b;
        --ba-text-muted: #94a3b8;
        --ba-border: #e2e8f0;
    }

    /* Page Wrapper (Center align like Modal) */
    .ba-modal-wrapper {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 40px 20px;
        min-height: 80vh;
        font-family: 'Inter', sans-serif;
    }

    /* Main Card */
    .ba-modal-card {
        background: #ffffff;
        width: 100%;
        max-width: 500px;
        border-radius: 12px;
        border: 1px solid var(--ba-border);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    /* Header */
    .ba-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid var(--ba-border);
    }

    .ba-modal-header h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: var(--ba-text-main);
    }

    .ba-close-btn {
        background: transparent;
        border: none;
        font-size: 20px;
        color: var(--ba-text-muted);
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
    }
    .ba-close-btn:hover { color: #ef4444; }

    /* Form */
    #budgetAllocationForm {
        padding: 24px;
    }

    .ba-form-group {
        margin-bottom: 20px;
        position: relative;
    }

    .ba-form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--ba-text-main);
        margin-bottom: 8px;
    }

    .text-danger { color: #ef4444; }

    /* 3D Inputs */
    .ba-input, .ba-select-trigger {
        width: 100%;
        padding: 12px 16px;
        font-size: 14px;
        color: var(--ba-text-main);
        background-color: var(--ba-purple-light);
        border: 1px solid var(--ba-purple-border);
        border-radius: 8px;
        outline: none;
        box-sizing: border-box;
        transition: all 0.2s ease;
        box-shadow: inset 0 2px 4px 0 rgba(139, 92, 246, 0.05);
        font-family: 'Inter', sans-serif;
    }

    .ba-input:focus, .ba-custom-select.open .ba-select-trigger {
        border-color: var(--ba-purple);
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15), inset 0 2px 4px 0 rgba(139, 92, 246, 0.05);
    }

    /* Currency Input */
    .ba-input-wrapper { position: relative; }
    .ba-currency-symbol {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ba-text-muted);
        font-size: 14px;
        font-weight: 500;
    }
    .ba-input-wrapper .ba-input { padding-left: 32px; }

    /* Remove number arrows */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] { -moz-appearance: textfield; }

    /* Custom Dropdowns */
    .ba-custom-select {
        position: relative;
        user-select: none;
    }
    .ba-select-trigger {
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }
    .ba-select-trigger i {
        color: var(--ba-purple);
        font-size: 12px;
        transition: transform 0.3s ease;
    }
    .ba-custom-select.open .ba-select-trigger i { transform: rotate(180deg); }

    .ba-select-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        width: 100%;
        background: #ffffff;
        border: 1px solid var(--ba-purple-border);
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.15);
        z-index: 100;
        display: none;
        overflow: hidden;
        max-height: 200px;
        overflow-y: auto;
    }
    .ba-custom-select.open .ba-select-menu { display: block; }

    .ba-select-option {
        padding: 12px 16px;
        font-size: 14px;
        color: var(--ba-text-main);
        cursor: pointer;
        transition: all 0.2s;
    }
    .ba-select-option:hover {
        background-color: var(--ba-purple-light);
        color: var(--ba-purple);
        font-weight: 500;
        padding-left: 20px;
    }

    /* Footer */
    .ba-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--ba-border);
    }

    .ba-btn-cancel {
        background: #ffffff;
        color: var(--ba-text-main);
        border: 1px solid #cbd5e1;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
    }
    .ba-btn-cancel:hover { background: #f1f5f9; }

    .ba-btn-create {
        background: var(--ba-purple);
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
    .ba-btn-create:hover {
        background: var(--ba-purple-hover);
        transform: translateY(-2px);
    }
</style>

<div class="ba-modal-wrapper">
    <div class="ba-modal-card">
        
        <!-- Header -->
        <div class="ba-modal-header">
            <h2>Create Budget Allocation</h2>
            <a href="{{ url()->previous() }}" class="ba-close-btn"><i class="fa-solid fa-xmark"></i></a>
        </div>

        <!-- Form -->
        <form id="budgetAllocationForm">
            @csrf

            <div class="ba-form-group">
                <label>Budget <span class="text-danger">*</span></label>
                <div class="ba-custom-select" id="budgetDropdown">
                    <div class="ba-select-trigger">
                        <span class="ba-selected-text" style="color: #94a3b8;">Select Budget</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="ba-select-menu">
                        <div class="ba-select-option" data-value="Q1 Marketing">Q1 Marketing</div>
                        <div class="ba-select-option" data-value="Q2 IT Operations">Q2 IT Operations</div>
                        <div class="ba-select-option" data-value="Annual Sales Budget">Annual Sales Budget</div>
                    </div>
                </div>
            </div>

            <div class="ba-form-group">
                <label>Account <span class="text-danger">*</span></label>
                <div class="ba-custom-select" id="accountDropdown">
                    <div class="ba-select-trigger">
                        <span class="ba-selected-text" style="color: #94a3b8;">Select Account</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="ba-select-menu">
                        <div class="ba-select-option" data-value="Advertising Expense">Advertising Expense</div>
                        <div class="ba-select-option" data-value="Software Licenses">Software Licenses</div>
                        <div class="ba-select-option" data-value="Office Supplies">Office Supplies</div>
                    </div>
                </div>
            </div>

            <div class="ba-form-group">
                <label>Allocated Amount <span class="text-danger">*</span></label>
                <div class="ba-input-wrapper">
                    <span class="ba-currency-symbol">$</span>
                    <input type="number" step="0.01" name="allocated_amount" class="ba-input" placeholder="0.00" required>
                </div>
            </div>

            <!-- Footer -->
            <div class="ba-modal-footer">
                <a href="{{ url()->previous() }}" class="ba-btn-cancel">Cancel</a>
                <button type="submit" class="ba-btn-create">Create</button>
            </div>

        </form>
    </div>
</div>

@endsection

@section('scripts')
    <!-- Inline JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // 1. Custom Dropdown Logic
            const customSelects = document.querySelectorAll('.ba-custom-select');

            customSelects.forEach(select => {
                const trigger = select.querySelector('.ba-select-trigger');
                const options = select.querySelectorAll('.ba-select-option');
                const selectedText = select.querySelector('.ba-selected-text');
                
                const hiddenInput = select.parentElement.querySelector('input[type="hidden"]');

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
                        let dataValue = this.getAttribute('data-value');

                        selectedText.textContent = textValue;
                        selectedText.style.color = '#1e293b';
                        selectedText.style.fontWeight = '500';
                        
                        if(hiddenInput) {
                            hiddenInput.value = dataValue;
                        }
                        
                        select.classList.remove('open');
                    });
                });
            });

            document.addEventListener('click', function() {
                customSelects.forEach(select => select.classList.remove('open'));
            });

            // 2. Form Submit
            const form = document.getElementById('budgetAllocationForm');
            if(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const budgetSelected = document.querySelector('#budgetDropdown .ba-selected-text').textContent;
                    const accountSelected = document.querySelector('#accountDropdown .ba-selected-text').textContent;
                    const amount = document.querySelector('input[name="allocated_amount"]').value;

                    if (budgetSelected === 'Select Budget' || accountSelected === 'Select Account' || !amount) {
                        alert("⚠️ Please fill all mandatory fields.");
                        return;
                    }

                    alert("✅ Budget Allocation Created Successfully! (Frontend Demo)");
                });
            }

        });
    </script>
@endsection