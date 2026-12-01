<?php

// First, normalize the text so that it can be read more easily in the regex system
function normalizeText($text) {
    $text = strtolower(trim($text));
    return preg_replace('/\s+/', ' ', $text);
}

// Read the list of known scam emails to later detect if the given email is found.
function loadScamEmails() {
    $file = __DIR__ . '/../data/scam_emails.txt';

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);

    $blocks = preg_split('/-{5,}/', $content);

    $emails = [];

    foreach ($blocks as $block) {
        $email = [
            'sender' => '',
            'title' => '',
            'body' => ''
        ];

        $currentField = null;

        foreach (explode("\n", $block) as $line) {
            if (preg_match('/^(Sender|Title|Body):\s*(.*)$/i', trim($line), $matches)) {
                $currentField = strtolower($matches[1]);
                $email[$currentField] = $matches[2];
            } elseif ($currentField !== null) {
                $email[$currentField] .= "\n" . $line;
            }
        }

        if (!empty(trim($email['sender'])) ||
            !empty(trim($email['title'])) ||
            !empty(trim($email['body']))) {
            $emails[] = $email;
        }
    }

    return $emails;
}

// Main bread and butter of detector.php, gives a verdict of "Suspicious" or "No Suspicious Indicators Found"
// based on if this code finds any "reasons".
function detectSuspiciousEmail($sender, $title, $body) {

    $reasons = [];

    $emailText = $title . "\n" . $body;

    $patternFile = __DIR__ . '/../patterns.json';

    if (file_exists($patternFile)) {
        $patternData = json_decode(file_get_contents($patternFile), true);

        if (isset($patternData['patterns'])) {
            foreach ($patternData['patterns'] as $pattern) {
                if (preg_match($pattern['regex'], $emailText)) {
                    $reasons[] = $pattern['description'];
                }
            }
        }
    }

    // Check if email body has a web link
    $urlPattern = '~\b(?:https?://|www\.)[^\s<>"\']+~i';
    if (preg_match($urlPattern, $body)) {
        $reasons[] = "The email contains a web link.";
    }

    // If the email is in scam_emails.txt, that's an issue.
    $knownEmails = loadScamEmails();

    foreach ($knownEmails as $known) {

        if (!empty($known['sender']) &&
            normalizeText($sender) === normalizeText($known['sender'])) {

            $reasons[] = "The sender address matches a known scam email.";
            break;
        }

        if (!empty($known['title']) &&
            !empty($known['body']) &&
            normalizeText($title) === normalizeText($known['title']) &&
            normalizeText($body) === normalizeText($known['body'])) {

            $reasons[] = "The email matches a previously reported scam email.";
            break;
        }
    }

    return [
        'verdict' => empty($reasons) ? 'No Suspicious Indicators Found' : 'Suspicious',
        'reasons' => $reasons
    ];
}

?>
