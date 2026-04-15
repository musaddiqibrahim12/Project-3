<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['designer_pk'])) {
    header("Location: index.html");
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
$stmt->bind_param("i", $designerPk);
$stmt->execute();
$result = $stmt->get_result();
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

            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['designer_first_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['designer_last_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['designer_id_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['designer_phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['designer_email']); ?></td>
                    <td><?php echo htmlspecialchars($row['client_first_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['client_last_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['client_id_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['street_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['street_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['city']); ?></td>
                    <td><?php echo htmlspecialchars($row['state']); ?></td>
                    <td><?php echo htmlspecialchars($row['zip_code']); ?></td>
                    <td><?php echo htmlspecialchars($row['client_phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['meeting_id_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['meeting_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['meeting_time']); ?></td>
                    <td><?php echo htmlspecialchars($row['design_service_type']); ?></td>
                    <td><?php echo htmlspecialchars($row['design_cost']); ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>