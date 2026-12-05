document.addEventListener('DOMContentLoaded', function() {

    const form = document.getElementById('warehouseForm');
    
    if(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Get values
            const name = document.getElementById('whName').value;
            const address = document.getElementById('whAddress').value;
            const city = document.getElementById('whCity').value;
            const zip = document.getElementById('whZip').value;
            const status = document.getElementById('whStatus').value;

            // Basic Validation
            if (!name || !address || !city || !zip) {
                alert("⚠️ Please fill all required fields.");
                return;
            }

            // Success Action
            alert(`✅ Warehouse Created Successfully!\n\nName: ${name}\nCity: ${city}`);
            
            // Wapis redirect karne ke liye
            // window.location.href = "/warehouses"; 
        });
    }
    

});