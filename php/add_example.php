<?php

// return JSON data to the browser
header("Content-Type: application/json");

// through the POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Invalid request"]);
    exit;
}

// email title and body from
$title = trim($_POST["title"] ?? "");
$body = trim($_POST["body"] ?? "");

// user should enter title and body
if ($title == "" || $body == "") {
    http_response_code(400);
    echo json_encode(["error" => "Please enter the title and body"]);
    exit;
}

// file for  stores scam emails
$fileName = __DIR__ . "/../data/scam_emails.txt";
$emailContent = "Title: " . $title . "\n";
$emailContent .= "Body: " . $body . "\n";
$emailContent .= "--------------------\n";

// save the new email without removing previous emails
$saved = file_put_contents($fileName, $emailContent, FILE_APPEND);

// check if the email was saved
if ($saved === false) {
    http_response_code(500);
    echo json_encode(["error" => "Could not save the email"]);
    exit;
}

// conform that email is saved
echo json_encode(["message" => "Email saved successfully"]);

?>