<?php

$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'rental_mobil';

$mysqli = new mysqli($hostname, $username, $password, $database);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Connected successfully to database '$database'<br>";

$user_query = "SELECT * FROM user WHERE username = 'admin'";
$result = $mysqli->query($user_query);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "User 'admin' found.<br>";
    echo "ID: " . $user['id_user'] . "<br>";
    echo "Username: " . $user['username'] . "<br>";
    echo "Role: " . $user['role'] . "<br>";
    echo "Password Hash: " . $user['password'] . "<br>";
    
    $password_to_test = 'admin123';
    if (password_verify($password_to_test, $user['password'])) {
        echo "Password '$password_to_test' is CORRECT.<br>";
    } else {
        echo "Password '$password_to_test' is INCORRECT.<br>";
        
        // Try to generate a new hash to see what it should look like
        $new_hash = password_hash($password_to_test, PASSWORD_BCRYPT);
        echo "Expected hash for '$password_to_test' should look like: $new_hash<br>";
    }
} else {
    echo "User 'admin' NOT found.<br>";
}

$mysqli->close();
?>
