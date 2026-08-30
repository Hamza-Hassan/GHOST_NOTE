<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghost Note</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&display=swap" rel="stylesheet">
</head>
<body>

    <div class="overlay"></div>

    <header>
        <h1>Ghost Note 👻</h1>
        <p>Drop a secret. Nobody knows it's you.</p>
    </header>

    <main class="wall">
    <?php
    $stmt = $pdo->query("SELECT * FROM notes ORDER BY id DESC");
    while ($row = $stmt->fetch()) {
        $rotate = rand(-5, 5); 
        echo "<div class='note {$row['color']}' style='transform: rotate({$rotate}deg);'>";
        echo "<p>{$row['message']}</p>";
        
        // --- NEW CODE STARTS HERE ---
        echo "<div class='interactions'>";
            // We use 'data-id' to store the ID inside the HTML element so JS can find it
            echo "<button class='heart-btn' onclick='likeNote({$row['id']}, this)'>❤️ <span id='count-{$row['id']}'>{$row['likes']}</span></button>";
        echo "</div>";
        // --- NEW CODE ENDS HERE ---
        
        echo "</div>";
    }
    ?>
    </main>

    <div class="fab-container">
        <form action="save_note.php" method="POST">
            <input type="text" name="message" placeholder="Type your secret..." required autocomplete="off">
            <button type="submit">POST</button>
        </form>
    </div>

    <script>
    function likeNote(noteId, buttonElement) {
        // 1. Send data to PHP without reloading the page
        fetch('like_note.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: noteId })
        })
        .then(response => response.text())
        .then(newCount => {
            // 2. Update the number on the screen
            const countSpan = document.getElementById('count-' + noteId);
            countSpan.innerText = newCount;
            
            // 3. Make the button look "active" (visual feedback)
            buttonElement.classList.add('liked');
        });
    }
    </script>

</body>
</html>