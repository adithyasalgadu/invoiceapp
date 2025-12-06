<?php
// Database connection
$conn = new mysqli("localhost", "root", "adi2001s", "invoice_app");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Paid and Unpaid invoices
$paidInvoices = $conn->query("SELECT * FROM invoices WHERE status = 'Paid'");
$unpaidInvoices = $conn->query("SELECT * FROM invoices WHERE status = 'Unpaid'");
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Report</title>
    
</head>
<style>
    /* General Styles */
    body {
        background: linear-gradient(90deg, #7b2ff7, #d3aaff, #ffffff);
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    /* Container */
    .report-container {
        max-width: 1100px;
        margin: 0 auto;
        background:  #d3aaff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .invoice-tables {
        display: flex;
        justify-content: space-between;
        /* Positions tables apart */
        gap: 20px;
        /* Adds space between tables */
    }

    /* Individual Invoice Section */
    .invoice-section {
        width: 48%;
        /* Ensures both tables fit within the container */
    }

    /* Heading Styles */
    h2 {
        text-align: center;
        font-size: 30px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    h3 {
        font-size: 25px;
        margin-bottom: 10px;
    }

    /* Paid and Unpaid Headers */
    .paid-header {
        color: #16a34a;
        text-align: center;
        /* Green */
    }

    .unpaid-header {
        color: #dc2626;
        text-align: center;
        /* Red */
    }

    /* Table Styles */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        background: white;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    /* Table Headers */
    th {
        background-color: #4b5563;
        color: white;
    }

    /* Row Colors */
    .paid-row {
        background-color: #d1fae5;
        color: #065f46;
    }

    .unpaid-row {
        background-color: #fee2e2;
        color: #b91c1c;
    }

    /* Responsive Design */
    @media screen and (max-width: 768px) {
        .invoice-tables {
            flex-direction: column;
            /* Stack tables on smaller screens */
        }

        th,
        td {
            font-size: 14px;
        }

        .invoice-section {
            width: 100%;
        }
    }
</style>
</head>
<div class="report-container">
    <h2>Invoice Report</h2>
    <div class="invoice-tables">
        <!-- Paid Invoices -->
        <div class="invoice-section">
            <h3 class="paid-header ">Paid Invoices</h3>

            <table class=" border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-green-100">
                        <th class="border p-2">Invoice No</th>
                        <th class="border p-2">Client</th>
                        <th class="border p-2">Amount</th>
                        <th class="border p-2">Date</th>
                    </tr>
                </thead>
                <tbody class="paid-row">
                    <?php while ($row = $paidInvoices->fetch_assoc()): ?>
                        <tr class="bg-white">
                            <td class="border p-2"><?= $row['invoice_number']; ?></td>
                            <td class="border p-2"><?= $row['client_name']; ?></td>
                            <td class="border p-2"><?= $row['total_amount']; ?></td>
                            <td class="border p-2"><?= $row['invoice_date']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        </div>

        <!-- Unpaid Invoices -->
        <div class="invoice-section">
            <h3 class="unpaid-header ">Unpaid Invoices</h3>

            <table class="border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-red-100">
                        <th class="border p-2">Invoice No</th>
                        <th class="border p-2">Client</th>
                        <th class="border p-2">Amount</th>
                        <th class="border p-2">Date</th>
                    </tr>
                </thead>
                <tbody class="unpaid-row">
                    <?php while ($row = $unpaidInvoices->fetch_assoc()): ?>
                        <tr class="bg-white">
                            <td class="border p-2"><?= $row['invoice_number']; ?></td>
                            <td class="border p-2"><?= $row['client_name']; ?></td>
                            <td class="border p-2"><?= $row['total_amount']; ?></td>
                            <td class="border p-2"><?= $row['invoice_date']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>


        </div>
    </div>
</div>

<?php $conn->close(); ?>