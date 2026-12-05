document.addEventListener('DOMContentLoaded', function() {

    // 1. Custom Dropdown Logic
    const customSelects = document.querySelectorAll('.ba-custom-select');

    customSelects.forEach(select => {
        const trigger = select.querySelector('.ba-select-trigger');
        const options = select.querySelectorAll('.ba-select-option');
        const selectedText = select.querySelector('.ba-selected-text');

        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            customSelects.forEach(s => {
                if (s !== select) s.classList.remove('open');
            });
            select.classList.toggle('open');
        });

        options.forEach(option => {
            option.addEventListener('click', function() {
                selectedText.textContent = this.textContent;
                selectedText.style.color = '#1e293b';
                selectedText.style.fontWeight = '500';
                select.classList.remove('open');
            });
        });
    });

    document.addEventListener('click', function() {
        customSelects.forEach(select => select.classList.remove('open'));
    });

});

// 2. Submit Form (Frontend Validation Demo)
function submitForm() {
    // Simple validation demonstration
    const requiredInputs = document.querySelectorAll('.ba-input[required]');
    let isValid = true;

    requiredInputs.forEach(input => {
        if(!input.value.trim()) {
            isValid = false;
            input.style.borderColor = '#ef4444';
        } else {
            input.style.borderColor = '#d8b4fe';
        }
    });

    if(!isValid) {
        alert("⚠️ Please fill all required fields.");
        return;
    }

    alert("✅ Bank Account Created Successfully! (Frontend Demo)");
    // window.location.href = "/bank-accounts";
}