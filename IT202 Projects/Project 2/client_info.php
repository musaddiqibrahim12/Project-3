<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db.php";

if (isset($_POST['submitClientInfo'])) {

    $clientID     = trim($_POST['clientID']);
    $streetNumber = trim($_POST['streetNumber']);
    $streetName   = trim($_POST['streetName']);
    $city         = trim($_POST['city']);
    $state        = trim($_POST['state']);
    $zipCode      = trim($_POST['zipCode']);
    $clientPhone  = trim($_POST['clientPhone']);

    $findClientSql = "SELECT client_pk FROM clients WHERE client_id_number = ?";

    $stmt = $conn->prepare($findClientSql);

    if (!$stmt) {
        die("SQL prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $clientID);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        $stmt->close();

        echo "<script>alert('Client account not found. Please create the client account first.'); window.location.href='create_client.php';</script>";
        exit();
    }

    $stmt->bind_result($clientPk);
    $stmt->fetch();
    $stmt->close();

    $checkInfoSql = "SELECT client_fk FROM client_personal_info WHERE client_fk = ?";

    $stmt = $conn->prepare($checkInfoSql);

    if (!$stmt) {
        die("SQL prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $clientPk);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();

        echo "<script>alert('Client personal information record already exists.'); window.location.href='client_info.php';</script>";
        exit();
    }

    $stmt->close();

    $insertSql = "INSERT INTO client_personal_info
                  (client_fk, street_number, street_name, city, state, zip_code, client_phone)
                  VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($insertSql);

    if (!$stmt) {
        die("SQL prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "issssss",
        $clientPk,
        $streetNumber,
        $streetName,
        $city,
        $state,
        $zipCode,
        $clientPhone
    );

    if ($stmt->execute()) {
        echo "<script>alert('Client information record created successfully.'); window.location.href='client_info.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error creating client information record.');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Information</title>
    <link rel="stylesheet" href="Project1style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="EntireForm">

    <h1>New Client Personal Information</h1>

    <form method="post">

        <div>
            <label class="label">Client ID</label>
            <div class="inputRow">
                <input type="text" name="clientID" required>
            </div>
        </div>

        <div>
            <label class="label">Street Number</label>
            <div class="inputRow">
                <input type="text" name="streetNumber" required>
            </div>
        </div>

        <div>
            <label class="label">Street Name</label>
            <div class="inputRow">
                <input type="text" name="streetName" required>
            </div>
        </div>

        <div>
            <label class="label">City</label>
            <div class="inputRow">
                <input type="text" name="city" required>
            </div>
        </div>

        <div>
            <label class="label">State</label>
            <div class="inputRow">
                <input type="text" name="state" maxlength="2" required>
            </div>
        </div>

        <div>
            <label class="label">Zip Code</label>
            <div class="inputRow">
                <input type="text" name="zipCode" required>
            </div>
        </div>

        <div>
            <label class="label">Client Phone Number</label>
            <div class="inputRow">
                <input type="text" name="clientPhone" required>
            </div>
        </div>

        <div>
            <input type="submit" name="submitClientInfo" value="Create Client Info">
        </div>

    </form>
</div>

</body>
</html>