<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating their status
    $response = array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Handle the login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are present in the request
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        $response = array('status' => 'error', 'message' => 'Invalid request');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Sanitize the input fields to prevent SQL injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Prepare the SQL query to select the user
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);

    // Execute the query
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the user exists
    if ($result->num_rows == 1) {
        // Fetch the user data
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // If the password is correct, log the user in
            $_SESSION['user_id'] = $user['id'];
            $response = array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']);
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        } else {
            // If the password is incorrect, return an error response
            $response = array('status' => 'error', 'message' => 'Invalid password');
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    } else {
        // If the user does not exist, return an error response
        $response = array('status' => 'error', 'message' => 'Invalid username or password');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

// Handle the registration request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are present in the request
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        $response = array('status' => 'error', 'message' => 'Invalid request');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Sanitize the input fields to prevent SQL injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Check if the password and confirm password match
    if ($password !== $confirm_password) {
        $response = array('status' => 'error', 'message' => 'Passwords do not match');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL query to insert the user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    // Execute the query
    $stmt->execute();

    // Check if the user was inserted successfully
    if ($stmt->affected_rows == 1) {
        // If the user was inserted, log them in
        $user_id = $conn->insert_id;
        $_SESSION['user_id'] = $user_id;
        $response = array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']);
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    } else {
        // If the user was not inserted, return an error response
        $response = array('status' => 'error', 'message' => 'Failed to register user');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

// Handle the logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    $response = array('status' => 'logged_out');
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>