<?php
session_start();
require "db.php";
require "recaptcha.php";
require "security.php";

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$eroare = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $captcha = isset($_POST["g-recaptcha-response"]) ? $_POST["g-recaptcha-response"] : "";

    $captcha = isset($_POST["g-recaptcha-response"]) ? $_POST["g-recaptcha-response"] : "";
    $csrf = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";

    if ($username == "" || $password == "") {
        $eroare = "Completeaza toate campurile.";
    } elseif (!csrf_check($csrf)) {
        $eroare = "Cerere invalida (CSRF).";
    } elseif (!verify_recaptcha($recaptcha_secret_key, $captcha)) {
        $eroare = "Te rog confirma reCAPTCHA.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, rol FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row["password"])) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $row["id"];
                $_SESSION["username"] = $row["username"];
                $_SESSION["rol"] = $row["rol"];
                header("Location: index.php");
                exit;
            } else {
                $eroare = "Parola gresita.";
            }
        } else {
            $eroare = "Utilizator inexistent.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
<h2>Autentificare</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <label>Username:</label><br>
    <input type="text" name="username"><br><br>

    <label>Parola:</label><br>
    <input type="password" name="password"><br><br>

    <div class="g-recaptcha" data-sitekey="<?php echo $recaptcha_site_key; ?>"></div><br>

    <button type="submit">Login</button>
</form>

<p>Nu ai cont? <a href="register.php">Inregistrare</a></p>
</body>
</html>
