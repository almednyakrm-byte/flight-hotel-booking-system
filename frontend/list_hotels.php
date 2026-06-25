**list_hotels.php**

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
    <title>Hotels</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #0d6efd;
            color: #ffffff;
        }
        .header a {
            color: #ffffff;
        }
        .header a:hover {
            color: #ffffff;
        }
        .table {
            border-collapse: collapse;
            width: 100%;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 50%;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4">
        <div class="header flex justify-between py-4">
            <a href="index.php" class="text-lg font-bold">Dashboard</a>
            <div class="flex items-center">
                <p class="text-lg font-bold mr-4">Welcome, <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="text-lg font-bold text-teal-500 hover:text-teal-700">Logout</a>
            </div>
        </div>
        <div class="flex justify-between py-4">
            <h2 class="text-lg font-bold">Hotels</h2>
            <a href="create_hotels.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
        </div>
        <div class="flex justify-between py-4">
            <input type="search" class="search-bar" id="search" placeholder="Search...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchHotels()">Search</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="hotels-list">
                <?php
                // Fetch data from backend
                $response = file_get_contents('../backend/hotels.php');
                $hotels = json_decode($response, true);
                foreach ($hotels as $hotel) {
                    ?>
                    <tr>
                        <td><?php echo $hotel['id']; ?></td>
                        <td><?php echo $hotel['name']; ?></td>
                        <td><?php echo $hotel['address']; ?></td>
                        <td>
                            <a href="edit_hotels.php?id=<?php echo $hotel['id']; ?>" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteHotel(<?php echo $hotel['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function searchHotels() {
            const search = document.getElementById('search').value;
            fetch('../backend/hotels.php?search=' + search)
                .then(response => response.json())
                .then(data => {
                    const hotelsList = document.getElementById('hotels-list');
                    hotelsList.innerHTML = '';
                    data.forEach(hotel => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${hotel.id}</td>
                            <td>${hotel.name}</td>
                            <td>${hotel.address}</td>
                            <td>
                                <a href="edit_hotels.php?id=${hotel.id}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteHotel(${hotel.id})">Delete</button>
                            </td>
                        `;
                        hotelsList.appendChild(row);
                    });
                });
        }

        function deleteHotel(id) {
            if (confirm('Are you sure you want to delete this hotel?')) {
                fetch('../backend/hotels.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Hotel deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting hotel!');
                    }
                });
            }
        }
    </script>
</body>
</html>

**backend/hotels.php**

<?php
// Get data from database
$data = array(
    array('id' => 1, 'name' => 'Hotel 1', 'address' => 'Address 1'),
    array('id' => 2, 'name' => 'Hotel 2', 'address' => 'Address 2'),
    array('id' => 3, 'name' => 'Hotel 3', 'address' => 'Address 3')
);

// Search functionality
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $data = array_filter($data, function($hotel) use ($search) {
        return strpos($hotel['name'], $search) !== false || strpos($hotel['address'], $search) !== false;
    });
}

// Output data in JSON format
header('Content-Type: application/json');
echo json_encode($data);

Note: This is a basic implementation and you should replace the backend code with your actual database connection and query.