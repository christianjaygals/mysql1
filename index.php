<?php
$host = "localhost";
$user = "root";
$pass = "root1"; 
$db   = "mysql1";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Module 6.1: Basic MySQL Operations</h2>";

$sql_insert = "INSERT IGNORE INTO users (name, email) VALUES ('Alice', 'alice@example.com')";
if ($conn->query($sql_insert) === TRUE) {
    echo "✔ Record created successfully.<br>";
}

echo "<h3>Current Users:</h3>";
$sql_select = "SELECT * FROM users";
$result = $conn->query($sql_select);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . " - Name: " . $row["name"] . " - Email: " . $row["email"] . "<br>";
    }
} else {
    echo "0 results";
}

$sql_update = "UPDATE users SET email = 'alice@newemail.com' WHERE name = 'Alice'";
if ($conn->query($sql_update) === TRUE) {
    echo "<br>✔ Record updated successfully.";
}

$sql_delete = "DELETE FROM users WHERE name = 'Alice'";
if ($conn->query($sql_delete) === TRUE) {
    echo "<br>✔ Record deleted successfully.";
}

$conn->close();
?>