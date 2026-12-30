<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = "";

    $email = "";

    $starsign = "";

    $continent = "";

    $comment = "";


    if(isset($_POST["name"])) {

        $name = filter_var($_POST["name"], FILTER_SANITIZE_STRING);

    }

    if(isset($_POST["email"])) {

        $email = str_replace(array("\r", "\n", "%0a", "%0d"), '', $_POST["email"]);

        $email = filter_var($email, FILTER_VALIDATE_EMAIL);

    }

    if(isset($_POST["starsign"])) {

        $starsign = filter_var($_POST["starsign"], FILTER_SANITIZE_STRING);

    }

    if(isset($_POST["continent"])) {

        $continent = filter_var($_POST["continent"], FILTER_SANITIZE_STRING);

    }

    if(isset($_POST["comment"])) {

        $comment = htmlspecialchars($_POST["comment"]);

    }

    $recipient = "ned.treacher@gmail.com";


    $headers  = 'MIME-Version: 1.0' . "\r\n"

    .'Content-type: text/html; charset=utf-8' . "\r\n"

    .'From: ' . $email . "\r\n";

    $email_content = "<html><body>";

    $email_content .= "<table style='font-family: 'Trebuchet MS', sans-serif;'><tbody><tr><td style='background: #eee; padding: 10px;'>Name</td><td style='background: #fda; padding: 10px;'>$name</td></tr>";

    $email_content .= "<tr><td style='background: #eee; padding: 10px;'>Email</td><td style='background: whitesmoke; padding: 10px;'>$email</td></tr>";

    $email_content .= "<tr><td style='background: #eee; padding: 10px;'>Star Sign</td><td style='background: whitesmoke; padding: 10px;'>$starsign</td></tr>";

    $email_content .= "<tr><td style='background: #eee; padding: 10px;'>Continent</td><td style='background: whitesmoke; padding: 10px;'>$continent</td></tr>";

    $email_content .= "<tr><td style='background: #eee; padding: 10px;'>Message</td><td style='background: whitesmoke; padding: 10px;'>$comment</td></tr>";

    $email_content .= "<p style='font-family: 'Trebuchet MS', sans-serif; font-size: 1.25rem;'><strong>Message from $name &mdash;</strong><i> $comment</i>.</p>";

    $email_content .= '</body></html>';

    echo htmlspecialchars($email_content);


    if(mail($recipient, "Message from eddyn.nz", $email_content, $headers)) {

        echo '<p>Thanks for your message!</p>';

    } else {

        echo '<p>Sadly, your message was lost to the great void. Try again? Y/N</p>';

    }

    

} else {

    echo '<p>Something went wrong. Try again? Y/N</p>';

}

?>
