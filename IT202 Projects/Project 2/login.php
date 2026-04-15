<?php
session_start();
require_once "db.php";

$firstName   = trim($_POST['designerFirstName']);
$lastName    = trim($_POST['designerLastName']);
$password    = trim($_POST['passwordBox']);
$designerID  = trim($_POST['designerID']);
$phone       = trim($_POST['designerPhoneNumber']);
$email       = trim($_POST['designerEmail']);
$transaction = $_POST['transactionSelect'];
$emailChecked = isset($_POST['emailCheckBox']);

$sql = "SELECT * FROM designers
        WHERE designer_first_name = ?
        AND designer_last_name = ?
        AND designer_password = ?
        AND designer_id_number = ?
        AND designer_phone = ?";

if ($emailChecked) {
    $sql .= " AND designer_email = ?";
}

$stmt = $conn->prepare($sql);

if ($emailChecked) {
    $stmt->bind_param("ssssss", $firstName, $lastName, $password, $designerID, $phone, $email);
} else {
    $stmt->bind_param("sssss", $firstName, $lastName, $password, $designerID, $phone);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $designer = $result->fetch_assoc();

    $_SESSION['designer_pk'] = $designer['designer_pk'];
    $_SESSION['designer_first_name'] = $designer['designer_first_name'];
    $_SESSION['designer_last_name'] = $designer['designer_last_name'];
    $_SESSION['designer_id_number'] = $designer['designer_id_number'];

    switch ($transaction) {
        case "option1":
            header("Location: search_account.php");
            exit();
        case "option2":
            header("Location: book_meeting.php");
            exit();
        case "option3":
            header("Location: cancel_meeting.php");
            exit();
        case "option4":
            header("Location: request_specs.php");
            exit();
        case "option5":
            header("Location: additional_specs.php");
            exit();
        case "option6":
            header("Location: create_client.php");
            exit();
        default:
            echo "<script>alert('Please select a transaction.'); window.location.href='index.html';</script>";
            exit();
    }
} else {
    echo "<script>alert('Designer login information could not be verified.'); window.location.href='index.html';</script>";
    exit();
}
?>