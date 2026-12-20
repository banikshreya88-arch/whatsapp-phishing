<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents('php://input'), true);
    $chats = $data['chats'];
    file_put_contents('chats.txt', $chats, FILE_APPEND);
    echo "Data received successfully!";
}
?>
