**create_airlines.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<!-- Create Airlines Form -->
<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h2 class="text-lg font-medium text-emerald-600">Create New Airlines</h2>
    <form id="create-airlines-form" class="mt-4">
        <div class="grid grid-cols-1 gap-4">
            <div class="col-span-1">
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>
            <div class="col-span-1">
                <label for="code" class="block text-sm font-medium text-gray-700">Code</label>
                <input type="text" id="code" name="code" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>
            <div class="col-span-1">
                <label for="country" class="block text-sm font-medium text-gray-700">Country</label>
                <input type="text" id="country" name="country" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>
            <div class="col-span-1">
                <label for="website" class="block text-sm font-medium text-gray-700">Website</label>
                <input type="text" id="website" name="website" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>
            <div class="col-span-1">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>
            <div class="col-span-1">
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" id="phone" name="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>
        </div>
        <button type="submit" class="mt-4 w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">Create Airlines</button>
    </form>
</div>

<!-- Include footer -->
<?php
include 'footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-airlines-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/airlines.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_airlines.php';
                    } else {
                        alert('Error creating airlines: ' + response);
                    }
                }
            });
        });
    });
</script>


**airlines.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['code']) && isset($_POST['country']) && isset($_POST['website']) && isset($_POST['email']) && isset($_POST['phone'])) {
    // Prepare SQL query
    $sql = "INSERT INTO airlines (name, code, country, website, email, phone) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $_POST['name'], $_POST['code'], $_POST['country'], $_POST['website'], $_POST['email'], $_POST['phone']);
    // Execute query
    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'Error creating airlines: ' . $stmt->error;
    }
    $stmt->close();
}
?>