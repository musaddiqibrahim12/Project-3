<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db.php";

if (!isset($_SESSION['designer_pk'])) {
    echo "<script>alert('Please log in first.'); window.location.href='Project1index.html';</script>";
    exit();
}

if (isset($_POST['submitSpecs'])) {
    $meetingID   = trim($_POST['meetingID']);
    $serviceType = trim($_POST['designServiceType']);
    $designCost  = trim($_POST['designCost']);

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
        echo "<script>alert('No design meeting has been scheduled. Please check the information and re-enter valid data.'); window.location.href='request_specs.php';</script>";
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

    if ($stmt->num_rows > 0) {
        $stmt->close();

        echo "<script>
                if (confirm('Design specs already exist for this project. Press OK to go to Request Additional Design Specs.')) {
                    window.location.href='additional_specs.php';
                } else {
                    window.location.href='request_specs.php';
                }
              </script>";
        exit();
    }

    $stmt->close();

    $insertSql = "INSERT INTO design_specs
                  (client_fk, design_service_type, design_cost)
                  VALUES (?, ?, ?)";

    $stmt = $conn->prepare($insertSql);

    if (!$stmt) {
        die("SQL prepare failed: " . $conn->error);
    }

    $stmt->bind_param("isd", $clientPk, $serviceType, $designCost);

    if ($stmt->execute()) {
        echo "<script>alert('Design specs request added successfully.'); window.location.href='request_specs.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error adding design specs.');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Design Specs</title>
    <link rel="stylesheet" href="Project1style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="EntireForm">
    <h1>Design Services Specs</h1>

    <form method="post">
        <div>
            <label class="label">Meeting ID</label>
            <div class="inputRow">
                <input type="text" name="meetingID" required>
            </div>
        </div>

        <div>
            <label class="label">Type of Design Services Requested</label>
            <div class="inputRow">
                <input type="text" name="designServiceType" required>
            </div>
        </div>

        <div>
            <label class="label">Cost of Design Specs</label>
            <div class="inputRow">
                <input type="text" name="designCost" required>
            </div>
        </div>

        <div>
            <input type="submit" name="submitSpecs" value="Request Design Specs">
        </div>
    </form>
</div>

</body>
</html>