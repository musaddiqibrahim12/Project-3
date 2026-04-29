<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db.php";

if (!isset($_SESSION['designer_pk'])) {
    echo "<script>alert('Please log in first.'); window.location.href='Project1index.html';</script>";
    exit();
}

if (isset($_POST['submitCancel'])) {
    $meetingID  = trim($_POST['meetingID']);
    $newDate    = isset($_POST['newDate']) ? trim($_POST['newDate']) : "";
    $newTime    = isset($_POST['newTime']) ? trim($_POST['newTime']) : "";
    $actionType = trim($_POST['actionType']);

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
        echo "<script>alert('Meeting ID does not exist. Please re-enter valid data.'); window.location.href='cancel_meeting.php';</script>";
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

    $designSpecsExist = ($stmt->num_rows > 0);
    $stmt->close();

    if (!$designSpecsExist) {
        $deleteSql = "DELETE FROM meetings WHERE meeting_id_number = ? AND designer_fk = ?";

        $stmt = $conn->prepare($deleteSql);

        if (!$stmt) {
            die("SQL prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ii", $meetingID, $designerPk);

        if ($stmt->execute()) {
            echo "<script>alert('Meeting cancelled. Designer ID: " . $_SESSION['designer_id_number'] . " Client ID: $clientPk Meeting ID: $meetingID'); window.location.href='cancel_meeting.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error cancelling meeting.');</script>";
        }

        $stmt->close();
    }

    if ($designSpecsExist) {
        if ($actionType === "reschedule") {
            if ($newDate === "" || $newTime === "") {
                echo "<script>alert('Please enter a new date and time to reschedule.'); window.location.href='cancel_meeting.php';</script>";
                exit();
            }

            $updateSql = "UPDATE meetings
                          SET meeting_date = ?, meeting_time = ?
                          WHERE meeting_id_number = ? AND designer_fk = ?";

            $stmt = $conn->prepare($updateSql);

            if (!$stmt) {
                die("SQL prepare failed: " . $conn->error);
            }

            $stmt->bind_param("ssii", $newDate, $newTime, $meetingID, $designerPk);

            if ($stmt->execute()) {
                echo "<script>alert('Meeting rescheduled. Designer ID: " . $_SESSION['designer_id_number'] . " Client ID: $clientPk Meeting ID: $meetingID New Date: $newDate New Time: $newTime'); window.location.href='cancel_meeting.php';</script>";
                exit();
            } else {
                echo "<script>alert('Error rescheduling meeting.');</script>";
            }

            $stmt->close();
        } else {
            $deleteSql = "DELETE FROM meetings WHERE meeting_id_number = ? AND designer_fk = ?";

            $stmt = $conn->prepare($deleteSql);

            if (!$stmt) {
                die("SQL prepare failed: " . $conn->error);
            }

            $stmt->bind_param("ii", $meetingID, $designerPk);

            if ($stmt->execute()) {
                echo "<script>alert('Meeting cancelled and not rescheduled. Designer ID: " . $_SESSION['designer_id_number'] . " Client ID: $clientPk Meeting ID: $meetingID'); window.location.href='cancel_meeting.php';</script>";
                exit();
            } else {
                echo "<script>alert('Error cancelling meeting.');</script>";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Meeting</title>
    <link rel="stylesheet" href="Project1style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="EntireForm">
    <h1>Cancel A Client's Design Meeting</h1>

    <form method="post">
        <div>
            <label class="label">Meeting ID</label>
            <div class="inputRow">
                <input type="text" name="meetingID" required>
            </div>
        </div>

        <div>
            <label class="label">Action Type</label>
            <div class="inputRow">
                <select name="actionType" required>
                    <option value="cancel">Cancel Meeting</option>
                    <option value="reschedule">Reschedule Meeting</option>
                </select>
            </div>
        </div>

        <div>
            <label class="label">New Meeting Date (only for reschedule)</label>
            <div class="inputRow">
                <input type="date" name="newDate">
            </div>
        </div>

        <div>
            <label class="label">New Meeting Time (only for reschedule)</label>
            <div class="inputRow">
                <input type="time" name="newTime">
            </div>
        </div>

        <div>
            <input type="submit" name="submitCancel" value="Submit Cancellation Request">
        </div>
    </form>
</div>

</body>
</html>