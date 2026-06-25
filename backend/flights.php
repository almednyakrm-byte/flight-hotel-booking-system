<?php
// Import database connection file
require_once 'db.php';

// Initialize database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Check if user is logged in
function isLoggedIn() {
    // Implement your own login check logic here
    // For demonstration purposes, assume a logged-in user
    return true;
}

// Check if user is admin
function isAdmin() {
    // Implement your own admin check logic here
    // For demonstration purposes, assume an admin user
    return true;
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $flightId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check if user is logged in
    if (!isLoggedIn()) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // SQL query structure: Select all flights or a specific flight by ID
    if ($flightId) {
        $stmt = $pdo->prepare('SELECT * FROM flights WHERE id = :id');
        $stmt->bindParam(':id', $flightId);
        $stmt->execute();
        $flights = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM flights');
        $stmt->execute();
        $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($flights);
}

// Handle POST requests
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Read input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $flightNumber = filter_var($input['flight_number'] ?? null, FILTER_SANITIZE_STRING);
    $departureAirport = filter_var($input['departure_airport'] ?? null, FILTER_SANITIZE_STRING);
    $arrivalAirport = filter_var($input['arrival_airport'] ?? null, FILTER_SANITIZE_STRING);
    $departureTime = filter_var($input['departure_time'] ?? null, FILTER_SANITIZE_STRING);
    $arrivalTime = filter_var($input['arrival_time'] ?? null, FILTER_SANITIZE_STRING);

    // SQL query structure: Insert a new flight
    $stmt = $pdo->prepare('INSERT INTO flights (flight_number, departure_airport, arrival_airport, departure_time, arrival_time) VALUES (:flight_number, :departure_airport, :arrival_airport, :departure_time, :arrival_time)');
    $stmt->bindParam(':flight_number', $flightNumber);
    $stmt->bindParam(':departure_airport', $departureAirport);
    $stmt->bindParam(':arrival_airport', $arrivalAirport);
    $stmt->bindParam(':departure_time', $departureTime);
    $stmt->bindParam(':arrival_time', $arrivalTime);
    $stmt->execute();

    // Output processing
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Flight created successfully']);
}

// Handle PUT requests
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Read input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $flightId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $flightNumber = filter_var($input['flight_number'] ?? null, FILTER_SANITIZE_STRING);
    $departureAirport = filter_var($input['departure_airport'] ?? null, FILTER_SANITIZE_STRING);
    $arrivalAirport = filter_var($input['arrival_airport'] ?? null, FILTER_SANITIZE_STRING);
    $departureTime = filter_var($input['departure_time'] ?? null, FILTER_SANITIZE_STRING);
    $arrivalTime = filter_var($input['arrival_time'] ?? null, FILTER_SANITIZE_STRING);

    // SQL query structure: Update a flight
    $stmt = $pdo->prepare('UPDATE flights SET flight_number = :flight_number, departure_airport = :departure_airport, arrival_airport = :arrival_airport, departure_time = :departure_time, arrival_time = :arrival_time WHERE id = :id');
    $stmt->bindParam(':id', $flightId);
    $stmt->bindParam(':flight_number', $flightNumber);
    $stmt->bindParam(':departure_airport', $departureAirport);
    $stmt->bindParam(':arrival_airport', $arrivalAirport);
    $stmt->bindParam(':departure_time', $departureTime);
    $stmt->bindParam(':arrival_time', $arrivalTime);
    $stmt->execute();

    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Flight updated successfully']);
}

// Handle DELETE requests
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Read input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $flightId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

    // SQL query structure: Delete a flight
    $stmt = $pdo->prepare('DELETE FROM flights WHERE id = :id');
    $stmt->bindParam(':id', $flightId);
    $stmt->execute();

    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Flight deleted successfully']);
}

// Handle invalid requests
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method not allowed']);
}