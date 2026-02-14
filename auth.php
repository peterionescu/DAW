<?php
require "security.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION["rol"]) && isset($conn)) {
    $uid = intval($_SESSION["user_id"]);
    $res = $conn->query("SELECT rol FROM users WHERE id = $uid LIMIT 1");
    if ($res && $res->num_rows == 1) {
        $row = $res->fetch_assoc();
        $_SESSION["rol"] = $row["rol"];
    }
}
?>
