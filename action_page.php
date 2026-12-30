<?php

session_start();

$recipient = "ned.treacher@gmail.com";

function check_honeypot(){
    // check the honeypot
    if(filter_has_var(INPUT_POST, 'birthday')){
        $honeypot = trim($_POST['birthday']);
        if ($honeypot) {
            header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
            exit;
        }
    }
}

function send_email($email, $comment, $name, $starsign, $continent, $recipient) {
    // Email header
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=utf-8';
    $headers[] = "To: $recipient";
    $headers[] = "From: $email";
    $header = implode('\r\n', $headers);

    $email_content = "<html><body>";

    $email_content .= "<table style='font-family: 'Trebuchet MS', sans-serif;'><tbody><tr><td style='background: #eee; padding: 10px;'>Name</td><td style='background: #fda; padding: 10px;'>$name</td></tr>";

    $email_content .= "<tr><td style='background: #eee; padding: 10px;'>Star Sign</td><td style='background: whitesmoke; padding: 10px;'>$starsign</td></tr>";

    $email_content .= "<tr><td style='background: #eee; padding: 10px;'>Continent</td><td style='background: whitesmoke; padding: 10px;'>$continent</td></tr>";

    $email_content .= "<tr><td style='background: #eee; padding: 10px;'>Message</td><td style='background: whitesmoke; padding: 10px;'>$comment</td></tr>";

    $email_content .= '</body></html>';

    // send email
    mail($recipient, "Message from eddyn.nz", htmlspecialchars($email_content), $headers);
    
    }

$request_method = $_SERVER['REQUEST_METHOD'];

if($request_method == "POST") {

    $name = "";

    $email = "";

    $starsign = "";

    $continent = "";

    $comment = "";

    $config = [
        'mail' => [
            'to_email' => 'ned.treacher@gmail.com'
        ]
    ];

    // check honeypot
    check_honeypot();

    if(isset($_POST['name'])) {

        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);

    }

    if(isset($_POST['email'])) {

        $email = str_replace(array("\r", "\n", "%0a", "%0d"), '', $_POST['email']);

        $email = filter_var($email, FILTER_VALIDATE_EMAIL);

    }

    if(isset($_POST['starsign'])) {

        $starsign = filter_var($_POST['starsign'], FILTER_SANITIZE_STRING);

    }

    if(isset($_POST['continent'])) {

        $continent = filter_var($_POST['continent'], FILTER_SANITIZE_STRING);

    }

    if(isset($_POST['comment'])) {

        $comment = htmlspecialchars($_POST['comment']);

    }

    send_email($email, $comment, $name, $starsign, $continent, $config['mail']['to_email']);

    // success message
        $_SESSION['success_message'] =  'Thanks for the message!';

} 

else {

    echo '<p>Something went wrong. Try again? Y/N</p>';

}

header('Location: ' . $_SERVER['PHP_SELF'], true, 303);
    exit;

?>
