<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

// Current user info
$current_user = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments List</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-slate-700 text-white p-4">
        <nav class="flex justify-between">
            <a href="index.php" class="text-lg font-bold">Back to Index</a>
            <span class="text-lg font-bold">Welcome, <?php echo $current_user; ?></span>
            <a href="logout.php" class="text-lg font-bold">Logout</a>
        </nav>
    </header>
    <main class="p-4">
        <h1 class="text-3xl font-bold mb-4">Payments List</h1>
        <div class="flex justify-between mb-4">
            <button class="bg-sky-500 hover:bg-sky-700 text-white font-bold py-2 px-4 rounded">
                <a href="create_payments.php">Add New Item</a>
            </button>
            <input type="search" id="search" class="py-2 px-4 rounded" placeholder="Search...">
        </div>
        <table id="payments-table" class="w-full table-auto border border-collapse">
            <thead class="bg-slate-700 text-white">
                <tr>
                    <th class="py-2 px-4">ID</th>
                    <th class="py-2 px-4">Name</th>
                    <th class="py-2 px-4">Amount</th>
                    <th class="py-2 px-4">Actions</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Table body will be populated by JavaScript -->
            </tbody>
        </table>
    </main>

    <script>
        // Fetch API to get payments list
        fetch('../backend/payments.php')
            .then(response => response.json())
            .then(data => {
                const tableBody = document.getElementById('table-body');
                data.forEach(payment => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="py-2 px-4">${payment.id}</td>
                        <td class="py-2 px-4">${payment.name}</td>
                        <td class="py-2 px-4">${payment.amount}</td>
                        <td class="py-2 px-4">
                            <a href="edit_payments.php?id=${payment.id}" class="text-sky-500 hover:text-sky-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deletePayment(${payment.id})">Delete</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });

        // Delete payment using AJAX
        function deletePayment(id) {
            fetch('../backend/payments.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the deleted row from the table
                    const tableBody = document.getElementById('table-body');
                    const rows = tableBody.children;
                    for (let i = 0; i < rows.length; i++) {
                        if (rows[i].children[0].textContent == id) {
                            tableBody.removeChild(rows[i]);
                            break;
                        }
                    }
                }
            });
        }

        // Search bar functionality
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const rows = document.getElementById('table-body').children;
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const rowText = row.textContent.toLowerCase();
                if (rowText.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>