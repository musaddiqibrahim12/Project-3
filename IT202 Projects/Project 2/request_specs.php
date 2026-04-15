<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['designer_pk'])) {
    echo "<script>alert('Please log in first.'); window.location.href='Project1index.html';</script>";
    exit();
}

if (isset($_POST['submitSpecs'])) {
    $meetingID        = trim($_POST['meetingID']);
    $serviceType      = trim($_POST['designServiceType']);
    $designCost       = trim($_POST['designCost']);

    $designerPk = $_SESSION['designer_pk'];

    // Check that a meeting exists for the logged-in designer
    $meetingSql = "SELECT * FROM meetings
                   WHERE meeting_id_number = ?
                   AND designer_fk = ?";
    $stmt = $conn->prepare($meetingSql);
    $stmt->bind_param("ii", $meetingID, $designerPk);
    $stmt->execute();
    $meetingResult = $stmt->get_result();

    if ($meetingResult->num_rows === 0) {
        echo "<script>alert('No design meeting has been scheduled. Please check the information and re-enter valid data.'); window.location.href='request_specs.php';</script>";
        exit();
    }

    $meetingRow = $meetingResult->fetch_assoc();
    $clientPk = $meetingRow['client_fk'];

    // Check whether design specs already exist
    $specSql = "SELECT * FROM design_specs WHERE client_fk = ?";
    $stmt = $conn->prepare($specSql);
    $stmt->bind_param("i", $clientPk);
    $stmt->execute();
    $specResult = $stmt->get_result();

    if ($specResult->num_rows > 0) {
        echo "<script>
                if (confirm('Design specs already exist for this project. Press OK to go to Request Additional Design Specs.')) {
                    window.location.href='additional_specs.php';
                } else {
                    window.location.href='request_specs.php';
                }
              </script>";
        exit();
    }

    // Insert new design specs
    $insertSql = "INSERT INTO design_specs
                  (client_fk, design_service_type, design_cost)
                  VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insertSql);
    $stmt->bind_param("isd", $clientPk, $serviceType, $designCost);

    if ($stmt->execute()) {
        echo "<script>alert('Design specs request added successfully.'); window.location.href='request_specs.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error adding design specs.');</script>";
    }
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