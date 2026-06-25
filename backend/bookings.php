<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define database table name
$table_name = 'bookings';

// Define allowed fields for CRUD operations
$allowed_fields = array('id', 'user_id', 'booking_date', 'booking_time', 'booking_status');

// Define validation rules
$validation_rules = array(
    'id' => 'integer',
    'user_id' => 'integer',
    'booking_date' => 'date',
    'booking_time' => 'string',
    'booking_status' => 'string'
);

// Validate input data
foreach ($validation_rules as $field => $rule) {
    if (isset($input[$field])) {
        switch ($rule) {
            case 'integer':
                if (!is_int($input[$field])) {
                    http_response_code(400);
                    echo json_encode(array('error' => 'Invalid input for ' . $field));
                    exit;
                }
                break;
            case 'date':
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $input[$field])) {
                    http_response_code(400);
                    echo json_encode(array('error' => 'Invalid date format for ' . $field));
                    exit;
                }
                break;
            case 'string':
                if (!is_string($input[$field])) {
                    http_response_code(400);
                    echo json_encode(array('error' => 'Invalid input for ' . $field));
                    exit;
                }
                break;
        }
    }
}

// Sanitize input data
foreach ($input as $field => $value) {
    if (in_array($field, $allowed_fields)) {
        $input[$field] = $pdo->quote($value);
    }
}

// Handle CRUD operations
if (isset($input['id'])) {
    // Update operation
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
        $query = "UPDATE $table_name SET user_id = :user_id, booking_date = :booking_date, booking_time = :booking_time, booking_status = :booking_status WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $input['id']);
        $stmt->bindParam(':user_id', $input['user_id']);
        $stmt->bindParam(':booking_date', $input['booking_date']);
        $stmt->bindParam(':booking_time', $input['booking_time']);
        $stmt->bindParam(':booking_status', $input['booking_status']);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(array('message' => 'Booking updated successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to update booking'));
        }
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
} elseif (isset($input['user_id']) && isset($input['booking_date']) && isset($input['booking_time']) && isset($input['booking_status'])) {
    // Insert operation
    $query = "INSERT INTO $table_name (user_id, booking_date, booking_time, booking_status) VALUES (:user_id, :booking_date, :booking_time, :booking_status)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':user_id', $input['user_id']);
    $stmt->bindParam(':booking_date', $input['booking_date']);
    $stmt->bindParam(':booking_time', $input['booking_time']);
    $stmt->bindParam(':booking_status', $input['booking_status']);
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array('message' => 'Booking created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to create booking'));
    }
} elseif (isset($input['id'])) {
    // Delete operation
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
        $query = "DELETE FROM $table_name WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $input['id']);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(array('message' => 'Booking deleted successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to delete booking'));
        }
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
} else {
    // Get all bookings
    $query = "SELECT * FROM $table_name";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    echo json_encode($bookings);
}