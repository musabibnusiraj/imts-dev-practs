<?php
include '../conex.php';

// Handle AJAX form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];

    try {
        $stmt = $conex->prepare("INSERT INTO users (firstname, lastname, email) VALUES (?, ?, ?)");
        $stmt->execute([$firstname, $lastname, $email]);

        // Return JSON response
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'New User added successfully!']);
        exit;
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        exit;
    }
}

// If not an AJAX request, return error
header('Content-Type: application/json');
echo json_encode(['success' => false, 'message' => 'Invalid request method']);
