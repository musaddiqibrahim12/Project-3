<?php
$host = "sql1.njit.edu";
$user = "mi26";
$pass = "Sqloraclesuccfc12@";
$dbname = "mi26";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

Replace: