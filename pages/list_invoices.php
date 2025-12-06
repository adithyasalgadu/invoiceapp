<?php
include '../includes/db.php';

$stmt = $pdo->query("SELECT * FROM invoices");
// $result = $conn->query($query);
$invoices = $stmt->fetchAll();
?>

<?php include '../templates/header.php'; ?>

<div class="container mx-auto p-4 bg-white shadow-lg rounded-lg"> 
    <h1 class="text-4xl font-bold mb-4 text-center">Invoices</h1>
    
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-300 shadow-lg">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border border-gray-300 p-3 text-center">Invoice No</th>
                    <th class="border border-gray-300 p-3 text-center">Client Name</th>
                    <th class="border border-gray-300 p-3 text-center">Email</th>
                    <th class="border border-gray-300 p-3 text-center">Date</th>
                    <th class="border border-gray-300 p-3 text-center">Currency</th>
                    <th class="border border-gray-300 p-3 text-center">Total Amount</th>
                    <th class="border border-gray-300 p-3 text-center">Status</th>
                    <th class="border border-gray-300 p-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoices as $invoice): ?>
                    <tr class="border border-gray-300 hover:bg-gray-50">
                        <td class="border border-gray-300 p-3"><?= htmlspecialchars($invoice['invoice_number']) ?></td>
                        <td class="border border-gray-300 p-3"><?= htmlspecialchars($invoice['client_name']) ?></td>
                        <td class="border border-gray-300 p-3"><?= htmlspecialchars($invoice['client_email']) ?></td>
                        <td class="border border-gray-300 p-3"><?= htmlspecialchars($invoice['invoice_date']) ?></td>
                        <td class="border border-gray-300 p-3"><?= htmlspecialchars($invoice['currency']) ?></td>
                        <td class="border border-gray-300 p-3 font-semibold">$<?= number_format($invoice['total_amount'], 2) ?></td>
                        <td class="border border-gray-300 p-2"><?= $invoice['status'] ?></td>
                        <td class="border border-gray-300 p-3 flex space-x-2">
                            <a href="view_invoice.php?id=<?= $invoice['id'] ?>" class="text-blue-500 hover:underline">View</a>
                            <a href="edit_invoice.php?id=<?= $invoice['id'] ?>" class="text-green-500 hover:underline">Edit</a>
                            <a href="delete_invoice.php?id=<?= $invoice['id'] ?>" class="text-red-500 hover:underline" onclick="return confirm('Are you sure you want to delete this invoice?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../invoice.js"></script>
<?php include '../templates/footer.php'; ?>
