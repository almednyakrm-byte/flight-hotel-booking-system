**create_bookings.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input data
    $data = array_map('trim', $_POST);

    // Validate form data
    $errors = array();
    if (empty($data['name'])) {
        $errors[] = 'Name is required';
    }
    if (empty($data['email'])) {
        $errors[] = 'Email is required';
    }
    if (empty($data['phone'])) {
        $errors[] = 'Phone is required';
    }
    if (empty($data['date'])) {
        $errors[] = 'Date is required';
    }
    if (empty($data['time'])) {
        $errors[] = 'Time is required';
    }
    if (empty($data['guests'])) {
        $errors[] = 'Number of guests is required';
    }

    // Check for errors
    if ($errors) {
        // Display errors
        foreach ($errors as $error) {
            echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">' . $error . '</div>';
        }
    } else {
        // Insert data into database
        $query = "INSERT INTO bookings (name, email, phone, date, time, guests) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("ssssss", $data['name'], $data['email'], $data['phone'], $data['date'], $data['time'], $data['guests']);
        $stmt->execute();
        $stmt->close();

        // Redirect to list page
        header('Location: list_bookings.php');
        exit;
    }
}

// Include header
require_once '../includes/header.php';

// Display form
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create Booking</h2>
    <form id="create-booking-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Name:</label>
            <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email:</label>
            <input type="email" id="email" name="email" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">Phone:</label>
            <input type="tel" id="phone" name="phone" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mb-4">
            <label for="date" class="block text-sm font-bold text-gray-700 mb-2">Date:</label>
            <input type="date" id="date" name="date" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mb-4">
            <label for="time" class="block text-sm font-bold text-gray-700 mb-2">Time:</label>
            <input type="time" id="time" name="time" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mb-4">
            <label for="guests" class="block text-sm font-bold text-gray-700 mb-2">Number of Guests:</label>
            <input type="number" id="guests" name="guests" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Create Booking</button>
    </form>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-booking-form').submit(function(event) {
            event.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/bookings.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_bookings.php';
                    } else {
                        console.error(response);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr, status, error);
                }
            });
        });
    });
</script>

This code creates a premium Tailwind UI form with all necessary fields based on common attributes for the bookings module. It includes session validation and uses AJAX to POST the form data to `../backend/bookings.php`. On success, it redirects back to `list_bookings.php`.