@extends('Layout.Fizadashboard')

@section('title', 'Create Purchase Invoice')
@section('page-name', 'Purchase Invoice')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_purple.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')

<!-- ========================================= -->
<!-- SIDEBAR HIDE KARNE KE LIYE STYLE (Sirf is page par) -->
<!-- ========================================= -->
<style>
    /* Yahan hum apne layout ki sidebar class ko hide kar rahe hain */
    .sidebar, .fiza-sidebar, aside, .main-sidebar, #sidebar { 
        display: none !important; 
    }
    /* Main content ko poori width de rahe hain */
    .main-content, .content-wrapper, .fiza-content, .main-panel {
        margin-left: 0 !important;
        width: 100% !important;
        padding: 0 !important;
    }

    /* =========================================
       Global Theme (Purple) - Form CSS
       ========================================= */
    :root {
        --ag-purple: #8b5cf6;
        --ag-purple-hover: #7c3aed;
        --ag-purple-light: #f5f3ff;
        --ag-purple-border: #d8b4fe;
        --ag-text-main: #1e293b;
        --ag-text-muted: #64748b;
        --ag-border: #e2e8f0;
        --ag-bg: #f8fafc;
    }

    .ag-page-wrapper { padding: 40px 20px; color: var(--ag-text-main); max-width: 1200px; margin: 0 auto; font-family: 'Inter', sans-serif; }

    /* Header */
    .ag-top-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
    .ag-breadcrumb { color: var(--ag-text-muted); font-size: 13px; margin-bottom: 8px; }
    .ag-title { margin: 0; font-size: 24px; font-weight: 600; }
    .ag-subtitle { margin: 6px 0 0 0; color: var(--ag-text-muted); font-size: 14px; }

    /* Layout */
    .ag-layout { display: flex; gap: 24px; align-items: flex-start; }
    .ag-col-left { flex: 1; min-width: 0; }
    .ag-col-right { width: 340px; flex-shrink: 0; }

    /* Cards */
    .ag-card { background: #ffffff; border: 1px solid var(--ag-border); border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
    .ag-card-header { display: flex; align-items: center; border-bottom: 1px solid var(--ag-border); padding-bottom: 16px; margin-bottom: 20px; justify-content: space-between; }
    .ag-card-header-left { display: flex; align-items: center; gap: 12px; }
    .ag-icon-box { width: 40px; height: 40px; background: var(--ag-purple-light); color: var(--ag-purple); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .ag-card-title { margin: 0; font-size: 16px; font-weight: 600; }

    /* Forms */
    .ag-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .ag-label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px; }
    .ag-input { width: 100%; padding: 12px 16px; font-size: 14px; color: var(--ag-text-main); background-color: var(--ag-purple-light); border: 1px solid var(--ag-purple-border); border-radius: 8px; outline: none; box-sizing: border-box; transition: all 0.2s ease; box-shadow: inset 0 2px 4px 0 rgba(139, 92, 246, 0.05); }
    .ag-input:focus { border-color: var(--ag-purple); background-color: #fff; box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15); }

    /* Tables */
    .table-responsive { overflow-x: auto; }
    .ag-table { width: 100%; border-collapse: collapse; }
    .ag-table th { background: #f8fafc; padding: 12px 10px; font-size: 13px; font-weight: 600; color: var(--ag-text-muted); border-bottom: 1px solid var(--ag-border); text-align: left; }
    .ag-table td { padding: 12px 10px; font-size: 14px; color: var(--ag-text-main); border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .ag-table .ag-input { padding: 8px 10px; }

    /* Buttons */
    .ag-btn-purple { background: var(--ag-purple); color: #fff; border: none; padding: 10px 24px; border-radius: 6px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: 0.2s; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.3); }
    .ag-btn-purple:hover { background: var(--ag-purple-hover); transform: translateY(-2px); }
    .ag-btn-outline { background: #fff; border: 1px solid #cbd5e1; color: #475569; padding: 10px 20px; border-radius: 6px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 14px; transition: 0.2s; }
    .ag-btn-outline:hover { background: #f1f5f9; }
    .ag-btn-add-more { display: inline-flex; align-items: center; gap: 8px; background: #ffffff; color: var(--ag-purple); border: 2px dashed var(--ag-purple-border); padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; margin-top: 15px; margin-bottom: 15px; }
    .ag-btn-add-more:hover { background: var(--ag-purple-light); border-color: var(--ag-purple); transform: translateY(-1px); }

    /* Summary */
    .ag-summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px; color: var(--ag-text-muted); }
    .ag-summary-total { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--ag-border); font-size: 18px; font-weight: 700; color: var(--ag-text-main); }
    .ag-summary-total span:last-child { color: var(--ag-purple); }

    /* Custom Quotation Dropdown */
    .quotation-custom-dropdown { position: relative; width: 100%; user-select: none; z-index: 50; }
    .quotation-custom-dropdown .dropdown-trigger { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background-color: var(--ag-purple-light); border: 1px solid var(--ag-purple-border); border-radius: 8px; color: #64748b; cursor: pointer; transition: all 0.2s ease; box-shadow: inset 0 2px 4px 0 rgba(139, 92, 246, 0.05); }
    .quotation-custom-dropdown.open .dropdown-trigger { border-color: var(--ag-purple); background-color: #ffffff; box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15); }
    .quotation-custom-dropdown .dropdown-trigger i { color: var(--ag-purple); transition: transform 0.3s ease; }
    .quotation-custom-dropdown.open .dropdown-trigger i { transform: rotate(180deg); }
    .quotation-custom-dropdown .dropdown-menu { display: none; position: absolute; top: calc(100% + 5px); left: 0; width: 100%; background: #fff; border: 1px solid var(--ag-purple-border); border-radius: 8px; box-shadow: 0 10px 25px rgba(139, 92, 246, 0.15); z-index: 100; max-height: 250px; overflow-y: auto; }
    .quotation-custom-dropdown.open .dropdown-menu { display: block; }
    .quotation-custom-dropdown .dropdown-item { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: background 0.2s; display: flex; flex-direction: column; gap: 4px; }
    .quotation-custom-dropdown .dropdown-item:hover { background: var(--ag-purple-light); }
    
    .q-item-top { display: flex; justify-content: space-between; align-items: center; }
    .q-item-number { font-size: 14px; font-weight: 600; color: var(--ag-purple); }
    .q-item-customer { font-size: 14px; font-weight: 600; color: var(--ag-text-main); }
    .q-item-details { display: flex; justify-content: space-between; font-size: 12px; color: var(--ag-text-muted); margin-top: 4px; }

    /* Quotation Details Box */
    .quotation-details-box { display: none; margin-top: 15px; padding: 15px; background: #f8fafc; border: 1px dashed var(--ag-purple-border); border-radius: 8px; }
    .quotation-details-box.show { display: block; }
    .quotation-details-box h4 { margin: 0 0 10px 0; font-size: 14px; color: var(--ag-purple); }
    .qd-row { display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 13px; color: #475569; }
    .qd-row strong { color: #1e293b; }
</style>

<!-- ========================================= -->
<!-- MAIN FORM CONTENT                         -->
<!-- ========================================= -->
<div class="ag-page-wrapper">
    
    <!-- Page Header -->
    <div class="ag-top-header">
        <div>
            <div class="ag-breadcrumb">Dashboard &gt; Purchase &gt; Create Purchase Invoice</div>
            <h1 class="ag-title">Create Purchase Invoice</h1>
            <p class="ag-subtitle">Create a new purchase invoice by entering vendor details, items, and terms.</p>
        </div>
        <a href="{{ url('/purchase-invoices') }}" class="ag-btn-outline">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="ag-layout">
        <!-- Left Column -->
        <div class="ag-col-left">
            <!-- Invoice Details Card -->
            <div class="ag-card">
                <div class="ag-card-header">
                    <div class="ag-card-header-left">
                        <div class="ag-icon-box"><i class="fa-regular fa-calendar"></i></div>
                        <h3 class="ag-card-title">Purchase Invoice Details</h3>
                    </div>
                </div>

                <div class="ag-form-grid">
                    
                    <!-- Quotation Dropdown (Full Width) -->
                    <div style="grid-column: span 2; margin-bottom: 10px;">
                        <label class="ag-label" style="color: #8b5cf6;">Load from Quotation (Optional)</label>
                        <div class="quotation-custom-dropdown" id="quotationDropdown">
                            <div class="dropdown-trigger">
                                <span class="selected-text">-- No Quotation Selected (Manual Entry) --</span>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="dropdown-menu">
                                <div class="dropdown-item" data-vendor="Ali Traders" data-to="Hassan Ali" data-from="Ali Traders" data-date="2026-12-01" data-due="2026-12-15" data-valid="2026-12-15" data-qty="50">
                                    <div class="q-item-top">
                                        <span class="q-item-number">QT-001</span>
                                        <span class="q-item-customer">Ali Traders</span>
                                    </div>
                                    <div class="q-item-details">
                                        <span>To: Hassan Ali</span>
                                        <span>Valid: 2026-12-15</span>
                                    </div>
                                </div>
                                <div class="dropdown-item" data-vendor="Global Supplies" data-to="Usman Khan" data-from="Global Supplies" data-date="2026-12-05" data-due="2026-12-20" data-valid="2026-12-20" data-qty="100">
                                    <div class="q-item-top">
                                        <span class="q-item-number">QT-002</span>
                                        <span class="q-item-customer">Global Supplies</span>
                                    </div>
                                    <div class="q-item-details">
                                        <span>To: Usman Khan</span>
                                        <span>Valid: 2026-12-20</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="quotation-details-box" id="quotationDetailsBox">
                            <h4><i class="fa-solid fa-info-circle"></i> Quotation Details</h4>
                            <div class="qd-row"><span>To:</span> <strong id="qToDisplay">-</strong></div>
                            <div class="qd-row"><span>From:</span> <strong id="qFromDisplay">-</strong></div>
                            <div class="qd-row"><span>Quotation Date:</span> <strong id="qDateDisplay">-</strong></div>
                            <div class="qd-row"><span>Valid Until:</span> <strong id="qValidDisplay">-</strong></div>
                            <div class="qd-row"><span>Quantity:</span> <strong id="qQtyDisplay">-</strong></div>
                        </div>
                    </div>

                    <!-- Invoice Date -->
                    <div>
                        <label class="ag-label">Invoice Date <span style="color:#ef4444;">*</span></label>
                        <input type="text" id="invoiceDate" class="ag-input" placeholder="Select Date" required>
                    </div>

                    <!-- Due Date -->
                    <div>
                        <label class="ag-label">Due Date <span style="color:#ef4444;">*</span></label>
                        <input type="text" id="dueDate" class="ag-input" placeholder="Select Date" required>
                    </div>

                    <!-- Vendor Name -->
                    <div>
                        <label class="ag-label">Vendor Name <span style="color:#ef4444;">*</span></label>
                        <input type="text" id="vendorName" class="ag-input" placeholder="Enter vendor name" required>
                    </div>

                    <!-- Customer (To) -->
                    <div>
                        <label class="ag-label">Customer (To)</label>
                        <input type="text" id="customerTo" class="ag-input" placeholder="Enter customer name">
                    </div>

                    <!-- Warehouse -->
                    <div>
                        <label class="ag-label">Warehouse</label>
                        <input type="text" class="ag-input" placeholder="Select Warehouse">
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="ag-label">Notes</label>
                        <textarea class="ag-input" rows="1" placeholder="Additional notes..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Items Table Card -->
            <div class="ag-card">
                <div class="ag-card-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: none; padding-bottom: 0; margin-bottom: 20px;">
                    <div class="ag-card-header-left">
                        <div class="ag-icon-box"><i class="fa-solid fa-cube"></i></div>
                        <h3 class="ag-card-title">Purchase Invoice Items</h3>
                    </div>
                    <button type="button" class="ag-btn-purple" id="add-item-btn">
                        <i class="fa-solid fa-plus"></i> Add Item
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="ag-table">
                        <thead>
                            <tr>
                                <th style="width: 25%;">Product <span style="color:#ef4444;">*</span></th>
                                <th style="width: 10%;">Qty <span style="color:#ef4444;">*</span></th>
                                <th style="width: 15%;">Unit Price <span style="color:#ef4444;">*</span></th>
                                <th style="width: 15%;">Discount %</th>
                                <th style="width: 15%;">Tax</th>
                                <th style="width: 15%;">Total</th>
                                <th style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="items-table-body">
                            <tr>
                                <td>
                                    <select class="ag-input">
                                        <option>Select Product</option>
                                        <option>Raw Material A</option>
                                        <option>Office Chair</option>
                                    </select>
                                </td>
                                <td><input type="number" class="ag-input qty-input" value="1"></td>
                                <td><input type="number" class="ag-input price-input" value="0"></td>
                                <td><input type="number" class="ag-input discount-input" value="0"></td>
                                <td><span style="color: #64748b; font-size: 13px;">No tax</span></td>
                                <td><strong class="row-total" style="color: #0f172a; font-size: 14px;">$0.00</strong></td>
                                <td style="text-align: center;">
                                    <button type="button" class="remove-row" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 4px;"><i class="fa-regular fa-trash-can"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <button type="button" class="ag-btn-add-more" id="add-another-item-btn">
                    <i class="fa-solid fa-plus"></i> Add another item
                </button>
                
                <div class="ag-bottom-bar">
                    <div class="ag-item-count" id="item-count">
                        <i class="fa-regular fa-circle-check" style="color: #7c3aed;"></i>
                        <span>1 item added</span>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <a href="{{ url('/purchase-invoices') }}" class="ag-btn-outline">Cancel</a>
                        <button type="submit" class="ag-btn-purple">Create Invoice</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="ag-col-right">
            <div class="ag-card">
                <div class="ag-card-header">
                    <div class="ag-card-header-left">
                        <div class="ag-icon-box"><i class="fa-solid fa-file-invoice"></i></div>
                        <h3 class="ag-card-title">Invoice Summary</h3>
                    </div>
                </div>
                <div class="ag-summary-row"><span>Subtotal</span><span id="summary-subtotal">$0.00</span></div>
                <div class="ag-summary-row"><span>Discount</span><span id="summary-discount" style="color: #ef4444;">-$0.00</span></div>
                <div class="ag-summary-row"><span>Tax</span><span>$0.00</span></div>
                <div class="ag-summary-total"><span>Total</span><span id="summary-total">$0.00</span></div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // 1. Dates Setup
            if (typeof flatpickr !== 'undefined') {
                flatpickr("#invoiceDate", { dateFormat: "Y-m-d", defaultDate: "today" });
                flatpickr("#dueDate", { dateFormat: "Y-m-d" });
            }

            // 2. Quotation Dropdown Logic
            const quotationDropdown = document.getElementById('quotationDropdown');
            if(quotationDropdown) {
                const qTrigger = quotationDropdown.querySelector('.dropdown-trigger');
                const qSelectedText = quotationDropdown.querySelector('.selected-text');
                const qItems = quotationDropdown.querySelectorAll('.dropdown-item');
                const vendorName = document.getElementById('vendorName');
                const customerTo = document.getElementById('customerTo');
                const invoiceDate = document.getElementById('invoiceDate');
                const dueDate = document.getElementById('dueDate');
                const detailsBox = document.getElementById('quotationDetailsBox');

                qTrigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    quotationDropdown.classList.toggle('open');
                });

                qItems.forEach(item => {
                    item.addEventListener('click', function() {
                        const vendor = this.getAttribute('data-vendor');
                        const to = this.getAttribute('data-to');
                        const from = this.getAttribute('data-from');
                        const date = this.getAttribute('data-date');
                        const due = this.getAttribute('data-due');
                        const valid = this.getAttribute('data-valid');
                        const qty = this.getAttribute('data-qty');

                        qSelectedText.textContent = this.querySelector('.q-item-number').textContent + " - " + vendor;
                        qSelectedText.style.color = "#1e293b";
                        qSelectedText.style.fontWeight = "600";
                        quotationDropdown.classList.remove('open');

                        if(vendorName) vendorName.value = vendor || "";
                        if(customerTo) customerTo.value = to || "";
                        if(invoiceDate) invoiceDate.value = date || "";
                        if(dueDate) dueDate.value = due || "";
                        
                        if(detailsBox) {
                            detailsBox.classList.add('show');
                            document.getElementById('qToDisplay').textContent = to || "-";
                            document.getElementById('qFromDisplay').textContent = from || "-";
                            document.getElementById('qDateDisplay').textContent = date || "-";
                            document.getElementById('qValidDisplay').textContent = valid || "-";
                            document.getElementById('qQtyDisplay').textContent = qty || "-";
                        }
                    });
                });

                document.addEventListener('click', function() {
                    quotationDropdown.classList.remove('open');
                });
            }

            // 3. Items Table Calculations
            const addItemBtn = document.getElementById('add-item-btn');
            const addAnotherBtn = document.getElementById('add-another-item-btn');
            const tableBody = document.getElementById('items-table-body');
            const itemCountEl = document.getElementById('item-count');
            let itemCount = 1; 

            function calculateRow(row) {
                const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                const price = parseFloat(row.querySelector('.price-input').value) || 0;
                const discount = parseFloat(row.querySelector('.discount-input').value) || 0;
                let total = (qty * price) - discount;
                if(total < 0) total = 0;
                row.querySelector('.row-total').textContent = '$' + total.toFixed(2);
                calculateGrandTotal();
            }

            function calculateGrandTotal() {
                let grandTotal = 0, totalDiscount = 0;
                document.querySelectorAll('#items-table-body tr').forEach(row => {
                    grandTotal += (parseFloat(row.querySelector('.qty-input').value) || 0) * (parseFloat(row.querySelector('.price-input').value) || 0);
                    totalDiscount += parseFloat(row.querySelector('.discount-input').value) || 0;
                });
                document.getElementById('summary-subtotal').textContent = '$' + grandTotal.toFixed(2);
                document.getElementById('summary-discount').textContent = '-$' + totalDiscount.toFixed(2);
                document.getElementById('summary-total').textContent = '$' + (grandTotal - totalDiscount).toFixed(2);
            }

            function attachRowEvents(row) {
                row.querySelector('.remove-row').addEventListener('click', function() {
                    if(document.querySelectorAll('#items-table-body tr').length > 1) {
                        row.remove(); itemCount--; updateItemCount(); calculateGrandTotal();
                    } else { alert('At least one item is required.'); }
                });
                row.querySelector('.qty-input').addEventListener('input', () => calculateRow(row));
                row.querySelector('.price-input').addEventListener('input', () => calculateRow(row));
                row.querySelector('.discount-input').addEventListener('input', () => calculateRow(row));
            }

            function updateItemCount() {
                itemCountEl.innerHTML = `<i class="fa-regular fa-circle-check" style="color: #7c3aed;"></i> <span>${itemCount} item${itemCount > 1 ? 's' : ''} added</span>`;
            }

            function createItemRow() {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><select class="ag-input"><option>Select Product</option><option>Raw Material A</option></select></td>
                    <td><input type="number" class="ag-input qty-input" value="1"></td>
                    <td><input type="number" class="ag-input price-input" value="0"></td>
                    <td><input type="number" class="ag-input discount-input" value="0"></td>
                    <td><span style="color: #64748b; font-size: 13px;">No tax</span></td>
                    <td><strong class="row-total" style="color: #0f172a; font-size: 14px;">$0.00</strong></td>
                    <td style="text-align: center;">
                        <button type="button" class="remove-row" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 4px;"><i class="fa-regular fa-trash-can"></i></button>
                    </td>
                `;
                tableBody.appendChild(tr);
                itemCount++; updateItemCount(); attachRowEvents(tr); calculateGrandTotal();
            }

            const firstRow = tableBody.querySelector('tr');
            if(firstRow) attachRowEvents(firstRow);
            if(addItemBtn) addItemBtn.addEventListener('click', createItemRow);
            if(addAnotherBtn) addAnotherBtn.addEventListener('click', createItemRow);
            calculateGrandTotal();
        });
    </script>
@endsection