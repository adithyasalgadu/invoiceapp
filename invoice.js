document.addEventListener("DOMContentLoaded", function () {

    document.addEventListener("DOMContentLoaded", function () {
        async function calculateTotal() {
            let total = 0;
            const quantities = document.querySelectorAll('input[name="quantity[]"]');
            const unitPrices = document.querySelectorAll('input[name="unit_price[]"]');
            const selectedCurrency = document.getElementById("currency").value;
            
    
            // Calculate the base total in LKR
            quantities.forEach((quantity, index) => {
                const qty = parseFloat(quantity.value) || 0;
                const price = parseFloat(unitPrices[index].value) || 0;
                total += qty * price;
            });
    
            // Convert to the selected currency if not LKR
            
            total = await convertCurrency(total, selectedCurrency);

    
            updateTotalDisplay(total, selectedCurrency);
            return total;
        }
    
        async function convertCurrency(amount, fromCurrency, toCurrency) {
            try {
                const response = await fetch(`https://api.exchangerate-api.com/v4/latest/${fromCurrency}`);
                const data = await response.json();
                if (data.rates[toCurrency]) {
                    return amount * data.rates[toCurrency];
                } else {
                    console.error("Exchange rate not found for", toCurrency);
                    return amount; // Return the same amount if conversion fails
                }
            } catch (error) {
                console.error("Error fetching exchange rates:", error);
                return amount;
            }
        }
    
        function updateTotalDisplay(total, currency) {
            const totalElement = document.getElementById("total-amount");
            const currencySymbol = getCurrencySymbol(currency);
            totalElement.innerText = `Total: ${currencySymbol}${total.toFixed(2)}`;
        }
    
        function getCurrencySymbol(currency) {
            const symbols = {
                "USD": "$", "EUR": "€", "GBP": "£", "INR": "₹", "JPY": "¥", "AUD": "$", "LKR": "LKR"
            };
            return symbols[currency] || currency;
        }
    
        // Attach event listeners
        document.querySelectorAll(".quantity-input, .unit-price-input").forEach(input => {
            input.addEventListener("input", calculateTotal);
        });
    
        document.getElementById("currency").addEventListener("change", calculateTotal);
    });
    

    function addItem() {
        const container = document.getElementById("items-container");
        const itemDiv = document.createElement("div");
        itemDiv.classList.add("item", "mb-4");

        itemDiv.innerHTML = `
            <label class="block text-gray-700">Item Name</label>
            <input type="text" name="item_name[]" class="w-full px-4 py-2 border rounded" required>
            
            <label class="block text-gray-700">Quantity</label>
            <input type="number" name="quantity[]" class="w-full px-4 py-2 border rounded quantity-input" required min="1" step="1">
            
            <label class="block text-gray-700">Unit Price</label>
            <input type="number" name="unit_price[]" class="w-full px-4 py-2 border rounded unit-price-input" required min="0.01" step="0.01">
            
            <button type="button" class="remove-item-btn text-red-500">Remove</button>
        `;

        container.appendChild(itemDiv);
        attachListeners();
    }

    function validateForm() {
        let isValid = true;
        const clientName = document.querySelector('input[name="client_name"]').value.trim();
        const clientEmail = document.querySelector('input[name="client_email"]').value.trim();
        const invoiceDate = document.querySelector('input[name="invoice_date"]').value;
        const dueDate = document.querySelector('input[name="due_date"]').value;
        const currency = document.querySelector('select[name="currency"]').value;
        const quantities = document.querySelectorAll('input[name="quantity[]"]');
        const unitPrices = document.querySelectorAll('input[name="unit_price[]"]');

        if (clientName === "" || clientEmail === "" || invoiceDate === "" || dueDate === "" || currency === "") {
            alert("Please fill in all required fields.");
            isValid = false;
        }

        quantities.forEach((quantity, index) => {
            if (parseFloat(quantity.value) <= 0 || parseFloat(unitPrices[index].value) <= 0) {
                alert("Quantity and Unit Price must be greater than 0.");
                isValid = false;
            }
        });

        return isValid;
    }

    function submitInvoice(event) {
        event.preventDefault();
        if (!validateForm()) return;

        const formData = new FormData(document.getElementById("invoice-form"));

        fetch("save_invoice.php", {
            method: "POST",
            body: formData
        })
            .then(response => response.text())
            .then(invoiceId => {
                window.location.href = "save_invoice.php?id=" + invoiceId;
            })
            .catch(error => console.error("Error:", error));
    }

    function attachListeners() {
        document.querySelectorAll(".quantity-input, .unit-price-input").forEach(input => {
            input.addEventListener("input", calculateTotal);
        });

        document.querySelectorAll(".remove-item-btn").forEach(button => {
            button.addEventListener("click", function () {
                this.parentElement.remove();
                calculateTotal();
            });
        });
    }

    document.getElementById("add-item-btn").addEventListener("click", addItem);
    document.getElementById("invoice-form").addEventListener("submit", submitInvoice);
    document.getElementById("currency").addEventListener("change", calculateTotal);

    attachListeners();
});
document.addEventListener("DOMContentLoaded", function () {
    const printBtn = document.getElementById("print-btn");

    if (!printBtn) {
        console.error("Print button not found!");
        return;
    }

    printBtn.addEventListener("click", function () {
        window.print();
    });
});


document.getElementById("print-btn").addEventListener("click", function () {
    var printContents = document.getElementById("invoice-container").innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents; // Replace body with invoice content
    document.getElementById("print-btn").style.display = "none"; // Hide button

    window.print();

    document.body.innerHTML = originalContents; // Restore original content
    location.reload();
});

