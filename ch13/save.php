<?php
header('Content-Type: application/json');
$name = trim($_POST['name'] ?? '');
$text = trim($_POST['text'] ?? '');

if ($name === '' || $text === '') {
    http_response_code(422);
    echo json_encode(['message' => 'Enter a name and a message.']);
} else {
    // a real program stores the message here
    $length = mb_strlen($text);
    echo json_encode(['message' => "Thank you, $name. The message has $length characters."]);
}
