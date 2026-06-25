<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

// Get current user info
$current_user = $_SESSION['user'];

// Include database connection
include '../backend/db.php';

// Fetch flights data
$flights = json_decode(file_get_contents('../backend/flights.php'), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flights Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-slate-700 text-white py-4">
        <nav class="container mx-auto flex justify-between">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <span class="text-lg font-bold">Welcome, <?= $current_user['name'] ?></span>
            <a href="logout.php" class="text-lg font-bold">Logout</a>
        </nav>
    </header>
    <main class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <h1 class="text-3xl font-bold mb-4">Flights Management</h1>
        <div class="flex justify-between mb-4">
            <a href="create_flights.php" class="bg-sky-500 hover:bg-sky-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
            <input type="search" id="search" class="px-4 py-2 border border-gray-300 rounded" placeholder="Search...">
        </div>
        <table id="flights-table" class="w-full table-auto border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Flight Number</th>
                    <th class="px-4 py-2">Departure</th>
                    <th class="px-4 py-2">Arrival</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($flights as $flight) { ?>
                <tr>
                    <td class="px-4 py-2"><?= $flight['id'] ?></td>
                    <td class="px-4 py-2"><?= $flight['flight_number'] ?></td>
                    <td class="px-4 py-2"><?= $flight['departure'] ?></td>
                    <td class="px-4 py-2"><?= $flight['arrival'] ?></td>
                    <td class="px-4 py-2">
                        <a href="edit_flights.php?id=<?= $flight['id'] ?>" class="text-sky-500 hover:text-sky-700">Edit</a>
                        <button class="text-red-500 hover:text-red-700" onclick="deleteFlight(<?= $flight['id'] ?>)">Delete</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>

    <script>
        // Fetch flights data using Fetch API
        async function fetchFlights() {
            const response = await fetch('../backend/flights.php');
            const flights = await response.json();
            return flights;
        }

        // Delete flight using Fetch API
        async function deleteFlight(id) {
            const response = await fetch('../backend/flights.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            });
            const result = await response.json();
            if (result.success) {
                // Remove deleted flight from table
                const table = document.getElementById('flights-table');
                const rows = table.getElementsByTagName('tr');
                for (let i = 0; i < rows.length; i++) {
                    const row = rows[i];
                    const idCell = row.cells[0];
                    if (idCell.textContent == id) {
                        row.remove();
                        break;
                    }
                }
            }
        }

        // Search flights in real-time
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const table = document.getElementById('flights-table');
            const rows = table.getElementsByTagName('tr');
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.cells;
                let isVisible = false;
                for (let j = 0; j < cells.length; j++) {
                    const cell = cells[j];
                    if (cell.textContent.toLowerCase().includes(searchValue)) {
                        isVisible = true;
                        break;
                    }
                }
                if (isVisible) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>