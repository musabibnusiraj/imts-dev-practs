<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('location: index.php');
}

echo "Welcome : " . $_SESSION['full_name'];

?>

<img src="<?php echo $_SESSION['profile_picture'] ?>" />

<a href="logout.php">Logout</a>