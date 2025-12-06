<?php
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Start transaction
        $pdo->beginTransaction();

        // Capture invoice details
        $client_name = $_POST['client_name'];
        $client_email = $_POST['client_email'];
        $invoice_date = $_POST['invoice_date'];
        $due_date = $_POST['due_date'];
        $bank_name = $_POST['bank_name'];
        $account_name = $_POST['account_name'];
        $account_number = $_POST['account_number'];
        $currency = $_POST['currency'];

        // Calculate total amount
        $total_amount = 0;
        foreach ($_POST['quantity'] as $index => $qty) {
            $total_amount += $qty * $_POST['unit_price'][$index];
        }

        // Insert invoice data
        $stmt = $pdo->prepare("INSERT INTO invoices (client_name, client_email, invoice_date, due_date, bank_name, account_name, account_number, currency, total_amount) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$client_name, $client_email, $invoice_date, $due_date, $bank_name, $account_name, $account_number, $currency, $total_amount]);

        // Get last inserted invoice ID
        $invoice_id = $pdo->lastInsertId();

        // Insert invoice items
        $stmt = $pdo->prepare("INSERT INTO invoice_items (invoice_id, item_name, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?)");
        foreach ($_POST['item_name'] as $index => $item_name) {
            $quantity = $_POST['quantity'][$index];
            $unit_price = $_POST['unit_price'][$index];
            $total_price = $quantity * $unit_price;

            $stmt->execute([$invoice_id, $item_name, $quantity, $unit_price, $total_price]);
        }

        // Commit transaction
        $pdo->commit();

        // Redirect to success page
        header("Location: invoice_success.php?id=" . $invoice_id);
        exit();
    } catch (Exception $e) {
        // Rollback transaction if error occurs
        $pdo->rollBack();
        die("Error: " . $e->getMessage());
    }
} else {
    die("Invalid request.");
}
?>
