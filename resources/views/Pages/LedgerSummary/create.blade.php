@extends('Layout.Fizadashboard')

@section('title', 'Create Manual Journal Entry')
@section('page-name', 'Ledger Summary')

@section('styles')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_purple.css">
@endsection

@section('content')

<style>
    /* =========================================
       Global Purple Theme (Inline CSS)
       ========================================= */
    :root {
        --je-purple: #8b5cf6;
        --je-purple-hover: #7c3aed;
        --je-purple-light: #f5f3ff;
        --je-purple-border: #d8b4fe;
        --je-bg: #f8fafc;
        --je-border: #e2e8f0;
        --je-text-main: #0f172a;
        --je-text-muted: #64748b;
    }

    .je-page-wrapper {
        padding: 24px 10px;
        font-family: 'Inter', sans-serif;
        color: var(--je-text-main);
    }

    /* Header */
    .je-top-header {
        display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;
    }
    .je-breadcrumb { color: var(--je-text-muted); font-size: 13px; margin-bottom: 8px; }
    .je-title { margin: 0; font-size: 24px; font-weight: 600; }
    .je-subtitle { margin: 6px 0 0 0; color: var(--je-text-muted); font-size: 14px; }

    .je-btn-outline {
        background: #fff; border: 1px solid #cbd5e1; color: #475569; padding: 10px 20px;
        border-radius: 6px; font-weight: 500; cursor: pointer; text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px; font-size: 14px; transition: 0.2s;
    }
    .je-btn-outline:hover { background: #f1f5f9; border-color: #94a3b8; }

    /* Layout */
    .je-layout { display: flex; gap: 24px; align-items: flex-start; }
    .je-col-left { flex: 1; min-width: 0; }
    .je-col-right { width: 340px; flex-shrink: 0; }

    /* Cards */
    .je-card {
        background: #ffffff; border: 1px solid var(--je-border); border-radius: 12px;
        padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
    }
    .sticky-card { position: sticky; top: 20px; }

    .je-card-header {
        display: flex; align-items: center; border-bottom: 1px solid var(--je-border);
        padding-bottom: 16px; margin-bottom: 20px; justify-content: space-between;
    }
    .je-card-header-left { display: flex; align-items: center; gap: 12px; }

    /* Icon Box */
    .je-icon-box {
        width: 40px; height: 40px; background: var(--je-purple-light); color: var(--je-purple);
        border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        font-size: 18px;
    }
    .je-card-title { margin: 0; font-size: 16px; font-weight: 600; }

    /* Form Grid */
    .je-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .je-full-width { grid-column: span 2; }
    .je-label { display: block; margin-bottom: 8px; color: #334155; font-size: 13px; font-weight: 600; }
    .je-label span { color: #ef4444; }

    /* Input Icons */
    .je-input-icon-wrap { position: relative; }
    .je-input-icon {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--je-text-muted); font-size: 14px; pointer-events: none;
    }

    /* 3D Purple Inputs */
    .je-input {
        width: 100%; padding: 12px 16px; border: 1px solid var(--je-purple-border); border-radius: 8px;
        outline: none; font-size: 14px; color: #1e293b; transition: all 0.3s ease; 
        background: var(--je-purple-light); box-sizing: border-box;
        box-shadow: inset 0 2px 4px 0 rgba(139, 92, 246, 0.05); font-family: 'Inter', sans-serif;
    }
    .je-input-icon-wrap .je-input { padding-left: 40px; }
    .je-input:focus { 
        border-color: var(--je-purple); background: #fff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15), inset 0 2px 4px 0 rgba(139, 92, 246, 0.05); 
    }

    /* Table */
    .je-table-responsive { overflow-x: auto; margin-bottom: 16px; }
    .je-table { width: 100%; border-collapse: collapse; }
    .je-table th { text-align: left; padding: 12px 10px; font-size: 13px; font-weight: 600; color: #475569; border-bottom: 1px solid var(--je-border); }
    .je-table th span { color: #ef4444; }
    .je-table td { padding: 12px 10px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }

    /* Dropdown inside Table */
    .je-select {
        width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;
        outline: none; font-size: 14px; color: #1e293b; background: #fff; cursor: pointer;
    }
    .je-select:focus { border-color: var(--je-purple); box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15); }

    /* Inputs inside Table */
    .je-table-input {
        width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;
        outline: none; font-size: 14px; color: #1e293b; background: #fff; box-sizing: border-box;
    }
    .je-table-input:focus { border-color: var(--je-purple); box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15); }
    .remove-row { background: none; border: none; color: #ef4444; cursor: pointer; font-size: 16px; padding: 4px; transition: 0.2s; }
    .remove-row:hover { transform: scale(1.15); }

    /* Buttons */
    .je-btn-add-purple {
        background: var(--je-purple); color: #fff; border: none; padding: 8px 16px;
        border-radius: 6px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; font-size: 13px;
        transition: 0.2s; box-shadow: 0 2px 5px rgba(139, 92, 246, 0.3);
    }
    .je-btn-add-purple:hover { background: var(--je-purple-hover); transform: translateY(-1px); }

    .je-btn-dashed {
        width: 100%; border: 2px dashed var(--je-purple-border); background: var(--je-purple-light);
        color: var(--je-purple); padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer;
        font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 6px;
        transition: 0.2s;
    }
    .je-btn-dashed:hover { background: #ede9fe; border-color: var(--je-purple); }

    /* Footer Actions */
    .je-footer-actions {
        display: flex; justify-content: space-between; align-items: center; padding: 20px 0; margin-top: 10px;
    }
    .je-items-count { color: var(--je-purple); font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 6px; }
    .je-action-buttons { display: flex; gap: 12px; }

    .je-btn-cancel {
        background: #fff; color: #475569; border: 1px solid #cbd5e1; padding: 12px 24px;
        border-radius: 6px; font-size: 14px; font-weight: 500; text-decoration: none; transition: 0.2s;
    }
    .je-btn-cancel:hover { background: #f1f5f9; border-color: #94a3b8; }

    .je-btn-create {
        background: var(--je-purple); color: white; border: none; padding: 12px 24px;
        border-radius: 6px; font-weight: 600; cursor: pointer; transition: 0.2s;
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
    }
    .je-btn-create:hover { background: var(--je-purple-hover); transform: translateY(-2px); }

    /* Summary Box */
    .je-summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; color: #475569; font-size: 14px; }
    .je-summary-total { 
        display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding-top: 20px; 
        border-top: 1px solid var(--je-border); font-size: 16px; font-weight: 600; color: var(--je-text-main); 
    }
    .je-summary-difference {
        display: flex; justify-content: space-between; margin-top: 15px; font-size: 14px; font-weight: 500;
    }

    /* Status Badges */
    .status-badge { padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block; }
    .status-unbalanced { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .status-balanced { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .text-danger { color: #ef4444; }
</style>

<div class="je-page-wrapper">
    
    <!-- Header -->
    <div class="je-top-header">
        <div>
            <div class="je-breadcrumb">Dashboard &gt; Double Entry &gt; Ledger Summary &gt; Create Journal Entry</div>
            <h1 class="je-title">Create Manual Journal Entry</h1>
            <p class="je-subtitle">Create a new manual journal entry by specifying dates, accounts, and debit/credit line items.</p>
        </div>
        <a href="#" onclick="window.history.back(); return false;" class="je-btn-outline">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="je-layout">
        
        <!-- LEFT COLUMN -->
        <div class="je-col-left">
            
            <!-- Journal Entry Details Card -->
            <div class="je-card">
                <div class="je-card-header">
                    <div class="je-card-header-left">
                        <div class="je-icon-box">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                        <h3 class="je-card-title">Journal Entry Details</h3>
                    </div>
                </div>

                <div class="je-form-grid">
                    <div class="je-form-group">
                        <label class="je-label">Journal Date <span>*</span></label>
                        <div class="je-input-icon-wrap">
                            <i class="fa-regular fa-calendar je-input-icon"></i>
                            <input type="text" id="journalDate" class="je-input" placeholder="Select Date" required>
                        </div>
                    </div>

                    <div class="je-form-group">
                        <label class="je-label">Reference Type <span>*</span></label>
                        <input type="text" id="refTypeInput" class="je-input" placeholder="e.g., adjustment, correction" required>
                    </div>

                    <div class="je-form-group je-full-width">
                        <label class="je-label">Description <span>*</span></label>
                        <textarea id="descInput" class="je-input" rows="3" placeholder="Enter description (minimum 5 characters)..." required></textarea>
                    </div>
                </div>
            </div>

            <!-- Journal Line Items Card -->
            <div class="je-card">
                <div class="je-card-header" style="border-bottom: none; padding-bottom: 0; margin-bottom: 15px;">
                    <div class="je-card-header-left">
                        <div class="je-icon-box">
                            <i class="fa-solid fa-cube"></i>
                        </div>
                        <h3 class="je-card-title">Journal Line Items</h3>
                    </div>
                    <button type="button" class="je-btn-add-purple" id="addItemBtnTop">
                        <i class="fa-solid fa-plus"></i> Add Item
                    </button>
                </div>

                <div class="je-table-responsive">
                    <table class="je-table">
                        <thead>
                            <tr>
                                <th style="width: 30%;">Account <span>*</span></th>
                                <th style="width: 30%;">Description</th>
                                <th style="width: 15%;">Debit</th>
                                <th style="width: 15%;">Credit</th>
                                <th style="width: 10%;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="lineItemsBody">
                            <!-- Rows will be added by JS -->
                        </tbody>
                    </table>
                </div>
                
                <button type="button" class="je-btn-dashed" id="addItemBtn">
                    <i class="fa-solid fa-plus"></i> Add another item
                </button>
            </div>

            <!-- Footer Actions -->
            <div class="je-footer-actions">
                <div class="je-items-count" id="itemCount">
                    <i class="fa-regular fa-circle-check" style="color: #8b5cf6;"></i> 1 item added
                </div>
                <div class="je-action-buttons">
                    <a href="#" onclick="window.history.back(); return false;" class="je-btn-cancel">Cancel</a>
                    <button type="button" class="je-btn-create" onclick="submitForm()">Create Entry</button>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN (Summary) -->
        <div class="je-col-right">
            
            <!-- Journal Summary Card -->
            <div class="je-card sticky-card">
                <div class="je-card-header">
                    <div class="je-card-header-left">
                        <div class="je-icon-box">
                            <i class="fa-solid fa-file-invoice"></i>
                        </div>
                        <h3 class="je-card-title">Journal Summary</h3>
                    </div>
                </div>
                
                <div class="je-summary-row">
                    <span>Total Debit</span>
                    <span id="summaryDebit">$0.00</span>
                </div>
                <div class="je-summary-row">
                    <span>Total Credit</span>
                    <span id="summaryCredit">$0.00</span>
                </div>
                
                <div class="je-summary-total">
                    <div>
                        <div>Balance</div>
                        <small style="font-size: 12px; font-weight: normal; color: #64748b;">Status</small>
                    </div>
                    <span id="balanceStatus" class="status-badge status-unbalanced">Unbalanced</span>
                </div>

                <div class="je-summary-difference">
                    <span>Difference</span>
                    <span id="summaryDifference" class="text-danger">$0.00</span>
                </div>
            </div>

            <!-- Reference Details Card -->
            <div class="je-card">
                <div class="je-card-header">
                    <div class="je-card-header-left">
                        <div class="je-icon-box">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <h3 class="je-card-title">Reference Details</h3>
                    </div>
                </div>
                <div style="font-size: 13px; color: #64748b;">
                    <p style="margin-top:0;">Reference Type</p>
                    <p id="refDetailsText" style="font-weight: 500; color: #1e293b;">No reference specified.</p>
                </div>
            </div>

            <!-- Additional Notes Card -->
            <div class="je-card">
                <div class="je-card-header">
                    <div class="je-card-header-left">
                        <div class="je-icon-box">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                        <h3 class="je-card-title">Additional Notes</h3>
                    </div>
                </div>
                <div style="font-size: 13px; color: #64748b;">
                    <p style="margin-top:0;">No additional notes.</p>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection

@section('scripts')
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- Inline JS for Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // 1. FLATPICKR CALENDAR
            if (typeof flatpickr !== 'undefined') {
                flatpickr("#journalDate", {
                    dateFormat: "Y-m-d", altInput: true, altFormat: "F j, Y",
                    defaultDate: "today", disableMobile: true, position: "below",
                });
            }

            // 2. DYNAMIC ROWS
            const addItemBtnTop = document.getElementById('addItemBtnTop');
            const addItemBtn = document.getElementById('addItemBtn');
            const tableBody = document.getElementById('lineItemsBody');
            const itemCountEl = document.getElementById('itemCount');
            let rowCount = 0;

            function createRow() {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <select class="je-select account-select">
                            <option value="">Select account</option>
                            <option value="1001">1001 - Cash</option>
                            <option value="1002">1002 - Accounts Receivable</option>
                            <option value="2001">2001 - Accounts Payable</option>
                            <option value="3001">3001 - Sales Revenue</option>
                            <option value="5001">5001 - Cost of Goods Sold</option>
                        </select>
                    </td>
                    <td><input type="text" class="je-table-input line-desc" placeholder="Line item description"></td>
                    <td><input type="number" class="je-table-input debit-input" placeholder="0.00" value="0.00" step="0.01"></td>
                    <td><input type="number" class="je-table-input credit-input" placeholder="0.00" value="0.00" step="0.01"></td>
                    <td style="text-align: center;">
                        <button type="button" class="remove-row"><i class="fa-regular fa-trash-can"></i></button>
                    </td>
                `;
                tableBody.appendChild(tr);
                rowCount++;
                updateCount();
                attachEvents(tr);
                calculateTotals();
            }

            function attachEvents(row) {
                row.querySelector('.remove-row').addEventListener('click', function() {
                    if (tableBody.querySelectorAll('tr').length > 1) {
                        row.remove();
                        rowCount--;
                        updateCount();
                        calculateTotals();
                    } else {
                        alert("At least one line item is required.");
                    }
                });

                const debitInput = row.querySelector('.debit-input');
                const creditInput = row.querySelector('.credit-input');

                debitInput.addEventListener('input', function() {
                    if (this.value > 0) creditInput.value = '0.00';
                    calculateTotals();
                });

                creditInput.addEventListener('input', function() {
                    if (this.value > 0) debitInput.value = '0.00';
                    calculateTotals();
                });
            }

            function updateCount() {
                itemCountEl.innerHTML = `<i class="fa-regular fa-circle-check" style="color: #8b5cf6;"></i> ${rowCount} item${rowCount > 1 ? 's' : ''} added`;
            }

            if (addItemBtn) addItemBtn.addEventListener('click', createRow);
            if (addItemBtnTop) addItemBtnTop.addEventListener('click', createRow);

            createRow(); // Create first row

            // 3. CALCULATE TOTALS
            function calculateTotals() {
                let totalDebit = 0;
                let totalCredit = 0;

                document.querySelectorAll('#lineItemsBody tr').forEach(row => {
                    let debit = parseFloat(row.querySelector('.debit-input').value) || 0;
                    let credit = parseFloat(row.querySelector('.credit-input').value) || 0;
                    totalDebit += debit;
                    totalCredit += credit;
                });

                document.getElementById('summaryDebit').textContent = "$" + totalDebit.toFixed(2);
                document.getElementById('summaryCredit').textContent = "$" + totalCredit.toFixed(2);

                let difference = Math.abs(totalDebit - totalCredit);
                document.getElementById('summaryDifference').textContent = "$" + difference.toFixed(2);

                const statusBadge = document.getElementById('balanceStatus');
                if (totalDebit === totalCredit && totalDebit !== 0) {
                    statusBadge.textContent = "Balanced";
                    statusBadge.className = "status-badge status-balanced";
                    document.getElementById('summaryDifference').style.color = "#10b981";
                } else {
                    statusBadge.textContent = "Unbalanced";
                    statusBadge.className = "status-badge status-unbalanced";
                    document.getElementById('summaryDifference').style.color = "#ef4444";
                }
            }

            // 4. REFERENCE UPDATE
            const refTypeInput = document.getElementById('refTypeInput');
            const refDetailsText = document.getElementById('refDetailsText');

            if(refTypeInput) {
                refTypeInput.addEventListener('input', function() {
                    if(this.value.trim() !== '') {
                        refDetailsText.textContent = this.value;
                        refDetailsText.style.color = "#1e293b";
                        refDetailsText.style.fontWeight = "600";
                    } else {
                        refDetailsText.textContent = "No reference specified.";
                        refDetailsText.style.color = "#64748b";
                        refDetailsText.style.fontWeight = "normal";
                    }
                });
            }
        });

        // 5. SUBMIT FORM
        function submitForm() {
            const date = document.getElementById('journalDate').value;
            const refType = document.getElementById('refTypeInput').value;
            const desc = document.getElementById('descInput').value;

            if (!date || !refType || desc.length < 5) {
                alert("⚠️ Please fill all mandatory fields. Description must be at least 5 characters.");
                return;
            }

            let totalDebit = 0;
            let totalCredit = 0;
            document.querySelectorAll('#lineItemsBody tr').forEach(row => {
                totalDebit += parseFloat(row.querySelector('.debit-input').value) || 0;
                totalCredit += parseFloat(row.querySelector('.credit-input').value) || 0;
            });

            if (totalDebit !== totalCredit || totalDebit === 0) {
                alert("⚠️ Journal Entry is Unbalanced. Total Debit must equal Total Credit.");
                return;
            }

            alert("✅ Journal Entry Created Successfully! (Frontend Demo)");
        }
    </script>
@endsection