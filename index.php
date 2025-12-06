<?php include 'includes/db.php'; ?>
<?php include 'templates/header.php'; ?>

<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-purple-700 mb-6">Invoice App Dashboard</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Card: Create Invoice -->
        <a href="pages/create_invoice.php" class="bg-gradient-to-r from-purple-500 to-teal-400 p-6 rounded-lg shadow-lg hover:shadow-2xl transition transform hover:scale-105 text-black">
            <div class="flex items-center">
                <span class="text-4xl mr-4">📝</span>
                <div>
                    <h2 class="text-xl font-semibold mb-1">Create Invoice</h2>
                    <p>Generate a new invoice for your clients.</p>
                </div>
            </div>
        </a>

        <!-- Card: View Invoices -->
        <a href="pages/list_invoices.php" class="bg-gradient-to-r from-teal-400 to-purple-500 p-6 rounded-lg shadow-lg hover:shadow-2xl transition transform hover:scale-105 text-black">
            <div class="flex items-center">
                <span class="text-4xl mr-4">📄</span>
                <div>
                    <h2 class="text-xl font-semibold mb-1">View Invoices</h2>
                    <p>View and manage all your invoices.</p>
                </div>
            </div>
        </a>

        <!-- Card: Reports -->
        <a href="pages/report.php" class="bg-gradient-to-r from-purple-500 to-teal-400 p-6 rounded-lg shadow-lg hover:shadow-2xl transition transform hover:scale-105 text-black">
            <div class="flex items-center">
                <span class="text-4xl mr-4">📊</span>
                <div>
                    <h2 class="text-xl font-semibold mb-1">Reports</h2>
                    <p>view paid and unpaid invoices.</p>
                </div>
            </div>
        </a>
    </div>
</div>

<?php include 'templates/footer.php'; ?>