<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "Project3db.php";

if (isset($_POST['username']) && isset($_POST['password']) && isset($_POST['message'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $message = trim($_POST['message']);

    if ($username == "" || $password == "" || $message == "") {
        echo "All fields are required.";
        exit();
    }

    $sql = "UPDATE users_chat 
            SET user_chat_message = ? 
            WHERE username = ? AND user_password = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $message, $username, $password);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "Message sent successfully.";
    } else {
        echo "Invalid username or password.";
    }

    $stmt->close();
} else {
    echo "Missing form data.";
}

$conn->close();
?>