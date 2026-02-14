<?php
session_start();
require "db.php";
require "auth.php";

$rol = isset($_SESSION["rol"]) ? $_SESSION["rol"] : "";
$user_id = intval($_SESSION["user_id"]);

if ($rol != "admin" && $rol != "profesor") {
    echo "Nu ai drepturi sa stergi note.";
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
    if ($rol == "admin") {
        $conn->query("DELETE FROM note WHERE id = $id");
    } else {
        $q = "DELETE n FROM note n
              JOIN discipline d ON n.disciplina_id = d.id
              JOIN profesori p ON d.profesor_id = p.id
              WHERE n.id = $id AND p.user_id = $user_id";
        $conn->query($q);
    }
}

header("Location: note.php");
exit;
?>
