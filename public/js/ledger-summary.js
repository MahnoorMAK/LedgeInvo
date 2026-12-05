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