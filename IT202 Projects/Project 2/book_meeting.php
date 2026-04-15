<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['designer_pk'])) {
    echo "<script>alert('Please log in first.'); window.location.href='Project1index.html';</script>";
    exit();
}

if (isset($_POST['submitBooking'])) {
    $clientFirstName = trim($_POST['clientFirstName']);
    $clientLastName  = trim($_POST['clientLastName']);
    $clientID        = trim($_POST['clientID']);
    $meetingDate     = trim($_POST['meetingDate']);
    $meetingTime     = trim($_POST['meetingTime']);

    $designerPk = $_SESSION['designer_pk'];

    // Check if client exists
    $checkClientSql = "SELECT client_pk FROM clients
                       WHERE client_first_name = ?
                       AND client_last_name = ?
                       AND client_id_number = ?";
    $stmt = $conn->prepare($checkClientSql);
    $stmt->bind_param("sss", $clientFirstName, $clientLastName, $clientID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<script>
                if (confirm('Client does not exist. Press OK to re-enter data or Cancel to create a new client account.')) {
                    window.location.href='book_meeting.php';
                } else {
                    window.location.href='create_client.php';
                }
              </script>";
        exit();
    }

    $clientRow = $result->fetch_assoc();
    $clientPk = $clientRow['client_pk'];

    // Generate random meeting ID
    $meetingID = rand(1000, 9999);

    // Avoid duplicate random meeting IDs
    $checkMeetingIdSql = "SELECT meeting_pk FROM meetings WHERE meeting_id_number = ?";
    $stmt = $conn->prepare($checkMeetingIdSql);
    $stmt->bind_param("i", $meetingID);
    $stmt->execute();
    $meetingIdResult = $stmt->get_result();

    while ($meetingIdResult->num_rows > 0) {
        $meetingID = rand(1000, 9999);
        $stmt = $conn->prepare($checkMeetingIdSql);
        $stmt->bind_param("i", $meetingID);
        $stmt->execute();
        $meetingIdResult = $stmt->get_result();
    }

    // Link designer and client if not already linked
    $linkSql = "SELECT designer_client_pk FROM designer_clients
                WHERE designer_fk = ? AND client_fk = ?";
    $stmt = $conn->prepare($linkSql);
    $stmt->bind_param("ii", $designerPk, $clientPk);
    $stmt->execute();
    $linkResult = $stmt->get_result();

    if ($linkResult->num_rows === 0) {
        $insertLinkSql = "INSERT INTO designer_clients (designer_fk, client_fk) VALUES (?, ?)";
        $stmt = $conn->prepare($insertLinkSql);
        $stmt->bind_param("ii", $designerPk, $clientPk);
        $stmt->execute();
    }

    // Insert meeting
    $insertMeetingSql = "INSERT INTO meetings
                         (meeting_id_number, designer_fk, client_fk, meeting_date, meeting_time)
                         VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertMeetingSql);
    $stmt->bind_param("iiiss", $meetingID, $designerPk, $clientPk, $meetingDate, $meetingTime);

    if ($stmt->execute()) {
        echo "<script>alert('Design meeting booked successfully. Meeting ID: $meetingID'); window.location.href='book_meeting.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error booking design meeting.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Design Meeting</title>
    <link rel="stylesheet" href="Project1style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="EntireForm">
    <h1>Book A Client's Design Meeting</h1>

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
            <label class="label">Meeting Date</label>
            <div class="inputRow">
                <input type="date" name="meetingDate" required>
            </div>
        </div>

        <div>
            <label class="label">Meeting Time</label>
            <div class="inputRow">
                <input type="time" name="meetingTime" required>
            </div>
        </div>

        <div>
            <input type="submit" name="submitBooking" value="Book Meeting">
        </div>
    </form>
</div>

</body>
</html>