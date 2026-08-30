<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = htmlspecialchars($_POST['message']); // Sanitize input
    
    // Pick a random glass color class
    $colors = ['glass-blue', 'glass-pink', 'glass-green', 'glass-purple'];
    $randomColor = $colors[array_rand($colors)];

    $stmt = $pdo->prepare("INSERT INTO notes (message, color) VALUES (?, ?)");
    $stmt->execute([$message, $randomColor]);

    header("Location: index.php"); // Redirect back to home
    exit;
}
?>