@extends('Layout.Fizadashboard')

@section('title', 'Create Quotation')
@section('page-name', 'Quotations')

@section('styles')
    <!-- Flatpickr Calendar CSS -->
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
        --qt-purple: #8b5cf6;
        --qt-purple-hover: #7c3aed;
        --qt-purple-light: #f5f3ff;
        --qt-purple-border: #d8b4fe;
        --qt-text-main: #1e293b;
        --qt-text-muted: #64748b;
        --qt-border: #e2e8f0;
        --qt-bg: #f8fafc;
    }

    .qt-page-wrapper { padding: 10px; font-family: 'Inter', sans-serif; color: var(--qt-text-main); }

    /* Header */
    .qt-top-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
    .qt-title { margin: 0; font-size: 24px; font-weight: 600; }
    .qt-subtitle { margin: 6px 0 0 0; color: var(--qt-text-muted); font-size: 14px; }
    .qt-btn-outline { background: #fff; border: 1px solid #cbd5e1; color: #475569; padding: 10px 20px; border-radius: 6px; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 14px; transition: 0.2s; }
    .qt-btn-outline:hover { background: #f1f5f9; }

    /* Cards */
    .qt-card { background: #fff; border: 1px solid var(--qt-border); border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
    .qt-card-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--qt-border); padding-bottom: 15px; margin-bottom: 20px; }
    .qt-card-header h3 { margin: 0; font-size: 16px; font-weight: 600; color: var(--qt-text-main); display: flex; align-items: center; gap: 8px; }
    .qt-card-header h3 i { color: var(--qt-purple); }

    /* Grid System */
    .qt-grid { display: grid; gap: 20px; }
    .qt-grid-4 { grid-template-columns: repeat(4, 1fr); }
    .qt-grid-3 { grid-template-columns: repeat(3, 1fr); }
    .qt-full-width { grid-column: span 3; }

    /* Form Elements */
    .qt-form-group label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px; }
    .qt-form-group label span { color: #ef4444; }
    .qt-input { width: 100%; padding: 10px 14px; font-size: 14px; color: var(--qt-text-main); background-color: var(--qt-purple-light); border: 1px solid var(--qt-purple-border); border-radius: 8px; outline: none; box-sizing: border-box; transition: all 0.2s ease; box-shadow: inset 0 2px 4px 0 rgba(139, 92, 246, 0.05); }
    .qt-input:focus { border-color: var(--qt-purple); background-color: #fff; box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15); }
    textarea.qt-input { resize: vertical; }

    /* Radio Group */
    .qt-radio-group { display: flex; gap: 15px; font-size: 14px; color: #475569; }
    .qt-radio-group label { display: flex; align-items: center; gap: 6px; cursor: pointer; }
    .qt-radio-group input[type="radio"] { accent-color: var(--qt-purple); width: 16px; height: 16px; }

    /* Item Entry Grid */
    .qt-item-entry-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr 80px; gap: 15px; align-items: end; margin-bottom: 20px; background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid var(--qt-border); }
    .qt-flex-end { display: flex; align-items: flex-end; height: 100%; }
    .qt-btn-add-item { background: var(--qt-purple); color: #fff; border: none; padding: 10px 15px; border-radius: 8px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: 0.2s; width: 100%; justify-content: center; font-size: 14px; }
    .qt-btn-add-item:hover { background: var(--qt-purple-hover); }

    /* Table */
    .qt-table-responsive { overflow-x: auto; }
    .qt-table { width: 100%; border-collapse: collapse; }
    .qt-table th { text-align: left; padding: 12px; font-size: 13px; font-weight: 600; color: #475569; border-bottom: 1px solid var(--qt-border); background: #f8fafc; }
    .qt-table td { padding: 12px; font-size: 14px; color: var(--qt-text-main); border-bottom: 1px solid #f1f5f9; }
    .qt-table .qt-remove-btn { background: transparent; border: none; color: #ef4444; cursor: pointer; font-size: 16px; }

    /* Footer Layout */
    .qt-layout-footer { display: flex; gap: 24px; align-items: flex-start; }
    .qt-footer-left { flex: 1; background: #fff; padding: 24px; border-radius: 12px; border: 1px solid var(--qt-border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
    .qt-footer-right { width: 400px; background: #fff; padding: 24px; border-radius: 12px; border: 1px solid var(--qt-border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }

    /* Summary */
    .qt-summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px; color: #475569; }
    .qt-total-amount { font-size: 18px; font-weight: 700; color: var(--qt-text-main); margin-top: 20px; padding-top: 20px; border-top: 2px solid var(--qt-border); }
    .qt-total-amount span:last-child { color: var(--qt-purple); }

    /* Footer Buttons */
    .qt-form-footer { display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px; }
    .qt-btn-cancel { background: #fff; color: #475569; border: 1px solid #cbd5e1; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer; transition: 0.2s; }
    .qt-btn-cancel:hover { background: #f1f5f9; }
    .qt-btn-save { background: #3b82f6; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: 0.2s; }
    .qt-btn-save:hover { background: #2563eb; }
    .qt-btn-save-purple { background: var(--qt-purple); color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 6px; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.3); transition: 0.2s; }
    .qt-btn-save-purple:hover { background: var(--qt-purple-hover); transform: translateY(-2px); }
</style>

<div class="qt-page-wrapper">
    
    <!-- Header -->
    <div class="qt-top-header">
        <div>
            <h1 class="qt-title">Create Quotation</h1>
            <p class="qt-subtitle">Generate a professional quotation for your customer.</p>
        </div>
        <a href="{{ route('quotations.index') }}" class="qt-btn-outline">
            <i class="fa-solid fa-arrow-left"></i> Back to List
        </a>
    </div>

    <form id="quotationForm">
        @csrf
        
        <!-- SECTION 1: Quotation Information -->
        <div class="qt-card">
            <div class="qt-card-header">
                <h3><i class="fa-solid fa-file-invoice"></i> Quotation Information</h3>
            </div>
            <div class="qt-grid qt-grid-4">
                <div class="qt-form-group">
                    <label>Quotation Type <span>*</span></label>
                    <select class="qt-input" required>
                        <option value="Non Tax">Non Tax</option>
                        <option value="Tax Invoice">Tax Invoice</option>
                    </select>
                </div>
                <div class="qt-form-group">
                    <label>Date <span>*</span></label>
                    <input type="text" id="qtDate" class="qt-input" placeholder="Select Date" required>
                </div>
                <div class="qt-form-group">
                    <label>Valid Until <span>*</span></label>
                    <input type="text" id="qtValidUntil" class="qt-input" placeholder="Select Date" required>
                </div>
                <div class="qt-form-group">
                    <label>Phone No. <span>*</span></label>
                    <input type="text" class="qt-input" placeholder="Enter phone no." required>
                </div>
            </div>
        </div>

        <!-- SECTION 2: Customer Details -->
       <!-- SECTION 2: Customer Details -->
<div class="qt-card">
    <div class="qt-card-header">
        <h3><i class="fa-solid fa-user"></i> Customer Details</h3>
        
        <!-- Radio Buttons with IDs for JS -->
        <div class="qt-radio-group">
            <label>
                <input type="radio" name="billType" value="cash" id="radioCash" checked> Cash A/c
            </label>
            <label>
                <input type="radio" name="billType" value="account" id="radioAccount"> Customer A/c
            </label>
        </div>
    </div>
    
    <div class="qt-grid qt-grid-3">
        <div class="qt-form-group">
            <label>Customer <span>*</span></label>
            <!-- Dropdown -->
            <select class="qt-input" required id="customerDropdown">
                <option value="Cash Customer" selected>Cash Customer</option>
            </select>
        </div>
        <div class="qt-form-group">
            <label>Customer TIN</label>
            <input type="text" class="qt-input" placeholder="Enter TIN">
        </div>
        <div class="qt-form-group">
            <label>Province</label>
            <select class="qt-input">
                <option value="Punjab">Punjab</option>
                <option value="Sindh">Sindh</option>
            </select>
        </div>
        <div class="qt-form-group qt-full-width">
            <label>Address</label>
            <input type="text" class="qt-input" placeholder="Enter full address">
        </div>
    </div>
</div>
        <!-- SECTION 3: Add Items -->
        <div class="qt-card">
            <div class="qt-card-header">
                <h3><i class="fa-solid fa-box"></i> Add Items</h3>
            </div>
            
            <div class="qt-item-entry-grid">
                <div class="qt-form-group">
                    <label>Item Name <span>*</span></label>
                    <select class="qt-input" id="itemName">
                        <option value="">Select Item</option>
                        <option value="Item 1" data-price="100">Item 1</option>
                        <option value="Item 2" data-price="250">Item 2</option>
                        <option value="Item 3" data-price="50">Item 3</option>
                    </select>
                </div>
                <div class="qt-form-group">
                    <label>Unit</label>
                    <select class="qt-input" id="itemUnit">
                        <option value="Pcs">Pcs</option>
                        <option value="Kg">Kg</option>
                    </select>
                </div>
                <div class="qt-form-group">
                    <label>Quantity <span>*</span></label>
                    <input type="number" id="itemQty" class="qt-input" value="1" min="1">
                </div>
                <div class="qt-form-group">
                    <label>Sale Price <span>*</span></label>
                    <input type="number" id="itemPrice" class="qt-input" value="0">
                </div>
                <div class="qt-form-group">
                    <label>Disc. (%)</label>
                    <input type="number" id="itemDisc" class="qt-input" value="0">
                </div>
                <div class="qt-form-group qt-flex-end">
                    <button type="button" class="qt-btn-add-item" id="addItemBtn">
                        <i class="fa-solid fa-plus"></i> Add
                    </button>
                </div>
            </div>

            <!-- Items Table -->
            <div class="qt-table-responsive">
                <table class="qt-table">
                    <thead>
                        <tr>
                            <th>S. No.</th>
                            <th>Item Name</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Price/Unit</th>
                            <th>Disc (%)</th>
                            <th>Tax</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="itemsTableBody">
                        <!-- Rows added via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SECTION 4: Summary & Footer -->
        <div class="qt-layout-footer">
            
            <!-- Left Side -->
            <div class="qt-footer-left">
                <div class="qt-form-group">
                    <label><input type="checkbox" checked> Apply Discount</label>
                    <div class="qt-inline-inputs" style="margin-top: 8px;">
                        <input type="number" id="globalDiscount" class="qt-input" placeholder="Disc %" style="width: 100px;">
                    </div>
                </div>
                <div class="qt-form-group">
                    <label>Shipping</label>
                    <input type="number" id="shippingCost" class="qt-input" value="0">
                </div>
                <div class="qt-form-group">
                    <label>Delivery Terms</label>
                    <textarea class="qt-input" rows="2" placeholder="Enter delivery terms"></textarea>
                </div>
                <div class="qt-form-group">
                    <label>Remark/Narration</label>
                    <textarea class="qt-input" rows="2" placeholder="Enter remarks"></textarea>
                </div>
            </div>

            <!-- Right Side -->
            <div class="qt-footer-right">
                <div class="qt-summary-row">
                    <span>Sub Total</span>
                    <span id="subTotal">Rs 0.00</span>
                </div>
                <div class="qt-summary-row">
                    <span>Discount</span>
                    <span id="totalDiscount" style="color: #ef4444;">- Rs 0.00</span>
                </div>
                <div class="qt-summary-row">
                    <span>Shipping</span>
                    <span id="totalShipping">Rs 0.00</span>
                </div>
                <div class="qt-summary-row qt-total-amount">
                    <span>TOTAL AMOUNT</span>
                    <span id="grandTotal">Rs 0.00</span>
                </div>
                
                <div class="qt-form-footer">
                    <button type="button" class="qt-btn-cancel" onclick="window.history.back()">Cancel</button>
                    <button type="button" class="qt-btn-save" onclick="submitForm()">
                        <i class="fa-solid fa-floppy-disk"></i> Save & Print
                    </button>
                    <button type="submit" class="qt-btn-save-purple">
                        <i class="fa-solid fa-check"></i> Save
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>

@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // 1. Initialize Calendar
            if (typeof flatpickr !== 'undefined') {
                flatpickr("#qtDate", { dateFormat: "d-M-Y", defaultDate: "today" });
                flatpickr("#qtValidUntil", { dateFormat: "d-M-Y", defaultDate: "today" });
            }

            // 2. Dynamic Row Creation
            const addItemBtn = document.getElementById('addItemBtn');
            const tableBody = document.getElementById('itemsTableBody');
            let rowCount = 0;

            addItemBtn.addEventListener('click', function() {
                const itemName = document.getElementById('itemName').value;
                const itemPrice = parseFloat(document.getElementById('itemPrice').value) || 0;
                const itemQty = parseFloat(document.getElementById('itemQty').value) || 1;
                const itemDisc = parseFloat(document.getElementById('itemDisc').value) || 0;
                const unit = document.getElementById('itemUnit').value;

                if (!itemName) {
                    alert("⚠️ Please select an item.");
                    return;
                }

                rowCount++;
                let amount = (itemQty * itemPrice);
                if (itemDisc > 0) {
                    amount = amount - (amount * (itemDisc / 100));
                }

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${rowCount}</td>
                    <td>${itemName}</td>
                    <td>${itemQty}</td>
                    <td>${unit}</td>
                    <td>Rs ${itemPrice.toFixed(2)}</td>
                    <td>${itemDisc}%</td>
                    <td>0%</td>
                    <td class="item-amount" data-raw-amount="${amount}">Rs ${amount.toFixed(2)}</td>
                    <td style="text-align:center;">
                        <button type="button" class="qt-remove-btn"><i class="fa-solid fa-trash"></i></button>
                    </td>
                `;

                tableBody.appendChild(tr);
                
                tr.querySelector('.qt-remove-btn').addEventListener('click', function() {
                    tr.remove();
                    calculateTotals();
                });

                calculateTotals();
                
                document.getElementById('itemQty').value = '1';
                document.getElementById('itemDisc').value = '0';
            });

            // 3. Calculate Totals
            const globalDiscountInput = document.getElementById('globalDiscount');
            const shippingInput = document.getElementById('shippingCost');

            function calculateTotals() {
                let subTotal = 0;
                document.querySelectorAll('.item-amount').forEach(td => {
                    subTotal += parseFloat(td.getAttribute('data-raw-amount')) || 0;
                });

                document.getElementById('subTotal').textContent = `Rs ${subTotal.toFixed(2)}`;

                let discPercent = parseFloat(globalDiscountInput.value) || 0;
                let discountAmount = subTotal * (discPercent / 100);
                document.getElementById('totalDiscount').textContent = `- Rs ${discountAmount.toFixed(2)}`;

                let shipping = parseFloat(shippingInput.value) || 0;
                document.getElementById('totalShipping').textContent = `Rs ${shipping.toFixed(2)}`;

                let grandTotal = subTotal - discountAmount + shipping;
                document.getElementById('grandTotal').textContent = `Rs ${grandTotal.toFixed(2)}`;
            }

            globalDiscountInput.addEventListener('input', calculateTotals);
            shippingInput.addEventListener('input', calculateTotals);

        });

        // 4. Form Submit
        function submitForm() {
            const itemRows = document.querySelectorAll('#itemsTableBody tr').length;
            if(itemRows === 0) {
                alert("⚠️ Please add at least one item to save the quotation.");
                return;
            }
            alert("✅ Quotation Saved Successfully! (Frontend Demo)");
        }
    </script>
@endsection