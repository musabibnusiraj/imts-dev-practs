<?php
include '../conex.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];

    try {
        $stmt = $conex->prepare("INSERT INTO users (firstname, lastname, email) VALUES (?, ?, ?)");
        $stmt->execute([$firstname, $lastname, $email]);

        header('Location: form.php');
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "<br>";
    }
}
