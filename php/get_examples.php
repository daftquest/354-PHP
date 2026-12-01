<?php

header("Content-Type: application/json");

// Only allow GET requests
if ($_SERVER["REQUEST_METHOD"] != "GET") {
    http_response_code(405);
    echo json_encode(["error" => "Invalid request"]);
    exit;
}

// Load the existing function that reads scam_emails.txt
require_once __DIR__ . "/detector.php";

// Get the saved scam emails
$examples = loadScamEmails();

// Return them as JSON
echo json_encode($examples);

?>
