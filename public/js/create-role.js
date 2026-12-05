document.addEventListener('DOMContentLoaded', function() {

    // =========================================
    // 1. TABS LOGIC
    // =========================================
    const tabs = document.querySelectorAll('.cr-tab');
    const moduleGroups = document.querySelectorAll('.cr-module-group');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Remove active from all
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            let target = this.getAttribute('data-target');
            
            // For demo, we are only showing 'general'. Hide all modules first.
            moduleGroups.forEach(module => {
                if(target === 'general') {
                    module.style.display = 'block'; // Show general for now
                } else {
                    module.style.display = 'none'; // Hide others for demo
                }
            });
        });
    });

    // =========================================
    // 2. CHECKBOX LOGIC & COUNT UPDATES
    // =========================================
    const moduleSelectAlls = document.querySelectorAll('.module-select-all');
    const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');
    const topSelectedCount = document.getElementById('topSelectedCount');

    // Function to update counts
    function updateCounts() {
        let totalSelected = 0;

        // Loop through each module group
        document.querySelectorAll('.cr-module-group').forEach(group => {
            const moduleCheckbox = group.querySelector('.module-select-all');
            const moduleCheckboxes = group.querySelectorAll('.permission-checkbox');
            const countDisplay = group.querySelector('.cr-module-count');
            
            let selectedInModule = 0;
            moduleCheckboxes.forEach(cb => {
                if(cb.checked) selectedInModule++;
            });

            // Update Module Count
            countDisplay.textContent = `${selectedInModule} / ${moduleCheckboxes.length} Selected`;

            // Update "Select All" Checkbox State
            if (selectedInModule === moduleCheckboxes.length) {
                moduleCheckbox.checked = true;
            } else {
                moduleCheckbox.checked = false;
            }

            totalSelected += selectedInModule;
        });

        // Update Top Badge
        topSelectedCount.textContent = totalSelected;
    }

    // Handle "Select All" in Module Header
    moduleSelectAlls.forEach(selectAll => {
        selectAll.addEventListener('change', function() {
            const group = this.closest('.cr-module-group');
            const checkboxes = group.querySelectorAll('.permission-checkbox');
            
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateCounts();
        });
    });

    // Handle individual Permission Checkboxes
    permissionCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateCounts);
    });

    // Initial Count
    updateCounts();

    // =========================================
    // 3. SEARCH FUNCTIONALITY
    // =========================================
    const searchInput = document.getElementById('moduleSearch');
    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let permissionItems = document.querySelectorAll('.cr-permission-item');

            permissionItems.forEach(item => {
                let text = item.textContent.toLowerCase();
                if(text.includes(filter)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });

            // Show/Hide empty modules
            document.querySelectorAll('.cr-module-group').forEach(group => {
                let visibleItems = group.querySelectorAll('.cr-permission-item[style="display: flex;"]');
                if(visibleItems.length === 0 && filter !== '') {
                    group.style.display = 'none';
                } else {
                    group.style.display = 'block';
                }
            });
        });
    }
});

// =========================================
// 4. SUBMIT FORM
// =========================================
function submitForm() {
    // Validation Check
    const name = document.querySelector('input[placeholder*="manager"]').value;
    const label = document.querySelector('input[placeholder*="Manager"]').value;
    const permissions = document.getElementById('topSelectedCount').textContent;

    if(!name || !label) {
        alert("⚠️ Please fill in Name and Label fields.");
        return;
    }

    if(permissions === "0") {
        alert("⚠️ Please select at least one permission.");
        return;
    }

    alert(`✅ Role Created Successfully!\n\nName: ${name}\nLabel: ${label}\nTotal Permissions: ${permissions}`);
    // window.location.href = "/roles"; // Redirect logic
}