<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "Project3db.php";

if (isset($_POST['chatWith'])) {

    $chatWith = trim($_POST['chatWith']);

    if ($chatWith == "") {
        echo "Please enter a username to chat with.";
        exit();
    }

    $sql = "SELECT user_chat_message 
            FROM users_chat 
            WHERE username = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $chatWith);

    $stmt->execute();

    $stmt->bind_result($chatMessage);

    if ($stmt->fetch()) {
        echo $chatMessage;
    }
    else {
        echo "No user found with that username.";
    }

    $stmt->close();
}
else {
    echo "Missing username.";
}

$conn->close();
?>