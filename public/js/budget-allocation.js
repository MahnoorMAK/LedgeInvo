document.addEventListener('DOMContentLoaded', function() {

    // 1. Custom Dropdown Logic
    const customSelects = document.querySelectorAll('.ba-custom-select');

    customSelects.forEach(select => {
        const trigger = select.querySelector('.ba-select-trigger');
        const options = select.querySelectorAll('.ba-select-option');
        const selectedText = select.querySelector('.ba-selected-text');
        
        // Find the hidden input inside the same parent group
        const hiddenInput = select.parentElement.querySelector('input[type="hidden"]');

        // Toggle dropdown
        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            customSelects.forEach(s => {
                if (s !== select) s.classList.remove('open');
            });
            select.classList.toggle('open');
        });

        // Select option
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

    // Close on outside click
    document.addEventListener('click', function() {
        customSelects.forEach(select => select.classList.remove('open'));
    });

    // 2. Form Submit
    const form = document.getElementById('budgetAllocationForm');
    if(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validation
            const budgetSelected = document.querySelector('#budgetDropdown .ba-selected-text').textContent;
            const accountSelected = document.querySelector('#accountDropdown .ba-selected-text').textContent;
            const amount = document.querySelector('input[name="allocated_amount"]').value;

            if (budgetSelected === 'Select Budget' || accountSelected === 'Select Account' || !amount) {
                alert("⚠️ Please fill all mandatory fields.");
                return;
            }

            alert("✅ Budget Allocation Created Successfully! (Frontend Demo)");
            // window.location.href = "/budget-allocations"; 
        });
    }

});