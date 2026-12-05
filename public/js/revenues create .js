document.addEventListener('DOMContentLoaded', function() {

    // =========================================
    // 1. FLATPICKR CALENDAR
    // =========================================
    if (typeof flatpickr !== 'undefined') {
        flatpickr("#revenueDate", {
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "F j, Y",
            defaultDate: "today",
            disableMobile: true,
        });
    }

    // =========================================
    // 2. CUSTOM DROPDOWNS LOGIC
    // =========================================
    const customSelects = document.querySelectorAll('.rev-custom-select');

    customSelects.forEach(select => {
        const trigger = select.querySelector('.rev-select-trigger');
        const options = select.querySelectorAll('.rev-select-option');
        const selectedText = select.querySelector('.rev-selected-text');

        // Toggle dropdown open/close
        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            customSelects.forEach(s => {
                if (s !== select) s.classList.remove('open');
            });
            select.classList.toggle('open');
        });

        // Handle option selection
        options.forEach(option => {
            option.addEventListener('click', function() {
                let textValue = this.textContent;
                selectedText.textContent = textValue;
                selectedText.style.color = '#1e293b';
                selectedText.style.fontWeight = '500';
                select.classList.remove('open');
            });
        });
    });

    // Close dropdowns if clicked outside
    document.addEventListener('click', function() {
        customSelects.forEach(select => select.classList.remove('open'));
    });

    // =========================================
    // 3. FORM SUBMISSION (Frontend Only Demo)
    // =========================================
    const form = document.getElementById('revenueForm');
    if(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Get values for validation demo
            const date = document.getElementById('revenueDate').value;
            const amount = document.getElementById('revenueAmount').value;
            
            // Validate that custom dropdowns are selected
            const categoryText = document.querySelector('#categoryDropdown .rev-selected-text').textContent;
            const bankText = document.querySelector('#bankDropdown .rev-selected-text').textContent;
            const coaText = document.querySelector('#coaDropdown .rev-selected-text').textContent;

            if(categoryText === 'Select Category' || bankText === 'Select Bank Account' || coaText === 'Select Chart of Account') {
                alert("⚠️ Please select all required dropdown fields.");
                return;
            }

            // Success
            alert("✅ Revenue Created Successfully! (Frontend Demo)");
            // window.location.href = "/revenues"; 
        });
    }

});