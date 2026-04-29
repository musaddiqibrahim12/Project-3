<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db.php";

if (!isset($_SESSION['designer_pk'])) {
    header("Location: Project1index.html");
    exit();
}

$designerPk = $_SESSION['designer_pk'];

$sql = "SELECT
            d.designer_first_name,
            d.designer_last_name,
            d.designer_id_number,
            d.designer_phone,
            d.designer_email,
            c.client_first_name,
            c.client_last_name,
            c.client_id_number,
            pi.street_number,
            pi.street_name,
            pi.city,
            pi.state,
            pi.zip_code,
            pi.client_phone,
            m.meeting_id_number,
            m.meeting_date,
            m.meeting_time,
            ds.design_service_type,
            ds.design_cost
        FROM designers d
        JOIN designer_clients dc ON d.designer_pk = dc.designer_fk
        JOIN clients c ON dc.client_fk = c.client_pk
        LEFT JOIN client_personal_info pi ON c.client_pk = pi.client_fk
        LEFT JOIN meetings m ON c.client_pk = m.client_fk AND d.designer_pk = m.designer_fk
        LEFT JOIN design_specs ds ON c.client_pk = ds.client_fk
        WHERE d.designer_pk = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $designerPk);
$stmt->execute();
$stmt->store_result();

$stmt->bind_result(
    $designerFirstName,
    $designerLastName,
    $designerIDNumber,
    $designerPhone,
    $designerEmail,
    $clientFirstName,
    $clientLastName,
    $clientIDNumber,
    $streetNumber,
    $streetName,
    $city,
    $state,
    $zipCode,
    $clientPhone,
    $meetingIDNumber,
    $meetingDate,
    $meetingTime,
    $designServiceType,
    $designCost
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Designer Account</title>
    <link rel="stylesheet" href="Project1style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="EntireForm">
    <h1>Designer Account Information</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Designer First Name</th>
            <th>Designer Last Name</th>
            <th>Designer ID</th>
            <th>Designer Phone</th>
            <th>Designer Email</th>
            <th>Client First Name</th>
            <th>Client Last Name</th>
            <th>Client ID</th>
            <th>Street Number</th>
            <th>Street Name</th>
            <th>City</th>
            <th>State</th>
            <th>Zip Code</th>
            <th>Client Phone</th>
            <th>Meeting ID</th>
            <th>Meeting Date</th>
            <th>Meeting Time</th>
            <th>Design Service Type</th>
            <th>Design Cost</th>
        </tr>

        <?php while ($stmt->fetch()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($designerFirstName ?? ""); ?></td>
                <td><?php echo htmlspecialchars($designerLastName ?? ""); ?></td>
                <td><?php echo htmlspecialchars($designerIDNumber ?? ""); ?></td>
                <td><?php echo htmlspecialchars($designerPhone ?? ""); ?></td>
                <td><?php echo htmlspecialchars($designerEmail ?? ""); ?></td>
                <td><?php echo htmlspecialchars($clientFirstName ?? ""); ?></td>
                <td><?php echo htmlspecialchars($clientLastName ?? ""); ?></td>
                <td><?php echo htmlspecialchars($clientIDNumber ?? ""); ?></td>
                <td><?php echo htmlspecialchars($streetNumber ?? ""); ?></td>
                <td><?php echo htmlspecialchars($streetName ?? ""); ?></td>
                <td><?php echo htmlspecialchars($city ?? ""); ?></td>
                <td><?php echo htmlspecialchars($state ?? ""); ?></td>
                <td><?php echo htmlspecialchars($zipCode ?? ""); ?></td>
                <td><?php echo htmlspecialchars($clientPhone ?? ""); ?></td>
                <td><?php echo htmlspecialchars($meetingIDNumber ?? ""); ?></td>
                <td><?php echo htmlspecialchars($meetingDate ?? ""); ?></td>
                <td><?php echo htmlspecialchars($meetingTime ?? ""); ?></td>
                <td><?php echo htmlspecialchars($designServiceType ?? ""); ?></td>
                <td><?php echo htmlspecialchars($designCost ?? ""); ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>