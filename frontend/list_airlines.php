**list_airlines.php**

<?php
session_start();

// Check if user is authenticated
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
    <title>Airlines List</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-emerald-600 {
            background-color: #0d6efd;
        }
        .text-teal-500 {
            color: #0fc2c9;
        }
    </style>
</head>
<body class="bg-emerald-600">
    <div class="container mx-auto p-4 mt-4 bg-white rounded-md shadow-md">
        <div class="flex justify-between items-center">
            <a href="index.php" class="text-teal-500 hover:text-teal-700">Back to Index</a>
            <div class="flex items-center">
                <span class="text-teal-500">Welcome, <?php echo $_SESSION['username']; ?></span>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="document.location='logout.php'">Logout</button>
            </div>
        </div>
        <div class="mt-4">
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='create_airlines.php'">Add New Item</button>
            <input type="search" id="search" class="mt-4 p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600" placeholder="Search...">
        </div>
        <table class="w-full mt-4">
            <thead>
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Code</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="airlines-list">
                <?php
                // Fetch airlines list from backend
                $airlines = json_decode(file_get_contents('../backend/airlines.php'), true);
                foreach ($airlines as $airline) {
                    ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo $airline['name']; ?></td>
                        <td class="px-4 py-2"><?php echo $airline['code']; ?></td>
                        <td class="px-4 py-2">
                            <a href="edit_airlines.php?id=<?php echo $airline['id']; ?>" class="text-teal-500 hover:text-teal-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteAirline(<?php echo $airline['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const airlinesList = document.getElementById('airlines-list');

        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const airlines = JSON.parse(localStorage.getItem('airlines'));
            airlinesList.innerHTML = '';
            airlines.forEach((airline) => {
                if (airline.name.toLowerCase().includes(searchValue) || airline.code.toLowerCase().includes(searchValue)) {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${airline.name}</td>
                        <td class="px-4 py-2">${airline.code}</td>
                        <td class="px-4 py-2">
                            <a href="edit_airlines.php?id=${airline.id}" class="text-teal-500 hover:text-teal-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteAirline(${airline.id})">Delete</button>
                        </td>
                    `;
                    airlinesList.appendChild(row);
                }
            });
        });

        function deleteAirline(id) {
            fetch('../backend/airlines.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(() => {
                const airlines = JSON.parse(localStorage.getItem('airlines'));
                const newAirlines = airlines.filter((airline) => airline.id !== id);
                localStorage.setItem('airlines', JSON.stringify(newAirlines));
                const row = airlinesList.querySelector(`tr[data-id="${id}"]`);
                if (row) {
                    row.remove();
                }
            })
            .catch((error) => console.error(error));
        }
    </script>
</body>
</html>

**backend/airlines.php**

<?php
// Fetch airlines list from database
$airlines = array(
    array('id' => 1, 'name' => 'Airline 1', 'code' => 'AIR1'),
    array('id' => 2, 'name' => 'Airline 2', 'code' => 'AIR2'),
    array('id' => 3, 'name' => 'Airline 3', 'code' => 'AIR3')
);

header('Content-Type: application/json');
echo json_encode($airlines);
?>

Note: This code assumes that you have a `create_airlines.php` and `edit_airlines.php` files that handle the creation and editing of airlines, respectively. Additionally, this code uses a simple in-memory storage for the airlines list, which is not suitable for a production environment. You should replace this with a proper database and storage solution.