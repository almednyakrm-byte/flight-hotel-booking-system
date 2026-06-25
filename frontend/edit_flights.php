<?php
// edit_flights.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_flights.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Flight</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-slate-700 rounded-lg shadow-md">
        <h2 class="text-2xl text-sky-500 mb-4">Edit Flight</h2>
        <form id="edit-flight-form">
            <div class="mb-4">
                <label for="flight_number" class="block text-sm text-sky-500 mb-2">Flight Number</label>
                <input type="text" id="flight_number" name="flight_number" class="block w-full p-2 bg-slate-100 rounded-lg shadow-sm">
            </div>
            <div class="mb-4">
                <label for="departure" class="block text-sm text-sky-500 mb-2">Departure</label>
                <input type="text" id="departure" name="departure" class="block w-full p-2 bg-slate-100 rounded-lg shadow-sm">
            </div>
            <div class="mb-4">
                <label for="arrival" class="block text-sm text-sky-500 mb-2">Arrival</label>
                <input type="text" id="arrival" name="arrival" class="block w-full p-2 bg-slate-100 rounded-lg shadow-sm">
            </div>
            <div class="mb-4">
                <label for="departure_time" class="block text-sm text-sky-500 mb-2">Departure Time</label>
                <input type="datetime-local" id="departure_time" name="departure_time" class="block w-full p-2 bg-slate-100 rounded-lg shadow-sm">
            </div>
            <div class="mb-4">
                <label for="arrival_time" class="block text-sm text-sky-500 mb-2">Arrival Time</label>
                <input type="datetime-local" id="arrival_time" name="arrival_time" class="block w-full p-2 bg-slate-100 rounded-lg shadow-sm">
            </div>
            <button type="submit" class="w-full p-2 bg-sky-500 text-slate-700 rounded-lg shadow-sm hover:bg-sky-600">Update Flight</button>
        </form>
    </div>

    <script>
        // Fetch existing record details
        fetch('../backend/flights.php?id=<?php echo $id; ?>')
            .then(response => response.json())
            .then(data => {
                document.getElementById('flight_number').value = data.flight_number;
                document.getElementById('departure').value = data.departure;
                document.getElementById('arrival').value = data.arrival;
                document.getElementById('departure_time').value = data.departure_time;
                document.getElementById('arrival_time').value = data.arrival_time;
            });

        // Submit form using AJAX PUT request
        document.getElementById('edit-flight-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            fetch('../backend/flights.php', {
                method: 'PUT',
                body: JSON.stringify(Object.fromEntries(formData)),
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_flights.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
        });
    </script>
</body>
</html>