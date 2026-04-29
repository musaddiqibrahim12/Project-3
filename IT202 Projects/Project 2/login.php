<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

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

$stmt->store_result();

if ($stmt->num_rows === 1) {

    $stmt->bind_result(
        $designerPk,
        $designerFirstName,
        $designerLastName,
        $designerPassword,
        $designerIDNumber,
        $designerPhone,
        $designerEmail
    );

    $stmt->fetch();

    $_SESSION['designer_pk'] = $designerPk;
    $_SESSION['designer_first_name'] = $designerFirstName;
    $_SESSION['designer_last_name'] = $designerLastName;
    $_SESSION['designer_id_number'] = $designerIDNumber;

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
            echo "<script>alert('Please select a transaction.'); window.location.href='Project1index.html';</script>";
            exit();
    }
} else {
    echo "<script>alert('Designer login information could not be verified.'); window.location.href='Project1index.html';</script>";
    exit();
}
?>