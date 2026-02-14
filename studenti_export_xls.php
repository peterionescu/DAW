<?php
session_start();
require "db.php";
require "auth.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa exporti studenti.";
    exit;
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=studenti.xls");

$result = $conn->query("SELECT id, nume, prenume, grupa, an_studiu FROM studenti ORDER BY id DESC");

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nume</th><th>Prenume</th><th>Grupa</th><th>An studiu</th></tr>";
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . htmlspecialchars($row["nume"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["prenume"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["grupa"]) . "</td>";
        echo "<td>" . $row["an_studiu"] . "</td>";
        echo "</tr>";
    }
}
echo "</table>";
?>
