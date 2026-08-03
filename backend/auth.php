<?php
// Start the session to handle user authentication
session_start();

// Import the database connection file
require_once 'db.php';

// Check if the request method is GET or POST
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check the current session status
    if (isset($_SESSION['user_id'])) {
        // User is logged in, return the user data
        $userData = array(
            'user_id' => $_SESSION['user_id'],
            'username' => $_SESSION['username']
        );
        echo json_encode($userData);
    } else {
        // User is not logged in, return a message
        echo json_encode(array('message' => 'Not logged in'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle login and registration requests
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'login') {
            // Check if the username and password fields are set
            if (isset($_POST['username']) && isset($_POST['password'])) {
                // Prepare the SQL query to retrieve the user data
                $stmt = $conn->prepare('SELECT user_id, username, password FROM users WHERE username = ?');
                $stmt->bind_param('s', $_POST['username']);
                $stmt->execute();
                $result = $stmt->get_result();
                $userData = $result->fetch_assoc();

                // Check if the user exists and the password is correct
                if ($userData && password_verify($_POST['password'], $userData['password'])) {
                    // User is authenticated, start a new session
                    $_SESSION['user_id'] = $userData['user_id'];
                    $_SESSION['username'] = $userData['username'];
                    echo json_encode(array('message' => 'Logged in successfully'));
                } else {
                    // Invalid username or password
                    echo json_encode(array('message' => 'Invalid username or password'));
                }
            } else {
                // Missing username or password field
                echo json_encode(array('message' => 'Please fill in all fields'));
            }
        } elseif ($_POST['action'] === 'register') {
            // Check if the username, email, and password fields are set
            if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
                // Check if the username and email are valid
                if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) && strlen($_POST['username']) > 3) {
                    // Prepare the SQL query to check if the username is taken
                    $stmt = $conn->prepare('SELECT user_id FROM users WHERE username = ?');
                    $stmt->bind_param('s', $_POST['username']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $userData = $result->fetch_assoc();

                    // Check if the username is taken
                    if (!$userData) {
                        // Hash the password using password_hash()
                        $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

                        // Prepare the SQL query to insert the new user
                        $stmt = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
                        $stmt->bind_param('sss', $_POST['username'], $_POST['email'], $hashedPassword);
                        $stmt->execute();

                        // Start a new session for the registered user
                        $_SESSION['user_id'] = $conn->insert_id;
                        $_SESSION['username'] = $_POST['username'];
                        echo json_encode(array('message' => 'Registered successfully'));
                    } else {
                        // Username is taken
                        echo json_encode(array('message' => 'Username is taken'));
                    }
                } else {
                    // Invalid username or email
                    echo json_encode(array('message' => 'Invalid username or email'));
                }
            } else {
                // Missing username, email, or password field
                echo json_encode(array('message' => 'Please fill in all fields'));
            }
        } elseif ($_POST['action'] === 'logout') {
            // Destroy the session to log out the user
            session_destroy();
            echo json_encode(array('message' => 'Logged out successfully'));
        }
    }
} else {
    // Invalid request method
    echo json_encode(array('message' => 'Invalid request method'));
}