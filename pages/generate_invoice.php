<?php
include '../includes/db.php';

$invoice_id = $_GET['id'] ?? null; // Ensure id is set

if (!$invoice_id) {
    die("Invoice ID is missing.");
}

$stmt = $pdo->prepare("SELECT * FROM invoices WHERE id = ?");
$stmt->execute([$invoice_id]);
$invoice = $stmt->fetch();

if (!$invoice) {
    die("Invoice not found.");
}

$stmt = $pdo->prepare("SELECT * FROM invoice_items WHERE invoice_id = ?");
$stmt->execute([$invoice_id]);
$items = $stmt->fetchAll();

// Get payment details
$stmt = $pdo->prepare("SELECT * FROM payment_details WHERE invoice_id = ?");
$stmt->execute([$invoice_id]);
$payment = $stmt->fetch();

?>
<?php include '../templates/header.php'; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            /* margin: 0;
            padding: 0; */
            display: flex;
            flex-direction: column;
            height: 100vh;
            background: #f5f5f5;
        }

        .invoice-container {
            width: 800px;
            height: 100vh;
            margin:  auto;
            padding: 45px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Header */
        .header {
            background: linear-gradient(to right, #003366, #0057b3);
            color: white;
            padding: 25px;
            text-align: left;
            border-radius: 10px 10px 0 0;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        /* Invoice details */
        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .invoice-details div {
            width: 48%;
        }

        .invoice-details h3 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .invoice-details p {
            font-size: 14px;
            margin: 2px 0;
        }

        /* Table styling */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th, 
        .table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        .table th {
            background-color: #003366;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Subtotal and Total Section */
        .total-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
            font-size: 18px;
        }

        .total-box {
            width: 250px;
            padding: 10px;
            border: 2px solid #ddd;
            text-align: right;
            background: #f9f9f9;
        }

        .total-box p {
            margin: 2px 0;
        }

        .total-amount {
            background: #003366;
            color: white;
            padding: 10px;
            font-weight: bold;
            font-size: 20px;
            text-align: center;
            margin-top: 5px;
        }

        /* Terms & Conditions at the bottom */
        .terms {
            font-size: 14px;
            text-align: center;
            padding: 20px;
            border-top: 3px solid #ddd;
            margin-top: auto;
        
        }

        .terms p {
            font-style: italic;
        }

        /* Print Button */
        .print-btn-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        #print-btn {
            background: #003366;
            color: white;
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        #print-btn:hover {
            background: #002244;
        }

        /* Hide button when printing */
        @media print {
            #print-btn {
                display: none !important;
            }
        }

    </style>
</head>

<body>
    <div class="invoice-container">
        <!-- Invoice Header -->
        <div class="header">
            <h1>INVOICE</h1>
            <p>Invoice Number: <?= htmlspecialchars($invoice['invoice_number']) ?></p>
            <p>Date: <?= htmlspecialchars($invoice['invoice_date']) ?></p>
        </div>

        <!-- Invoice Details -->
        <div class="invoice-details">
            <div>
                <strong>BILL TO:</strong>
                <p>Client: <?= htmlspecialchars($invoice['client_name']) ?></p>
                <p>Email: <?= htmlspecialchars($invoice['client_email']) ?></p>
            </div>
            <div>
                <strong>PAYMENT INFORMATION:</strong>
                <p><strong>Bank:</strong> <?= htmlspecialchars($invoice['bank_name']) ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($invoice['account_name']) ?></p>
                <p><strong>Account:</strong> <?= htmlspecialchars($invoice['account_number']) ?></p>
            </div>
        </div>

        <!-- Invoice Table -->
        <table class="table">
            <tr>
                <th>Item/Description</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['item_name']) ?></td>
                        <td><?= htmlspecialchars($item['quantity']) ?></td>
                        <td><?= htmlspecialchars($invoice['currency']) ?> <?= number_format($item['unit_price'], 2) ?></td>
                        <td><?= htmlspecialchars($invoice['currency']) ?> <?= number_format($item['quantity'] *$item['unit_price'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Total Section -->
        <div class="total-section">
            <div class="total-box">
                
                <p class="total-amount"><strong>TOTAL: <?= htmlspecialchars($invoice['currency']) ?> <?= number_format($invoice['total_amount'], 2) ?></strong></p>
            </div>
        </div>

        <!-- Terms and Conditions -->
        <div class="terms">
            <p><strong>TERM AND CONDITIONS:</strong></p>
            <p>Payment is due 7 days from the invoice date.</p>
        </div>
    </div>

    <!-- Print Button -->
    <div class="print-btn-container">
        <button id="print-btn" onclick="window.print();">Print Invoice</button>
    </div>

</body>

<script src="../invoice.js"></script>
<?php include '../templates/footer.php'; ?>
