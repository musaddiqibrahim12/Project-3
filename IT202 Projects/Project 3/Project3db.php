<?php
$servername = "sql1.njit.edu";
$username = "mi26";
$password = "Sqloraclesuccfc12@";
$dbname = "mi26";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
