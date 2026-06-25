<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق حجز طيران و فنادق مع نظام دفع إلكتروني</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">تطبيق حجز طيران و فنادق مع نظام دفع إلكتروني</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً <?php echo $_SESSION['username']; ?></h2>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد الحجوزات</h3>
                    <p id="bookings-count" class="text-lg text-gray-600"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد شركات الطيران</h3>
                    <p id="airlines-count" class="text-lg text-gray-600"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد الفنادق</h3>
                    <p id="hotels-count" class="text-lg text-gray-600"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="mb-2">
                    <a href="airlines.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة شركات الطيران</a>
                </li>
                <li class="mb-2">
                    <a href="hotels.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة الفنادق</a>
                </li>
                <li class="mb-2">
                    <a href="bookings.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة الحجوزات</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('bookings-count').innerText = data.bookingsCount;
                document.getElementById('airlines-count').innerText = data.airlinesCount;
                document.getElementById('hotels-count').innerText = data.hotelsCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Note: You need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, make sure to handle any errors that may occur during the API call.

Also, you need to create a PHP file (e.g. `api.php`) that handles the API request and returns the stats data in JSON format. Here's an example:


<?php
header('Content-Type: application/json');

// Get stats data from database or other source
$stats = array(
    'bookingsCount' => 100,
    'airlinesCount' => 50,
    'hotelsCount' => 200
);

echo json_encode($stats);