<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Initialize database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET requests
if ($method == 'GET') {
    // Validate and sanitize input parameters
    $payment_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if payment ID is provided
    if ($payment_id) {
        // SQL query to retrieve a single payment
        $stmt = $pdo->prepare('SELECT * FROM payments WHERE id = :id');
        $stmt->bindParam(':id', $payment_id);
        $stmt->execute();
        $payment = $stmt->fetch();

        // Check if payment exists
        if ($payment) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($payment);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Payment not found']);
        }
    } else {
        // SQL query to retrieve all payments
        $stmt = $pdo->prepare('SELECT * FROM payments');
        $stmt->execute();
        $payments = $stmt->fetchAll();

        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($payments);
    }
}

// Handle POST requests
if ($method == 'POST') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    $amount = filter_var($input['amount'] ?? null, FILTER_VALIDATE_FLOAT);
    $description = filter_var($input['description'] ?? null, FILTER_SANITIZE_STRING);

    // Check if required fields are provided
    if ($amount && $description) {
        // SQL query to insert a new payment
        $stmt = $pdo->prepare('INSERT INTO payments (amount, description) VALUES (:amount, :description)');
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':description', $description);
        $stmt->execute();

        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Payment created successfully']);
    } else {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
    }
}

// Handle PUT requests
if ($method == 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    $payment_id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $amount = filter_var($input['amount'] ?? null, FILTER_VALIDATE_FLOAT);
    $description = filter_var($input['description'] ?? null, FILTER_SANITIZE_STRING);

    // Check if required fields are provided
    if ($payment_id && $amount && $description) {
        // SQL query to update a payment
        $stmt = $pdo->prepare('UPDATE payments SET amount = :amount, description = :description WHERE id = :id');
        $stmt->bindParam(':id', $payment_id);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':description', $description);
        $stmt->execute();

        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Payment updated successfully']);
    } else {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
    }
}

// Handle DELETE requests
if ($method == 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    $payment_id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if payment ID is provided
    if ($payment_id) {
        // SQL query to delete a payment
        $stmt = $pdo->prepare('DELETE FROM payments WHERE id = :id');
        $stmt->bindParam(':id', $payment_id);
        $stmt->execute();

        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Payment deleted successfully']);
    } else {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
    }
}