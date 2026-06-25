<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Define the module slug
$mod_slug = 'flights';

// Define the page title
$page_title = 'Create Flight';

// Include the header
include 'header.php';
?>

<main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="md:grid md:grid-cols-3 md:gap-6">
        <div class="md:col-span-1">
            <h3 class="text-lg font-medium text-slate-700"><?php echo $page_title; ?></h3>
        </div>
        <div class="mt-5 md:mt-0 md:col-span-2">
            <form id="create-flight-form">
                <div class="shadow sm:rounded-md sm:overflow-hidden">
                    <div class="bg-white py-6 px-4 space-y-6 sm:p-6">
                        <div>
                            <label for="flight_number" class="block text-sm font-medium text-slate-700">Flight Number</label>
                            <div class="mt-1">
                                <input type="text" name="flight_number" id="flight_number" class="block w-full shadow-sm text-slate-500 sm:text-sm border border-slate-300 rounded-md">
                            </div>
                        </div>
                        <div>
                            <label for="departure_airport" class="block text-sm font-medium text-slate-700">Departure Airport</label>
                            <div class="mt-1">
                                <input type="text" name="departure_airport" id="departure_airport" class="block w-full shadow-sm text-slate-500 sm:text-sm border border-slate-300 rounded-md">
                            </div>
                        </div>
                        <div>
                            <label for="arrival_airport" class="block text-sm font-medium text-slate-700">Arrival Airport</label>
                            <div class="mt-1">
                                <input type="text" name="arrival_airport" id="arrival_airport" class="block w-full shadow-sm text-slate-500 sm:text-sm border border-slate-300 rounded-md">
                            </div>
                        </div>
                        <div>
                            <label for="departure_time" class="block text-sm font-medium text-slate-700">Departure Time</label>
                            <div class="mt-1">
                                <input type="datetime-local" name="departure_time" id="departure_time" class="block w-full shadow-sm text-slate-500 sm:text-sm border border-slate-300 rounded-md">
                            </div>
                        </div>
                        <div>
                            <label for="arrival_time" class="block text-sm font-medium text-slate-700">Arrival Time</label>
                            <div class="mt-1">
                                <input type="datetime-local" name="arrival_time" id="arrival_time" class="block w-full shadow-sm text-slate-500 sm:text-sm border border-slate-300 rounded-md">
                            </div>
                        </div>
                        <div>
                            <label for="airline" class="block text-sm font-medium text-slate-700">Airline</label>
                            <div class="mt-1">
                                <input type="text" name="airline" id="airline" class="block w-full shadow-sm text-slate-500 sm:text-sm border border-slate-300 rounded-md">
                            </div>
                        </div>
                        <div>
                            <label for="flight_status" class="block text-sm font-medium text-slate-700">Flight Status</label>
                            <div class="mt-1">
                                <select name="flight_status" id="flight_status" class="block w-full shadow-sm text-slate-500 sm:text-sm border border-slate-300 rounded-md">
                                    <option value="scheduled">Scheduled</option>
                                    <option value="departed">Departed</option>
                                    <option value="arrived">Arrived</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-slate-50 text-right sm:px-6">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-sky-500 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500">Create Flight</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-flight-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/flights.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                }
            });
        });
    });
</script>

<?php
// Include the footer
include 'footer.php';
?>