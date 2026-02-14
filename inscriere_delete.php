<?php
session_start();
require "db.php";
require "auth.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa stergi inscrieri.";
    exit;
}

require_post();
$csrf = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";
if (!csrf_check($csrf)) {
    echo "Cerere invalida (CSRF).";
    exit;
}

$id = isset($_POST["id"]) ? intval($_POST["id"]) : 0;
if ($id > 0) {
    $conn->query("DELETE FROM inscrieri WHERE id = $id");
}

header("Location: inscrieri.php");
exit;
?>
