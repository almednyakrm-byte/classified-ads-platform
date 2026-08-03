<?php
// Import database connection
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $categoryId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

    // Prepare SQL query
    $query = 'SELECT * FROM categories';
    $params = [];

    // Add condition if category ID is provided
    if ($categoryId !== null && $categoryId !== false) {
        $query .= ' WHERE id = :id';
        $params[':id'] = $categoryId;
    }

    // Execute query using PDO Prepared Statement
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    // Fetch results
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($categories);
}

// Handle POST requests
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    if ($name === null || $name === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query
    $query = 'INSERT INTO categories (name) VALUES (:name)';
    $params = [':name' => $name];

    // Execute query using PDO Prepared Statement
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    // Return response
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Category created successfully']);
}

// Handle PUT requests
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $categoryId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    if ($categoryId === null || $categoryId === false || $name === null || $name === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query
    $query = 'UPDATE categories SET name = :name WHERE id = :id';
    $params = [':id' => $categoryId, ':name' => $name];

    // Execute query using PDO Prepared Statement
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    // Return response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Category updated successfully']);
}

// Handle DELETE requests
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $categoryId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    if ($categoryId === null || $categoryId === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query
    $query = 'DELETE FROM categories WHERE id = :id';
    $params = [':id' => $categoryId];

    // Execute query using PDO Prepared Statement
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    // Return response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Category deleted successfully']);
}

// Handle invalid request methods
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method not allowed']);
}