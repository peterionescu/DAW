<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "facultate_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Eroare conexiune: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>
