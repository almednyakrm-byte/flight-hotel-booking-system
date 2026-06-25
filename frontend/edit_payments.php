<?php
// edit_payments.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_payments.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-slate-100 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-sky-500 mb-4">Edit Payment</h2>
        <form id="edit-payment-form">
            <div class="mb-4">
                <label for="payment_date" class="block text-sm font-medium text-slate-700">Payment Date</label>
                <input type="date" id="payment_date" name="payment_date" class="block w-full p-2 pl-10 text-sm text-slate-700 border border-slate-200 rounded-lg focus:ring-sky-500 focus:border-sky-500">
            </div>
            <div class="mb-4">
                <label for="payment_amount" class="block text-sm font-medium text-slate-700">Payment Amount</label>
                <input type="number" id="payment_amount" name="payment_amount" class="block w-full p-2 pl-10 text-sm text-slate-700 border border-slate-200 rounded-lg focus:ring-sky-500 focus:border-sky-500">
            </div>
            <div class="mb-4">
                <label for="payment_method" class="block text-sm font-medium text-slate-700">Payment Method</label>
                <select id="payment_method" name="payment_method" class="block w-full p-2 pl-10 text-sm text-slate-700 border border-slate-200 rounded-lg focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Select Payment Method</option>
                    <option value="cash">Cash</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="bank_transfer">Bank Transfer</option>
                </select>
            </div>
            <button type="submit" class="bg-sky-500 hover:bg-sky-700 text-white font-bold py-2 px-4 rounded-lg">Update Payment</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('edit-payment-form');
        const id = <?php echo $id; ?>;

        // Fetch existing record details
        fetch(`../backend/payments.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('payment_date').value = data.payment_date;
                document.getElementById('payment_amount').value = data.payment_amount;
                document.getElementById('payment_method').value = data.payment_method;
            });

        // Submit form using AJAX PUT request
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            fetch('../backend/payments.php', {
                method: 'PUT',
                body: JSON.stringify({
                    id: id,
                    payment_date: formData.get('payment_date'),
                    payment_amount: formData.get('payment_amount'),
                    payment_method: formData.get('payment_method')
                }),
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_payments.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
        });
    </script>
</body>
</html>