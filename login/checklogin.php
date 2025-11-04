<?php
session_start();
$username = $_POST['username'];
$password = $_POST['password'];
// check the username / password in db

if ($username == 'test' && $password == 'a') {
    $_SESSION['username'] = $username;
    $_SESSION['profile_picture'] = "sample_user.jpg";
    $_SESSION['full_name'] = "Musab Ibn Siraj";
    header('location: index.php');
} else {
    echo "invalid username / password";
}
