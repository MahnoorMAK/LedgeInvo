document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Initialize Calendar
    if (typeof flatpickr !== 'undefined') {
        flatpickr(".flatpickr-date", { dateFormat: "Y-m-d", defaultDate: "today" });
        flatpickr("#invoiceDate", { dateFormat: "Y-m-d", defaultDate: "today" });
        flatpickr("#dueDate", { dateFormat: "Y-m-d" });
    }

    // ==========================================
    // 2. DOCUMENT TYPE SWITCHER LOGIC
    // ==========================================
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

    // ==========================================
    // 3. INVOICE FORM LOGIC (Calculations & Rows)
    // ==========================================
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
        const isService = document.querySelector('input[name="invoiceType"][value="service"]').checked;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select class="ag-input">
                    ${isService ? 
                        `<option>Select Service</option><option>Web Dev</option>` : 
                        `<option>Select Product</option><option>Product 1</option>`}
                </select>
            </td>
            <td><input type="number" class="ag-input inv-qty" value="1"></td>
            <td><input type="number" class="ag-input inv-price" value="0"></td>
            <td><input type="number" class="ag-input inv-disc" value="0"></td>
            <td><strong class="inv-row-total">$0.00</strong></td>
            <td style="text-align:center;"><button type="button" class="remove-inv-row" style="color:red; border:none; background:none;"><i class="fa-solid fa-trash"></i></button></td>
        `;
        invTableBody.appendChild(tr);
        invRowCount++;

        tr.querySelectorAll('input').forEach(input => input.addEventListener('input', calculateInvoiceTotals));
        tr.querySelector('.remove-inv-row').addEventListener('click', () => {
            if(invTableBody.querySelectorAll('tr').length > 1) {
                tr.remove(); calculateInvoiceTotals();
            } else { alert('At least 1 item required.'); }
        });
    }

    if(addInvBtn) addInvBtn.addEventListener('click', createInvoiceRow);
    createInvoiceRow();

    // Radio button logic for Invoice
    document.querySelectorAll('input[name="invoiceType"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const header = document.getElementById('invoiceHeader');
            const isService = this.value === 'service';
            header.textContent = isService ? 'Service' : 'Product';
            
            invTableBody.querySelectorAll('tr').forEach(row => {
                row.querySelector('select').innerHTML = isService ? 
                    `<option>Select Service</option><option>Web Dev</option>` : 
                    `<option>Select Product</option><option>Product 1</option>`;
            });
        });
    });


    // ==========================================
    // 4. QUOTATION FORM LOGIC (Calculations & Rows)
    // ==========================================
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
        tr.querySelector('.remove-q-row').addEventListener('click', () => {
            if(quoteTableBody.querySelectorAll('tr').length > 1) {
                tr.remove(); calculateQuoteTotals();
            } else { alert('At least 1 item required.'); }
        });
    }

    if(addQuoteBtn) addQuoteBtn.addEventListener('click', createQuoteRow);
    createQuoteRow();

    // Initialize totals on load
    calculateInvoiceTotals();
    calculateQuoteTotals();
});