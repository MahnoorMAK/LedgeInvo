@extends('Layout.Fizadashboard')

@section('title', 'Create Transfer')
@section('page-name', 'Transfers')

@section('styles')
    <!-- Flatpickr CSS (Calendar ke liye) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_purple.css">
    <!-- FontAwesome (Icons ke liye) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')

<style>
    /* =========================================
       Global Theme (Purple) - Inline CSS
       ========================================= */
    :root {
        --tf-purple: #8b5cf6;
        --tf-purple-hover: #7c3aed;
        --tf-purple-light: #f5f3ff;
        --tf-purple-border: #d8b4fe;
        --tf-text-main: #1e293b;
        --tf-text-muted: #94a3b8;
        --tf-border: #e2e8f0;
    }

    .tf-page-wrapper {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 40px 20px;
        min-height: 80vh;
        font-family: 'Inter', sans-serif;
    }

    /* Main Card */
    .tf-modal-card {
        background: #ffffff;
        width: 100%;
        max-width: 500px;
        border-radius: 12px;
        border: 1px solid var(--tf-border);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    /* Header */
    .tf-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid var(--tf-border);
    }

    .tf-modal-header h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: var(--tf-text-main);
    }

    .tf-close-btn {
        background: transparent;
        border: none;
        font-size: 20px;
        color: var(--tf-text-muted);
        cursor: pointer;
        transition: 0.2s;
    }
    .tf-close-btn:hover { color: #ef4444; }

    /* Form Content */
    #transferForm {
        padding: 24px;
    }

    .tf-form-group {
        margin-bottom: 20px;
        position: relative;
    }

    .tf-form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--tf-text-main);
        margin-bottom: 8px;
    }

    .text-danger { color: #ef4444; }

    /* 3D Inputs & Select Triggers */
    .tf-input, .tf-select-trigger {
        width: 100%;
        padding: 12px 16px;
        font-size: 14px;
        color: var(--tf-text-main);
        background-color: var(--tf-purple-light);
        border: 1px solid var(--tf-purple-border);
        border-radius: 8px;
        outline: none;
        box-sizing: border-box;
        transition: all 0.2s ease;
        box-shadow: inset 0 2px 4px 0 rgba(139, 92, 246, 0.05);
    }

    .tf-input:focus, .tf-custom-select:not(.disabled) .tf-select-trigger:hover {
        border-color: var(--tf-purple);
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15), inset 0 2px 4px 0 rgba(139, 92, 246, 0.05);
    }

    /* Disabled State */
    .tf-custom-select.disabled .tf-select-trigger,
    .tf-input:disabled {
        background-color: #f1f5f9;
        border-color: #e2e8f0;
        color: var(--tf-text-muted);
        cursor: not-allowed;
        box-shadow: none;
    }
    .tf-custom-select.disabled .tf-select-trigger i { color: #cbd5e1; }

    /* Input Icon */
    .tf-input-icon-wrap { position: relative; }
    .tf-input-icon {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--tf-text-muted); font-size: 14px; pointer-events: none;
    }
    .tf-input-icon-wrap .tf-input { padding-left: 40px; }

    /* Custom Dropdown */
    .tf-custom-select {
        position: relative;
        user-select: none;
    }
    .tf-select-trigger {
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }
    .tf-select-trigger i {
        color: var(--tf-purple);
        font-size: 12px;
        transition: transform 0.3s ease;
    }
    .tf-custom-select.open .tf-select-trigger {
        border-color: var(--tf-purple);
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
    }
    .tf-custom-select.open .tf-select-trigger i { transform: rotate(180deg); }

    .tf-select-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        width: 100%;
        background: #ffffff;
        border: 1px solid var(--tf-purple-border);
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.15);
        z-index: 100;
        display: none;
        overflow: hidden;
        max-height: 200px;
        overflow-y: auto;
    }
    .tf-custom-select.open .tf-select-menu { display: block; }

    .tf-select-option {
        padding: 12px 16px;
        font-size: 14px;
        color: var(--tf-text-main);
        cursor: pointer;
        transition: all 0.2s;
    }
    .tf-select-option:hover {
        background-color: var(--tf-purple-light);
        color: var(--tf-purple);
        font-weight: 500;
        padding-left: 20px;
    }

    /* Row for Quantity and Date */
    .tf-row {
        display: flex;
        gap: 16px;
    }
    .tf-col { flex: 1; }

    /* Footer */
    .tf-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--tf-border);
    }

    .tf-btn-cancel {
        background: #ffffff;
        color: var(--tf-text-main);
        border: 1px solid #cbd5e1;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: 0.2s;
    }
    .tf-btn-cancel:hover { background: #f1f5f9; }

    /* PURPLE CREATE BUTTON */
    .tf-btn-create {
        background: var(--tf-purple);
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
    .tf-btn-create:hover {
        background: var(--tf-purple-hover);
        transform: translateY(-2px);
    }
</style>

<div class="tf-page-wrapper">
    <div class="tf-modal-card">
        
        <!-- Header -->
        <div class="tf-modal-header">
            <h2>Create Transfer</h2>
            <button class="tf-close-btn" onclick="window.history.back()"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <!-- Form -->
        <form id="transferForm">
            @csrf

            <!-- From Warehouse -->
            <div class="tf-form-group">
                <label>From Warehouse</label>
                <div class="tf-custom-select" id="fromWarehouseDropdown">
                    <div class="tf-select-trigger">
                        <span class="tf-selected-text" style="color: #94a3b8;">Select warehouse</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="tf-select-menu">
                        <div class="tf-select-option" data-value="Main Warehouse">Main Warehouse</div>
                        <div class="tf-select-option" data-value="Secondary Warehouse">Secondary Warehouse</div>
                        <div class="tf-select-option" data-value="Retail Store">Retail Store</div>
                    </div>
                </div>
                <input type="hidden" id="fromWarehouseValue" required>
            </div>

            <!-- To Warehouse (Disabled initially) -->
            <div class="tf-form-group">
                <label>To Warehouse</label>
                <div class="tf-custom-select disabled" id="toWarehouseDropdown">
                    <div class="tf-select-trigger">
                        <span class="tf-selected-text" style="color: #94a3b8;">Select from warehouse first</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="tf-select-menu">
                        <div class="tf-select-option" data-value="Main Warehouse">Main Warehouse</div>
                        <div class="tf-select-option" data-value="Secondary Warehouse">Secondary Warehouse</div>
                        <div class="tf-select-option" data-value="Retail Store">Retail Store</div>
                    </div>
                </div>
                <input type="hidden" id="toWarehouseValue" required>
            </div>

            <!-- Product (Disabled initially) -->
            <div class="tf-form-group">
                <label>Product</label>
                <div class="tf-custom-select disabled" id="productDropdown">
                    <div class="tf-select-trigger">
                        <span class="tf-selected-text" style="color: #94a3b8;">Select from warehouse first</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="tf-select-menu">
                        <div class="tf-select-option" data-value="Laptop Pro">Laptop Pro</div>
                        <div class="tf-select-option" data-value="Office Chair">Office Chair</div>
                        <div class="tf-select-option" data-value="Wireless Mouse">Wireless Mouse</div>
                    </div>
                </div>
                <input type="hidden" id="productValue" required>
            </div>

            <!-- Quantity and Date Row -->
            <div class="tf-row">
                <!-- Quantity (Disabled initially) -->
                <div class="tf-form-group tf-col">
                    <label>Quantity <span class="text-danger">*</span></label>
                    <input type="number" id="quantityInput" class="tf-input" placeholder="Select product first" disabled required>
                </div>

                <!-- Date (Always enabled) -->
                <div class="tf-form-group tf-col">
                    <label>Date</label>
                    <div class="tf-input-icon-wrap">
                        <i class="fa-regular fa-calendar tf-input-icon"></i>
                        <input type="text" id="transferDate" class="tf-input" placeholder="Select Date" required>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="tf-modal-footer">
                <button type="button" class="tf-btn-cancel" onclick="window.history.back()">Cancel</button>
                <button type="submit" class="tf-btn-create">Create</button>
            </div>

        </form>
    </div>
</div>

@endsection

@section('scripts')
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- Inline JavaScript for Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // 1. Initialize Calendar
            if (typeof flatpickr !== 'undefined') {
                flatpickr("#transferDate", {
                    dateFormat: "Y-m-d", 
                    altInput: true, 
                    altFormat: "F j, Y", 
                    defaultDate: "today",
                });
            }

            // 2. Custom Dropdown Logic
            const setupDropdown = (dropdownId, hiddenInputId, onChangeCallback) => {
                const dropdown = document.getElementById(dropdownId);
                const trigger = dropdown.querySelector('.tf-select-trigger');
                const options = dropdown.querySelectorAll('.tf-select-option');
                const selectedText = dropdown.querySelector('.tf-selected-text');
                const hiddenInput = document.getElementById(hiddenInputId);

                trigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if(dropdown.classList.contains('disabled')) return; // Disabled check

                    // Close others
                    document.querySelectorAll('.tf-custom-select').forEach(d => {
                        if(d !== dropdown) d.classList.remove('open');
                    });
                    dropdown.classList.toggle('open');
                });

                options.forEach(option => {
                    option.addEventListener('click', function() {
                        let text = this.textContent;
                        let value = this.getAttribute('data-value');

                        selectedText.textContent = text;
                        selectedText.style.color = '#1e293b';
                        selectedText.style.fontWeight = '500';
                        hiddenInput.value = value;
                        
                        dropdown.classList.remove('open');
                        if(onChangeCallback) onChangeCallback(value);
                    });
                });
            };

            // 3. Dependency Logic
            setupDropdown('fromWarehouseDropdown', 'fromWarehouseValue', function(value) {
                const toWarehouseDropdown = document.getElementById('toWarehouseDropdown');
                toWarehouseDropdown.classList.remove('disabled');
                toWarehouseDropdown.querySelector('.tf-selected-text').textContent = 'Select warehouse';
                
                // Reset and disable next fields
                document.getElementById('productDropdown').classList.add('disabled');
                document.getElementById('productValue').value = '';
                document.getElementById('productDropdown').querySelector('.tf-selected-text').textContent = 'Select from warehouse first';
                document.getElementById('quantityInput').disabled = true;
                document.getElementById('quantityInput').value = '';
            });

            setupDropdown('toWarehouseDropdown', 'toWarehouseValue', function(value) {
                const productDropdown = document.getElementById('productDropdown');
                productDropdown.classList.remove('disabled');
                productDropdown.querySelector('.tf-selected-text').textContent = 'Select product';
                
                document.getElementById('quantityInput').disabled = true;
                document.getElementById('quantityInput').value = '';
            });

            setupDropdown('productDropdown', 'productValue', function(value) {
                const quantityInput = document.getElementById('quantityInput');
                quantityInput.disabled = false;
                quantityInput.placeholder = 'Enter quantity';
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', function() {
                document.querySelectorAll('.tf-custom-select').forEach(d => d.classList.remove('open'));
            });

            // 4. Form Submission
            const form = document.getElementById('transferForm');
            if(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const from = document.getElementById('fromWarehouseValue').value;
                    const to = document.getElementById('toWarehouseValue').value;
                    const product = document.getElementById('productValue').value;
                    const qty = document.getElementById('quantityInput').value;

                    if (!from || !to || !product || !qty) {
                        alert("⚠️ Please fill all mandatory fields.");
                        return;
                    }

                    if (from === to) {
                        alert("⚠️ 'From Warehouse' and 'To Warehouse' cannot be the same.");
                        return;
                    }

                    alert("✅ Transfer Created Successfully! (Frontend Demo)");
                    // window.location.href = "/transfers"; // Redirect link
                });
            }

        });
    </script>
    
       
@endsection