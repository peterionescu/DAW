<?php
function csrf_token() {
    if (!isset($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function csrf_check($token) {
    return isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
}

function require_post() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo "Cerere invalida.";
        exit;
    }
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, "UTF-8");
}
?>
