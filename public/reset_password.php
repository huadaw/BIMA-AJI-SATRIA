<?php

$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'rental_mobil';

$mysqli = new mysqli($hostname, $username, $password, $database);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Password to set: admin123
$new_password = 'admin123';
$new_hash = password_hash($new_password, PASSWORD_BCRYPT);

$stmt = $mysqli->prepare("UPDATE user SET password = ? WHERE username = 'admin'");
$stmt->bind_param("s", $new_hash);

if ($stmt->execute()) {
    echo "Password for user 'admin' updated successfully to '$new_password'.<br>";
    echo "New Hash: " . $new_hash . "<br>";
} else {
    echo "Error updating record: " . $mysqli->error;
}

$stmt->close();
$mysqli->close();
?>
