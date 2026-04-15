<?php
session_start();
require_once "db.php";
?>

<?php
if (isset($_POST['submitClient'])) {

    $firstName = trim($_POST['clientFirstName']);
    $lastName  = trim($_POST['clientLastName']);
    $clientID  = trim($_POST['clientID']);

    // Check if client already exists
    $checkSql = "SELECT * FROM clients WHERE client_id_number = ?";
    $stmt = $conn->prepare($checkSql);
    $stmt->bind_param("s", $clientID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Client already exists.'); window.location.href='create_client.php';</script>";
        exit();
    }

    // Insert new client
    $insertSql = "INSERT INTO clients (client_first_name, client_last_name, client_id_number)
                  VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insertSql);
    $stmt->bind_param("sss", $firstName, $lastName, $clientID);

    if ($stmt->execute()) {
        echo "<script>alert('New client account created successfully.'); window.location.href='client_info.php';</script>";
    } else {
        echo "<script>alert('Error creating client.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Client</title>
    <link rel="stylesheet" href="Project1style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="EntireForm">
    <h1>Create A New Client Account</h1>

    <form method="post">
        <div>
            <label class="label">Client First Name</label>
            <div class="inputRow">
                <input type="text" name="clientFirstName" required>
            </div>
        </div>

        <div>
            <label class="label">Client Last Name</label>
            <div class="inputRow">
                <input type="text" name="clientLastName" required>
            </div>
        </div>

        <div>
            <label class="label">Client ID</label>
            <div class="inputRow">
                <input type="text" name="clientID" required>
            </div>
        </div>

        <div>
            <input type="submit" name="submitClient" value="Create Client">
        </div>
    </form>
</div>

</body>
</html>