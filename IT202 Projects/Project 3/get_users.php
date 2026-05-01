<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "Project3db.php";

$sql = "SELECT username FROM users_chat";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

while ($row = $result->fetch_assoc()) {
    echo $row['username'] . "<br>";
}

$conn->close();
?>