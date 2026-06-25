<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (isset($_SESSION['role']) && $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    // Validate input
    if (!isset($input['limit']) || !isset($input['offset'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    // Sanitize input
    $limit = (int) $input['limit'];
    $offset = (int) $input['offset'];

    // SQL query
    $stmt = $pdo->prepare('SELECT * FROM hotels LIMIT :limit OFFSET :offset');
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    // Output processing
    $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($hotels);
    exit;
}

// Handle GET request by ID
if (isset($_GET['action']) && $_GET['action'] == 'get_by_id') {
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    // Sanitize input
    $id = (int) $input['id'];

    // SQL query
    $stmt = $pdo->prepare('SELECT * FROM hotels WHERE id = :id');
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // Output processing
    $hotel = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($hotel) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($hotel);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
    exit;
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    // Validate input
    if (!isset($input['name']) || !isset($input['address'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    // Sanitize input
    $name = trim($input['name']);
    $address = trim($input['address']);

    // SQL query
    $stmt = $pdo->prepare('INSERT INTO hotels (name, address) VALUES (:name, :address)');
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':address', $address, PDO::PARAM_STR);
    $stmt->execute();

    // Output processing
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Hotel created successfully'));
    exit;
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    // Validate input
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['address'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    // Sanitize input
    $id = (int) $input['id'];
    $name = trim($input['name']);
    $address = trim($input['address']);

    // SQL query
    $stmt = $pdo->prepare('UPDATE hotels SET name = :name, address = :address WHERE id = :id');
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':address', $address, PDO::PARAM_STR);
    $stmt->execute();

    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Hotel updated successfully'));
    exit;
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    // Sanitize input
    $id = (int) $input['id'];

    // SQL query
    $stmt = $pdo->prepare('DELETE FROM hotels WHERE id = :id');
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Hotel deleted successfully'));
    exit;
}

http_response_code(404);
echo json_encode(array('error' => 'Not found'));
exit;