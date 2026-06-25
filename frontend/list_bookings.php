**list_bookings.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <p class="mr-2">Welcome, <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Bookings Management</h1>
        <div class="flex justify-between items-center mb-4">
            <a href="create_bookings.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="Search...">
        </div>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="bookings-list">
                <!-- List of records will be populated here -->
            </tbody>
        </table>
    </main>

    <script>
        const searchInput = document.getElementById('search');
        const bookingsList = document.getElementById('bookings-list');

        searchInput.addEventListener('input', () => {
            const searchTerm = searchInput.value.toLowerCase();
            const bookings = document.querySelectorAll('#bookings-list tr');
            bookings.forEach((booking) => {
                const name = booking.cells[1].textContent.toLowerCase();
                const email = booking.cells[2].textContent.toLowerCase();
                if (name.includes(searchTerm) || email.includes(searchTerm)) {
                    booking.style.display = '';
                } else {
                    booking.style.display = 'none';
                }
            });
        });

        async function getBookings() {
            try {
                const response = await fetch('../backend/bookings.php');
                const data = await response.json();
                const html = data.map((booking) => {
                    return `
                        <tr>
                            <td class="px-4 py-2">${booking.id}</td>
                            <td class="px-4 py-2">${booking.name}</td>
                            <td class="px-4 py-2">${booking.email}</td>
                            <td class="px-4 py-2">
                                <a href="edit_bookings.php?id=${booking.id}" class="text-teal-500 hover:text-teal-700">Edit</a>
                                <button class="text-red-600 hover:text-red-800" onclick="deleteBooking(${booking.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                }).join('');
                bookingsList.innerHTML = html;
            } catch (error) {
                console.error(error);
            }
        }

        getBookings();

        async function deleteBooking(id) {
            try {
                const response = await fetch('../backend/bookings.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id })
                });
                if (response.ok) {
                    getBookings();
                } else {
                    console.error('Error deleting booking');
                }
            } catch (error) {
                console.error(error);
            }
        }
    </script>
</body>
</html>


**backend/bookings.php**

<?php
// Database connection
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "database";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// GET request to fetch list of records
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM bookings";
    $result = $conn->query($sql);
    $bookings = array();
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    echo json_encode($bookings);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // DELETE request to delete a record
    $id = $_POST['id'];
    $sql = "DELETE FROM bookings WHERE id = '$id'";
    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$conn->close();
?>