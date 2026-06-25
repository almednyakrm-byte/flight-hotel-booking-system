<?php

require_once 'db.php';

// Get user data from session
$user = $_SESSION['user'];

// Check if user is logged in
if (!$user) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/airlines' => array('GET', 'POST'),
    '/airlines/:id' => array('GET', 'PUT', 'DELETE')
);

// Check route and method
$match = false;
foreach ($routes as $route => $methods) {
    if (strpos($route, '/') === 0) {
        $route = substr($route, 1);
    }
    if (strpos($route, ':id') !== false) {
        $id = $input['id'];
        if (is_numeric($id)) {
            $route = str_replace(':id', $id, $route);
        } else {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid ID'));
            exit;
        }
    }
    if (strpos($route, '/') === 0) {
        $route = substr($route, 1);
    }
    if ($route == $input['route']) {
        if (in_array($_SERVER['REQUEST_METHOD'], $methods)) {
            $match = true;
            break;
        }
    }
}

// Check if route matches
if (!$match) {
    http_response_code(404);
    echo json_encode(array('error' => 'Not Found'));
    exit;
}

// Check user role for edits/deletions
if (in_array($_SERVER['REQUEST_METHOD'], array('PUT', 'DELETE'))) {
    if ($user['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
}

// Process request
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Select all airlines
        $stmt = $pdo->prepare("SELECT * FROM airlines");
        $stmt->execute();
        $airlines = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($airlines);
        break;
    case 'POST':
        // Validate input
        if (!isset($input['name']) || !isset($input['code'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input'));
            exit;
        }
        
        // Sanitize input
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $code = filter_var($input['code'], FILTER_SANITIZE_STRING);
        
        // Insert airline
        $stmt = $pdo->prepare("INSERT INTO airlines (name, code) VALUES (:name, :code)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':code', $code);
        $stmt->execute();
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Airline created successfully'));
        break;
    case 'PUT':
        // Validate input
        if (!isset($input['id']) || !isset($input['name']) || !isset($input['code'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input'));
            exit;
        }
        
        // Sanitize input
        $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $code = filter_var($input['code'], FILTER_SANITIZE_STRING);
        
        // Update airline
        $stmt = $pdo->prepare("UPDATE airlines SET name = :name, code = :code WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':code', $code);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Airline updated successfully'));
        break;
    case 'DELETE':
        // Validate input
        if (!isset($input['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input'));
            exit;
        }
        
        // Sanitize input
        $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
        
        // Delete airline
        $stmt = $pdo->prepare("DELETE FROM airlines WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Airline deleted successfully'));
        break;
}