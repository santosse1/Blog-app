<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Mein Blog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Mein Blog</h1>
    <a href="create.php">📝 Neuen Beitrag erstellen</a>
    <hr>

    <?php
    $sql = "SELECT * FROM posts ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<h2>" . htmlspecialchars($row['title']) . "</h2>";
            echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
            echo "<small>Erstellt am: " . $row['created_at'] . "</small><br>";
            echo "<a href='edit.php?id=" . $row['id'] . "'>✏️ Bearbeiten</a> | ";
            echo "<a href='delete.php?id=" . $row['id'] . "' onclick=\"return confirm('Wirklich löschen?')\">🗑️ Löschen</a>";
            echo "<hr>";
        }
    } else {
        echo "<p>Keine Beiträge vorhanden.</p>";
    }
    ?>
</body>
</html>
