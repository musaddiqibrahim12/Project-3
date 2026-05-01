$(document).ready(function () {

    $("#sendButton").click(function () {

        let username = $("#username").val();
        let password = $("#password").val();
        let chatWith = $("#chatWith").val();
        let message = $("#message").val();

        if (username === "" || password === "" || chatWith === "" || message === "") {
            alert("Please fill in all fields.");
            return;
        }

        $.ajax({
            url: "send_message.php",
            type: "POST",
            data: {
                username: username,
                password: password,
                message: message
            },

            success: function (response) {

                alert(response);

                $("#message").val("");

                $.ajax({
                    url: "get_message.php",
                    type: "POST",
                    data: {
                        chatWith: chatWith
                    },

                    success: function (messageResponse) {
                        $("#chatArea").val(messageResponse);
                    },

                    error: function () {
                        alert("AJAX error: message could not be loaded.");
                    }
                });
            },

            error: function () {
                alert("AJAX error: message was not sent.");
            }
        });

    });

});