<?php
// Database connection
try {
    $conn = new PDO("mysql:host=localhost;dbname=shop", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully<br>";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Insert data
$firstName = "Mohamed Siraj";
$lastName = "Musab";
$email = "musab@example.com";

$sql = "INSERT INTO users (first_name,last_name, email) VALUES (:firstName,:lastName, :email)";

$stmt = $conn->prepare($sql);
$stmt->bindParam(":firstName", $firstName);
$stmt->bindParam(":lastName", $lastName);
$stmt->bindParam(":email", $email);
$stmt->execute();

echo "User added successfully<br>";

// Fetch data
$stmt = $conn->query("SELECT * FROM users");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "👤 First Name: " . $row['first_name'] . "  <br> 👤  Last Name: " . $row['last_name'] . " <br> 📧 Email: " . $row['email'] . "<br><br><br>";
}
