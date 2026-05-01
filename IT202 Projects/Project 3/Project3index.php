<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "Project3db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Chat Application</title>

    <link rel="stylesheet" href="Project3style.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="Project3script.js"></script>
</head>

<body>

<div class="chatContainer">

    <h1>Simple Chat Application</h1>

    <form id="chatForm">

        <label>Username:</label>
        <select id="username" name="username">
            <option value="">Select User</option>

            <?php
            $sql = "SELECT username FROM users_chat";
            $result = $conn->query($sql);

            if (!$result) {
                die("Query failed: " . $conn->error);
            }

            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['username'] . "'>" . $row['username'] . "</option>";
            }
            ?>
        </select>

        <label>Password:</label>
        <input type="password" id="password" name="password">

        <label>Person To Chat With:</label>
        <input type="text" id="chatWith" name="chatWith">

        <label>Message:</label>
        <textarea id="message" name="message"></textarea>

        <button type="button" id="sendButton">Send Message</button>

    </form>

    <h2>Chat Messages</h2>

    <textarea id="chatArea" readonly></textarea>

</div>

</body>
</html>