<?php
// Session validation
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Get module slug
$mod_slug = 'payments';

// Get current user
$current_user = $_SESSION['user_id'];

// Get payment methods
$payment_methods = $db->query("SELECT * FROM payment_methods")->fetchAll();

// Get payment statuses
$payment_statuses = $db->query("SELECT * FROM payment_statuses")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-5xl mx-auto p-4 pt-6 md:p-6 lg:p-8 bg-white rounded shadow-md">
        <h2 class="mb-4 text-lg font-bold text-sky-500">Create Payment</h2>
        <form id="create-payment-form">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="payment_method" class="block text-sm font-medium text-slate-700">Payment Method</label>
                    <select id="payment_method" name="payment_method" class="mt-1 block w-full py-2 pl-3 pr-10 text-base text-slate-700 border-gray-300 rounded-md focus:outline-none focus:ring-sky-500 focus:border-sky-500 sm:text-sm">
                        <?php foreach ($payment_methods as $method) : ?>
                            <option value="<?php echo $method['id']; ?>"><?php echo $method['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="payment_status" class="block text-sm font-medium text-slate-700">Payment Status</label>
                    <select id="payment_status" name="payment_status" class="mt-1 block w-full py-2 pl-3 pr-10 text-base text-slate-700 border-gray-300 rounded-md focus:outline-none focus:ring-sky-500 focus:border-sky-500 sm:text-sm">
                        <?php foreach ($payment_statuses as $status) : ?>
                            <option value="<?php echo $status['id']; ?>"><?php echo $status['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="amount" class="block text-sm font-medium text-slate-700">Amount</label>
                    <input type="number" id="amount" name="amount" class="mt-1 block w-full py-2 pl-3 pr-10 text-base text-slate-700 border-gray-300 rounded-md focus:outline-none focus:ring-sky-500 focus:border-sky-500 sm:text-sm">
                </div>
                <div>
                    <label for="date" class="block text-sm font-medium text-slate-700">Date</label>
                    <input type="date" id="date" name="date" class="mt-1 block w-full py-2 pl-3 pr-10 text-base text-slate-700 border-gray-300 rounded-md focus:outline-none focus:ring-sky-500 focus:border-sky-500 sm:text-sm">
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                    <textarea id="description" name="description" class="mt-1 block w-full py-2 pl-3 pr-10 text-base text-slate-700 border-gray-300 rounded-md focus:outline-none focus:ring-sky-500 focus:border-sky-500 sm:text-sm"></textarea>
                </div>
            </div>
            <button type="submit" class="mt-4 py-2 px-4 bg-sky-500 text-white rounded hover:bg-sky-700 focus:outline-none focus:ring-sky-500 focus:border-sky-500">Create Payment</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-payment-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/payments.php',
                    data: formData,
                    success: function(response) {
                        window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                    }
                });
            });
        });
    </script>
</body>
</html>