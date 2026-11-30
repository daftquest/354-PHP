<?php  //start php code
// that PHP will return JSON data(browser)
header("Content-Type: application/json");

// make sure the user submit the email text using POST(POST means submit data to the server)
if ($_SERVER["REQUEST_METHOD"] != "POST") { // php built in array
    http_response_code(405);// 405 wrong http request method
    echo json_encode(["error" => "Your request is not valid"]);
    exit;
}

//a variable that will get the email content from webpage(html tyra)
$emailContent = $_POST["emailContent"] ?? "";

// if the email is empty or just spaces , we would not process
if (!is_string($emailContent) || trim($emailContent) == "") {
    http_response_code(400); // 400 bad request
    echo json_encode(["error" => "Email Content cannot be empty"]);
    exit;
}

//connect php to Dean's code ,php func that Loads the file only once per request
require_once "detector.php"; // maybe diff name(Dean)

// Send the email to Dean's function(maybe diff name)
$isScam = detectSuspiciousEmail($emailContent);

// final output  to return based on Dean's result
if ($isScam) {
    $status = "Suspicious";
    $outputMessage = "Warning: This email contains potentially suspicious content.";
} else {
    $status = "Not Suspicious";
    $outputMessage = "Email scan complete. No suspicious content was detected.";
}

// Store the variables in an associative array instead of each variable seprtly
$scanResult = [ "status" => $status, "outputMessage" => $outputMessage ];

// the location of the JSON file for save result(emails with data)
$jsonFile = __DIR__ . "/emailHistory.json";

if (file_exists($jsonFile)) { //saved results
    $emailHistory = json_decode(file_get_contents($jsonFile), true);
} else {
    $emailHistory = [];
}

//if it is not an array
if (!is_array($emailHistory)) {
    http_response_code(500);
    echo json_encode(["error" => "The saved email data is not correct."]);
    exit;
}

// then add the new email scan result
$emailHistory[] = [ "emailContent" => $emailContent, "status" => $status,"ScanDate" => date("m-d-Y H:i:s")];
// Save the updated email history in the JSON file
$saveResult = file_put_contents( $jsonFile, json_encode($emailHistory, JSON_PRETTY_PRINT));

// if saving failed
if ($saveResult === false) {
    http_response_code(500);
    echo json_encode(["error" => "Could not save the email results."]);
    exit;
}
// send it back to the webpage for final result
echo json_encode($scanResult);
?>












