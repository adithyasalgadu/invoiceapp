<?php
session_start();
include '../includes/db.php';
require_once('../libs/tcpdf/tcpdf.php'); // Include the TCPDF library

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF Token validation
    if ($_POST['csrf_token'] != $_SESSION['csrf_token']) {
        die('Invalid CSRF Token');
    }

    // Get client details
    $client_name = htmlspecialchars(trim($_POST['client_name']));
    $client_email = filter_var(trim($_POST['client_email']), FILTER_SANITIZE_EMAIL);
    $invoice_date = $_POST['invoice_date'];
    $due_date = $_POST['due_date'];

    // Insert client info into the database (for example)
    $sql = "INSERT INTO invoices (client_name, client_email, invoice_date, due_date) 
            VALUES ('$client_name', '$client_email', '$invoice_date', '$due_date')";
    $conn->query($sql);
    $invoice_id = $conn->insert_id;  // Get the last inserted invoice ID

    // Insert each item into the database
    $item_names = $_POST['item_name'];
    $quantities = $_POST['quantity'];
    $unit_prices = $_POST['unit_price'];

    $total = 0;

    for ($i = 0; $i < count($item_names); $i++) {
        $item_name = htmlspecialchars(trim($item_names[$i]));
        $quantity = intval($quantities[$i]);
        $unit_price = floatval($unit_prices[$i]);

        // Insert item into the invoice_items table
        $sql_item = "INSERT INTO invoice_items (invoice_id, item_name, quantity, unit_price)
                     VALUES ('$invoice_id', '$item_name', '$quantity', '$unit_price')";
        $conn->query($sql_item);

        $total += $quantity * $unit_price;
    }

    // Generate PDF
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 12);

    // Title
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, 'Invoice - #' . $invoice_id, 0, 1, 'C');

    // Client Information
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Cell(0, 10, 'Client Name: ' . $client_name, 0, 1);
    $pdf->Cell(0, 10, 'Client Email: ' . $client_email, 0, 1);
    $pdf->Cell(0, 10, 'Invoice Date: ' . $invoice_date, 0, 1);
    $pdf->Cell(0, 10, 'Due Date: ' . $due_date, 0, 1);

    // Table header
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(100, 10, 'Item Description', 1);
    $pdf->Cell(30, 10, 'Quantity', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Unit Price', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Total Price', 1, 1, 'C');

    // Items
    $pdf->SetFont('helvetica', '', 12);
    for ($i = 0; $i < count($item_names); $i++) {
        $pdf->Cell(100, 10, $item_names[$i], 1);
        $pdf->Cell(30, 10, $quantities[$i], 1, 0, 'C');
        $pdf->Cell(30, 10, '$' . number_format($unit_prices[$i], 2), 1, 0, 'C');
        $pdf->Cell(30, 10, '$' . number_format($quantities[$i] * $unit_prices[$i], 2), 1, 1, 'C');
    }
    // Currency
    $currency = $invoice['currency'];
    $currencySymbol = getCurrencySymbol($currency);
    $pdf->Cell(40, 10, "Total: " . $currencySymbol . number_format($invoice['total_amount'], 2));

    function getCurrencySymbol($currency) {
        $symbols = [
            "USD" => "$", "EUR" => "€", "GBP" => "£", "INR" => "₹", "JPY" => "¥", "AUD" => "$", "LKR" => "LKR"
        ];
        return $symbols[$currency] ?? "$";
    }
    

    // Total amount
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(160, 10, 'Total Amount:', 0, 0, 'R');
    $pdf->Cell(30, 10, '$' . number_format($total, 2), 1, 1, 'C');

    // Output PDF
    $pdf->Output('invoice_' . $invoice_id . '.pdf', 'I');  // 'I' for inline display (open in browser)

    // Redirect or display a success message
    header('Location: invoice_confirmation.php');
    exit();
}
