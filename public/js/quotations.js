document.addEventListener('DOMContentLoaded', function() {
    
    // 1. INITIALIZE CALENDAR
    if (typeof flatpickr !== 'undefined') {
        flatpickr("#qtDate", { dateFormat: "d-M-Y", defaultDate: "today" });
        flatpickr("#qtValidUntil", { dateFormat: "d-M-Y", defaultDate: "today" });
    }

    // 2. DYNAMIC ROW CREATION
    const addItemBtn = document.getElementById('addItemBtn');
    const tableBody = document.getElementById('itemsTableBody');
    let rowCount = 0;

    addItemBtn.addEventListener('click', function() {
        const itemSelect = document.getElementById('itemName');
        const itemName = itemSelect.value;
        const itemPrice = parseFloat(document.getElementById('itemPrice').value) || 0;
        const itemQty = parseFloat(document.getElementById('itemQty').value) || 1;
        const itemDisc = parseFloat(document.getElementById('itemDisc').value) || 0;
        const unit = document.querySelectorAll('select.qt-input')[3].value; 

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

    // 3. CALCULATE TOTALS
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

// Form Submit
function submitForm() {
    const itemRows = document.querySelectorAll('#itemsTableBody tr').length;
    if(itemRows === 0) {
        alert("⚠️ Please add at least one item to save the quotation.");
        return;
    }
    alert("✅ Quotation Saved Successfully! (Frontend Demo)");
}
document.addEventListener('DOMContentLoaded', function() {
    const cashRadio = document.querySelector('input[name="billType"][value="Cash"]'); // Assuming aapke radio ki value Cash hai
    const customerRadio = document.querySelector('input[name="billType"]:not([value="Cash"])');
    const customerSelect = document.getElementById('customerSelect');

    // Agar radio buttons ke sath values set nahi hain, toh aap unhe select kar sakti hain aise:
    const radios = document.querySelectorAll('input[name="billType"]');
    
    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            if(this.nextSibling.textContent.trim() === 'Cash A/c') {
                // Agar Cash select hua
                customerSelect.innerHTML = '<option value="Cash Customer" selected>Cash Customer</option>';
            } else {
                // Agar Customer select hua
                customerSelect.innerHTML = `
                    <option value="">Select Customer</option>
                    <option value="1">Walk-in Customer</option>
                    <option value="2">John Doe</option>
                `;
            }
        });
    });
});
