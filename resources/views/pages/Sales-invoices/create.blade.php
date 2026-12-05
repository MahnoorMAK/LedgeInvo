@extends('Layout.Fizadashboard')

@section('title', 'Create Document')
@section('page-name', 'Sales & Quotations')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_purple.css">
    
    <style>
        /* Global Theme */
        :root {
            --ag-purple: #8b5cf6;
            --ag-purple-light: #f5f3ff;
            --ag-border: #e2e8f0;
            --ag-text-main: #1e293b;
            --ag-text-muted: #64748b;
        }
        body { background-color: #f8fafc; }
        .ag-page-wrapper { padding: 24px 32px; font-family: 'Inter', sans-serif; color: var(--ag-text-main); max-width: 1400px; margin: 0 auto; }

        /* Header */
        .ag-top-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
        .ag-breadcrumb { color: var(--ag-text-muted); font-size: 13px; margin-bottom: 8px; }
        .ag-title { margin: 0; font-size: 24px; font-weight: 600; }
        .ag-subtitle { margin: 6px 0 0 0; color: var(--ag-text-muted); font-size: 14px; }
        .ag-btn-outline { background: #fff; border: 1px solid #cbd5e1; color: #475569; padding: 10px 20px; border-radius: 6px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 14px; transition: 0.2s; }
        .ag-btn-outline:hover { background: #f1f5f9; }

        /* Document Type Selector */
        .doc-type-wrapper {
            margin-bottom: 25px; background: #fff; padding: 20px; border-radius: 12px;
            border: 1px solid var(--ag-border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            display: flex; align-items: center; justify-content: space-between;
        }
        .doc-type-wrapper label { font-size: 16px; font-weight: 600; color: var(--ag-text-main); margin: 0; }
        .doc-select {
            padding: 12px 20px; border: 2px solid var(--ag-purple); border-radius: 8px;
            font-size: 15px; font-weight: 600; color: var(--ag-purple); background: var(--ag-purple-light);
            cursor: pointer; outline: none; transition: all 0.3s ease; width: 250px;
        }
        .doc-select:focus { box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.2); }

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
        .ag-input { width: 100%; padding: 12px 16px; font-size: 14px; color: var(--ag-text-main); background-color: var(--ag-purple-light); border: 1px solid #d8b4fe; border-radius: 8px; outline: none; box-sizing: border-box; transition: all 0.2s ease; box-shadow: inset 0 2px 4px 0 rgba(139, 92, 246, 0.05); }
        .ag-input:focus { border-color: var(--ag-purple); background-color: #fff; box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15); }

        /* Tables */
        .table-responsive { overflow-x: auto; }
        .ag-table { width: 100%; border-collapse: collapse; }
        .ag-table th { background: #f8fafc; padding: 12px 10px; font-size: 13px; font-weight: 600; color: var(--ag-text-muted); border-bottom: 1px solid var(--ag-border); text-align: left; }
        .ag-table td { padding: 12px 10px; font-size: 14px; color: var(--ag-text-main); border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .ag-table .ag-input { padding: 8px 10px; }

        /* Buttons */
        .ag-btn-purple { background: var(--ag-purple); color: #fff; border: none; padding: 10px 24px; border-radius: 6px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: 0.2s; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.3); }
        .ag-btn-purple:hover { background: #7c3aed; transform: translateY(-2px); }

        /* Summary */
        .ag-summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px; color: var(--ag-text-muted); }
        .ag-summary-total { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--ag-border); font-size: 18px; font-weight: 700; color: var(--ag-text-main); }
        .ag-summary-total span:last-child { color: var(--ag-purple); }

        /* Hide sections by default */
        #quotation-form-section { display: none; }
    </style>
@endsection

@section('content')

<div class="ag-page-wrapper">
    
    <!-- Header -->
    <div class="ag-top-header">
        <div>
            <div class="ag-breadcrumb">Dashboard &gt; Transactions &gt; Create</div>
            <h1 class="ag-title" id="main-page-title">Create Sales Invoice</h1>
            <p class="ag-subtitle" id="main-page-subtitle">Create a new sales invoice by entering the customer details, items, and terms.</p>
        </div>
        <a href="{{ url('/sales-invoices') }}" class="ag-btn-outline">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Document Type Selector -->
    <div class="doc-type-wrapper">
        <label><i class="fa-solid fa-file-invoice" style="color: #8b5cf6; margin-right: 8px;"></i> Select Document Type:</label>
        <select class="doc-select" id="documentTypeSelector">
            <option value="invoice">Sales Invoice</option>
            <option value="quotation">Quotation</option>
        </select>
    </div>

    <!-- ========================================== -->
    <!-- FORM 1: SALES INVOICE                      -->
    <!-- ========================================== -->
    <div id="invoice-form-section">
        <div class="ag-layout">
            <div class="ag-col-left">
                <div class="ag-card">
                    <div class="ag-card-header">
                        <div class="ag-card-header-left">
                            <div class="ag-icon-box"><i class="fa-regular fa-calendar"></i></div>
                            <h3 class="ag-card-title">Sales Invoice Details</h3>
                        </div>
                    </div>
                    <div class="ag-form-grid">
                        <div>
                            <label class="ag-label">Invoice Date <span style="color:#ef4444;">*</span></label>
                            <input type="text" id="invoiceDate" class="ag-input" placeholder="Select Date">
                        </div>
                        <div>
                            <label class="ag-label">Due Date <span style="color:#ef4444;">*</span></label>
                            <input type="text" id="dueDate" class="ag-input" placeholder="Select Date">
                        </div>
                        <div>
                            <label class="ag-label">Customer <span style="color:#ef4444;">*</span></label>
                            <input type="text" id="invoiceCustomer" class="ag-input" placeholder="Enter customer name">
                        </div>
                        <div>
                            <label class="ag-label">Warehouse</label>
                            <input type="text" class="ag-input" placeholder="Select Warehouse">
                        </div>
                    </div>
                </div>

                <div class="ag-card">
                    <div class="ag-card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <h3 class="ag-card-title">Sales Invoice Items</h3>
                        <button type="button" class="ag-btn-purple" id="add-invoice-item"><i class="fa-solid fa-plus"></i> Add Item</button>
                    </div>
                    <div class="table-responsive">
                        <table class="ag-table">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Product</th>
                                    <th style="width: 10%;">Qty</th>
                                    <th style="width: 15%;">Unit Price</th>
                                    <th style="width: 15%;">Discount</th>
                                    <th style="width: 15%;">Total</th>
                                    <th style="width: 5%;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="invoice-items-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="ag-col-right">
                <div class="ag-card">
                    <div class="ag-card-header"><h3 class="ag-card-title">Invoice Summary</h3></div>
                    <div class="ag-summary-row"><span>Subtotal</span><span id="inv-subtotal">$0.00</span></div>
                    <div class="ag-summary-row"><span>Discount</span><span id="inv-discount" style="color:#ef4444;">-$0.00</span></div>
                    <div class="ag-summary-total"><span>Total</span><span id="inv-total">$0.00</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- FORM 2: QUOTATION                          -->
    <!-- ========================================== -->
    <div id="quotation-form-section">
        <form id="quotationForm">
            <div class="ag-layout">
                <div class="ag-col-left">
                    <div class="ag-card">
                        <div class="ag-card-header">
                            <div class="ag-card-header-left">
                                <div class="ag-icon-box"><i class="fa-solid fa-file-signature"></i></div>
                                <h3 class="ag-card-title">Quotation Information</h3>
                            </div>
                        </div>
                        <div class="ag-form-grid">
                            <div>
                                <label class="ag-label">Quotation Number</label>
                                <input type="text" name="quotation_number" class="ag-input" value="QT-0001" readonly>
                            </div>
                            <div>
                                <label class="ag-label">Quotation Date <span style="color:#ef4444;">*</span></label>
                                <input type="text" name="quotation_date" class="ag-input flatpickr-date" required>
                            </div>
                            <div>
                                <label class="ag-label">Valid Until <span style="color:#ef4444;">*</span></label>
                                <input type="text" name="valid_until" class="ag-input flatpickr-date" required>
                            </div>
                            <div>
                                <label class="ag-label">Reference Number</label>
                                <input type="text" name="reference_number" class="ag-input" placeholder="e.g., REF-102">
                            </div>
                            <div style="grid-column: span 2;">
                                <label class="ag-label">Customer Name <span style="color:#ef4444;">*</span></label>
                                <input type="text" name="customer_name" class="ag-input" placeholder="Enter customer name" required>
                            </div>
                        </div>
                    </div>

                    <div class="ag-card">
                        <div class="ag-card-header" style="display: flex; justify-content: space-between; align-items: center;">
                            <h3 class="ag-card-title">Product Information</h3>
                            <button type="button" class="ag-btn-purple" id="add-quote-item"><i class="fa-solid fa-plus"></i> Add Item</button>
                        </div>
                        <div class="table-responsive">
                            <table class="ag-table">
                                <thead>
                                    <tr>
                                        <th style="width: 25%;">Product</th>
                                        <th style="width: 20%;">Description</th>
                                        <th style="width: 10%;">Qty</th>
                                        <th style="width: 15%;">Unit Price</th>
                                        <th style="width: 10%;">Discount</th>
                                        <th style="width: 10%;">Tax</th>
                                        <th style="width: 10%;">Total</th>
                                        <th style="width: 5%;"></th>
                                    </tr>
                                </thead>
                                <tbody id="quotation-items-body"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="ag-col-right">
                    <div class="ag-card">
                        <div class="ag-card-header"><h3 class="ag-card-title">Quotation Summary</h3></div>
                        <div class="ag-summary-row"><span>Subtotal</span><span id="quote-subtotal">$0.00</span></div>
                        <div class="ag-summary-row"><span>Discount</span><span id="quote-discount" style="color:#ef4444;">-$0.00</span></div>
                        <div class="ag-summary-row"><span>Tax</span><span id="quote-tax">$0.00</span></div>
                        <div class="ag-summary-total"><span>Grand Total</span><span id="quote-grandtotal">$0.00</span></div>
                    </div>

                    <div class="ag-card" style="margin-top: 20px;">
                        <h3 class="ag-card-title" style="margin-bottom: 15px;">Actions</h3>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <button type="submit" class="ag-btn-outline"><i class="fa-solid fa-save"></i> Save as Draft</button>
                            <button type="submit" class="ag-btn-purple"><i class="fa-solid fa-paper-plane"></i> Save & Send</button>
                            <a href="{{ url('/sales-invoices') }}" class="ag-btn-outline" style="justify-content: center; color: #ef4444; border-color: #ef4444;">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- Inline JS for 100% Working -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // 1. Initialize Calendar
            if (typeof flatpickr !== 'undefined') {
                flatpickr(".flatpickr-date", { dateFormat: "Y-m-d", defaultDate: "today" });
                flatpickr("#invoiceDate", { dateFormat: "Y-m-d", defaultDate: "today" });
                flatpickr("#dueDate", { dateFormat: "Y-m-d" });
            }

            // 2. DOCUMENT TYPE SWITCHER LOGIC
            const docSelector = document.getElementById('documentTypeSelector');
            const invoiceSection = document.getElementById('invoice-form-section');
            const quoteSection = document.getElementById('quotation-form-section');
            const pageTitle = document.getElementById('main-page-title');
            const pageSubtitle = document.getElementById('main-page-subtitle');

            if(docSelector) {
                docSelector.addEventListener('change', function() {
                    if(this.value === 'quotation') {
                        invoiceSection.style.display = 'none';
                        quoteSection.style.display = 'block';
                        pageTitle.textContent = 'Create Quotation';
                        pageSubtitle.textContent = 'Generate a professional quotation for your customer.';
                    } else {
                        invoiceSection.style.display = 'block';
                        quoteSection.style.display = 'none';
                        pageTitle.textContent = 'Create Sales Invoice';
                        pageSubtitle.textContent = 'Create a new sales invoice by entering the customer details, items, and terms.';
                    }
                });
            }

            // 3. INVOICE FORM LOGIC
            const invTableBody = document.getElementById('invoice-items-body');
            const addInvBtn = document.getElementById('add-invoice-item');
            let invRowCount = 0;

            function calculateInvoiceTotals() {
                let subtotal = 0, discountTotal = 0;
                invTableBody.querySelectorAll('tr').forEach(row => {
                    let qty = parseFloat(row.querySelector('.inv-qty').value) || 0;
                    let price = parseFloat(row.querySelector('.inv-price').value) || 0;
                    let disc = parseFloat(row.querySelector('.inv-disc').value) || 0;
                    let total = (qty * price) - disc;
                    if(total < 0) total = 0;
                    row.querySelector('.inv-row-total').textContent = '$' + total.toFixed(2);
                    subtotal += (qty * price);
                    discountTotal += disc;
                });
                document.getElementById('inv-subtotal').textContent = '$' + subtotal.toFixed(2);
                document.getElementById('inv-discount').textContent = '-$' + discountTotal.toFixed(2);
                document.getElementById('inv-total').textContent = '$' + (subtotal - discountTotal).toFixed(2);
            }

            function createInvoiceRow() {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><select class="ag-input"><option>Select Product</option></select></td>
                    <td><input type="number" class="ag-input inv-qty" value="1"></td>
                    <td><input type="number" class="ag-input inv-price" value="0"></td>
                    <td><input type="number" class="ag-input inv-disc" value="0"></td>
                    <td><strong class="inv-row-total">$0.00</strong></td>
                    <td style="text-align:center;"><button type="button" class="remove-inv-row" style="color:red; border:none; background:none;"><i class="fa-solid fa-trash"></i></button></td>
                `;
                invTableBody.appendChild(tr);
                invRowCount++;
                tr.querySelectorAll('input').forEach(input => input.addEventListener('input', calculateInvoiceTotals));
                tr.querySelector('.remove-inv-row').addEventListener('click', () => { tr.remove(); calculateInvoiceTotals(); });
            }

            if(addInvBtn) addInvBtn.addEventListener('click', createInvoiceRow);
            createInvoiceRow();

            // 4. QUOTATION FORM LOGIC
            const quoteTableBody = document.getElementById('quotation-items-body');
            const addQuoteBtn = document.getElementById('add-quote-item');
            let quoteRowCount = 0;

            function calculateQuoteTotals() {
                let subtotal = 0, discountTotal = 0, taxTotal = 0;
                quoteTableBody.querySelectorAll('tr').forEach(row => {
                    let qty = parseFloat(row.querySelector('.q-qty').value) || 0;
                    let price = parseFloat(row.querySelector('.q-price').value) || 0;
                    let disc = parseFloat(row.querySelector('.q-disc').value) || 0;
                    let tax = parseFloat(row.querySelector('.q-tax').value) || 0;
                    let total = (qty * price) - disc + tax;
                    if(total < 0) total = 0;
                    row.querySelector('.q-row-total').textContent = '$' + total.toFixed(2);
                    subtotal += (qty * price);
                    discountTotal += disc;
                    taxTotal += tax;
                });
                document.getElementById('quote-subtotal').textContent = '$' + subtotal.toFixed(2);
                document.getElementById('quote-discount').textContent = '-$' + discountTotal.toFixed(2);
                document.getElementById('quote-tax').textContent = '$' + taxTotal.toFixed(2);
                document.getElementById('quote-grandtotal').textContent = '$' + (subtotal - discountTotal + taxTotal).toFixed(2);
            }

            function createQuoteRow() {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><input type="text" name="items[${quoteRowCount}][product]" class="ag-input" placeholder="Item Name"></td>
                    <td><input type="text" name="items[${quoteRowCount}][description]" class="ag-input" placeholder="Description"></td>
                    <td><input type="number" name="items[${quoteRowCount}][quantity]" class="ag-input q-qty" value="1"></td>
                    <td><input type="number" name="items[${quoteRowCount}][unit_price]" class="ag-input q-price" value="0"></td>
                    <td><input type="number" name="items[${quoteRowCount}][discount]" class="ag-input q-disc" value="0"></td>
                    <td><input type="number" name="items[${quoteRowCount}][tax]" class="ag-input q-tax" value="0"></td>
                    <td><strong class="q-row-total">$0.00</strong></td>
                    <td style="text-align:center;"><button type="button" class="remove-q-row" style="color:red; border:none; background:none;"><i class="fa-solid fa-trash"></i></button></td>
                `;
                quoteTableBody.appendChild(tr);
                quoteRowCount++;
                tr.querySelectorAll('input').forEach(input => input.addEventListener('input', calculateQuoteTotals));
                tr.querySelector('.remove-q-row').addEventListener('click', () => { tr.remove(); calculateQuoteTotals(); });
            }

            if(addQuoteBtn) addQuoteBtn.addEventListener('click', createQuoteRow);
            createQuoteRow();

            // Initialize totals
            calculateInvoiceTotals();
            calculateQuoteTotals();
        });
    </script>
@endsection