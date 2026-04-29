<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db.php";

if (!isset($_SESSION['designer_pk'])) {
    echo "<script>alert('Please log in first.'); window.location.href='Project1index.html';</script>";
    exit();
}

if (isset($_POST['submitAdditionalSpecs'])) {

    $meetingID             = trim($_POST['meetingID']);
    $additionalServiceType = trim($_POST['additionalServiceType']);
    $additionalCost        = trim($_POST['additionalCost']);

    $designerPk = $_SESSION['designer_pk'];

    $meetingSql = "SELECT client_fk FROM meetings
                   WHERE meeting_id_number = ?
                   AND designer_fk = ?";

    $stmt = $conn->prepare($meetingSql);

    if (!$stmt) {
        die("SQL prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ii", $meetingID, $designerPk);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        echo "<script>alert('Meeting not found. Please check the information and re-enter valid data.'); window.location.href='additional_specs.php';</script>";
        exit();
    }

    $stmt->bind_result($clientPk);
    $stmt->fetch();
    $stmt->close();

    $specSql = "SELECT client_fk FROM design_specs WHERE client_fk = ?";

    $stmt = $conn->prepare($specSql);

    if (!$stmt) {
        die("SQL prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $clientPk);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        $stmt->close();

        echo "<script>alert('Design specs do not exist for this project. Please request design specs first.'); window.location.href='additional_specs.php';</script>";
        exit();
    }

    $stmt->close();

    $insertSql = "INSERT INTO additional_design_specs
                  (client_fk, additional_service_type, additional_cost)
                  VALUES (?, ?, ?)";

    $stmt = $conn->prepare($insertSql);

    if (!$stmt) {
        die("SQL prepare failed: " . $conn->error);
    }

    $stmt->bind_param("isd", $clientPk, $additionalServiceType, $additionalCost);

    if ($stmt->execute()) {
        echo "<script>alert('Additional design specs added successfully.'); window.location.href='additional_specs.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error adding additional design specs.');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Additional Design Specs</title>
    <link rel="stylesheet" href="Project1style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="EntireForm">
    <h1>Request Additional Design Specs</h1>

    <form method="post">

        <div>
            <label class="label">Meeting ID</label>
            <div class="inputRow">
                <input type="text" name="meetingID" required>
            </div>
        </div>

        <div>
            <label class="label">Additional Design Service Type</label>
            <div class="inputRow">
                <input type="text" name="additionalServiceType" required>
            </div>
        </div>

        <div>
            <label class="label">Additional Cost</label>
            <div class="inputRow">
                <input type="text" name="additionalCost" required>
            </div>
        </div>

        <div>
            <input type="submit" name="submitAdditionalSpecs" value="Request Additional Specs">
        </div>

    </form>
</div>

</body>
</html>