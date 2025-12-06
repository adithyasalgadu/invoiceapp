<?php
include '../includes/db.php';
include '../templates/header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Input validation & sanitization
        $client_name = trim(htmlspecialchars($_POST['client_name']));
        $client_email = trim(htmlspecialchars($_POST['client_email']));
        $invoice_date = $_POST['invoice_date'];
        $due_date = $_POST['due_date'];
        $bank_name = trim(htmlspecialchars($_POST['bank_name']));
        $account_name = trim(htmlspecialchars($_POST['account_name']));
        $account_number = trim(htmlspecialchars($_POST['account_number']));
        $currency = $_POST['currency'];
        $items = $_POST['item_name'];
        $quantities = $_POST['quantity'];
        $unit_prices = $_POST['unit_price'];

        // Calculate total invoice amount
        $total_amount = 0;
        for ($i = 0; $i < count($items); $i++) {
            $total_amount += $quantities[$i] * $unit_prices[$i];
        }

        $pdo->beginTransaction();

        // Insert into invoices table
        $stmt = $pdo->prepare("INSERT INTO invoices (client_name, client_email, invoice_date, due_date, bank_name, account_name, account_number, currency, total_amount) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$client_name, $client_email, $invoice_date, $due_date, $bank_name, $account_name, $account_number, $currency, $total_amount]);

        $invoice_id = $pdo->lastInsertId();

        // Insert into invoice_items table
        $stmt = $pdo->prepare("INSERT INTO invoice_items (invoice_id, item_name, quantity, unit_price) VALUES (?, ?, ?, ?)");
        for ($i = 0; $i < count($items); $i++) {
            $stmt->execute([$invoice_id, trim(htmlspecialchars($items[$i])), $quantities[$i], $unit_prices[$i]]);
        }

        $pdo->commit();

        header("Location: generate_invoice.php?id=$invoice_id");
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<div class='text-red-500'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold text-purple-700 mb-6">Create Invoice</h1>
    <form id="invoice-form" action="" method="POST" onsubmit="return validateForm()">
        <div class="mb-4">
            <label class="block text-gray-700">Client Name</label>
            <input type="text" name="client_name" class="w-full px-4 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Client Email</label>
            <input type="email" name="client_email" class="w-full px-4 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Invoice Date</label>
            <input type="date" name="invoice_date" class="w-full px-4 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Due Date</label>
            <input type="date" name="due_date" class="w-full px-4 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Bank Name</label>
            <input type="text" name="bank_name" class="w-full px-4 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Account Name</label>
            <input type="text" name="account_name" class="w-full px-4 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Account Number</label>
            <input type="text" name="account_number" class="w-full px-4 py-2 border rounded" required>
        </div>
        <label for="currency">Select Currency:</label>
        <select id="currency" name="currency" class="w-full px-4 py-2 border rounded">
            <option value="USD">$ - US Dollar</option>
            <option value="EUR">€ - Euro</option>
            <option value="GBP">£ - British Pound</option>
            <option value="INR">₹ - Indian Rupee</option>
            <option value="JPY">¥ - Japanese Yen</option>
            <option value="AUD">$ - Australian Dollar</option>
            <option value="LKR">LKR - Sri Lankan Rupee</option>
        </select>

        <div id="items-container">
            <div class="item mb-4">
                <label class="block text-gray-700">Item Name</label>
                <input type="text" name="item_name[]" class="w-full px-4 py-2 border rounded" required>
                <label class="block text-gray-700">Quantity</label>
                <input type="number" name="quantity[]" class="w-full px-4 py-2 border rounded quantity" required min="1" oninput="calculateTotal()">
                <label class="block text-gray-700">Unit Price</label>
                <input type="number" name="unit_price[]" class="w-full px-4 py-2 border rounded unit-price" required step="any" oninput="calculateTotal()">
            </div>
        </div>
        
        <button type="button" id="add-item-btn" onclick="addItem()" class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Add Item</button>
        <div id="total-amount" class="mt-4 text-xl text-purple-600">Total: 0.00</div>
        <button type="submit" name="save_invoice" class="bg-green-500 text-white px-4 py-2 rounded mt-4">Save Invoice</button>
    </form>
</div>

<script>
    function addItem() {
        const container = document.getElementById('items-container');
        const itemDiv = document.createElement('div');
        itemDiv.classList.add('item', 'mb-4');
        itemDiv.innerHTML = `
            <label class="block text-gray-700">Item Name</label>
            <input type="text" name="item_name[]" class="w-full px-4 py-2 border rounded" required>
            <label class="block text-gray-700">Quantity</label>
            <input type="number" name="quantity[]" class="w-full px-4 py-2 border rounded quantity" required min="1" oninput="calculateTotal()">
            <label class="block text-gray-700">Unit Price</label>
            <input type="number" name="unit_price[]" class="w-full px-4 py-2 border rounded unit-price" required step="any" oninput="calculateTotal()">
        `;
        container.appendChild(itemDiv);

        // After adding the new item, call calculateTotal to ensure the total is updated
        calculateTotal();
    }

    function calculateTotal() {
        let total = 0;
        const quantities = document.querySelectorAll('.quantity');
        const prices = document.querySelectorAll('.unit-price');

        for (let i = 0; i < quantities.length; i++) {
            let quantity = parseFloat(quantities[i].value) || 0;
            let price = parseFloat(prices[i].value) || 0;
            total += quantity * price;
        }

        document.getElementById('total-amount').innerText = `Total: ${total.toFixed(2)}`;
    }

    function validateForm() {
        const form = document.getElementById('invoice-form');
        const email = form.client_email.value;
        const validEmailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!validEmailPattern.test(email)) {
            alert("Please enter a valid email address.");
            return false;
        }

        return true;
    }

    // Attach event listeners to existing input fields
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.quantity, .unit-price').forEach(input => {
            input.addEventListener('input', calculateTotal);
        });
    });
</script>

<?php include '../templates/footer.php'; ?>
