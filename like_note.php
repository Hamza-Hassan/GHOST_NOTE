<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw JSON input from JavaScript
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'];

    if ($id) {
        // 1. Update database
        $stmt = $pdo->prepare("UPDATE notes SET likes = likes + 1 WHERE id = ?");
        $stmt->execute([$id]);

        // 2. Fetch the new count to send back to the user
        $stmt = $pdo->prepare("SELECT likes FROM notes WHERE id = ?");
        $stmt->execute([$id]);
        $newCount = $stmt->fetchColumn();

        // 3. Return the new count
        echo $newCount;
    }
}
?>