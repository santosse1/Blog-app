<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Neuen Beitrag erstellen</title>
</head>
<body>
    <h1>📝 Neuen Beitrag erstellen</h1>
    <form method="POST">
        <label>Titel:</label><br>
        <input type="text" name="title" required><br><br>
        <label>Inhalt:</label><br>
        <textarea name="content" rows="6" cols="40" required></textarea><br><br>
        <button type="submit">Speichern</button>
    </form>
    <a href="index.php">⬅️ Zurück</a>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);

    $sql = "INSERT INTO posts (title, content) VALUES ('$title', '$content')";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "Fehler: " . $conn->error;
    }
}
?>
