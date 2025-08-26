<?php
$host = "localhost";
$user = "root";   
$pass = "";       
$db   = "blog_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(" Datenbankverbindung fehlgeschlagen: " . $conn->connect_error);
}
?>

