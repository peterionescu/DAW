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
$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $confirm = trim($_POST["confirm"]);
    $rol = isset($_POST["rol"]) ? trim($_POST["rol"]) : "";
    $profesor_id = intval($_POST["profesor_id"]);
    $student_id = intval($_POST["student_id"]);

    $captcha = isset($_POST["g-recaptcha-response"]) ? $_POST["g-recaptcha-response"] : "";

    $captcha = isset($_POST["g-recaptcha-response"]) ? $_POST["g-recaptcha-response"] : "";
    $csrf = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";

    if ($username == "" || $password == "" || $confirm == "" || $rol == "") {
        $eroare = "Completeaza toate campurile.";
    } elseif ($password != $confirm) {
        $eroare = "Parolele nu se potrivesc.";
    } elseif ($rol != "profesor" && $rol != "student") {
        $eroare = "Rol invalid.";
    } elseif (!csrf_check($csrf)) {
        $eroare = "Cerere invalida (CSRF).";
    } elseif (!verify_recaptcha($recaptcha_secret_key, $captcha)) {
        $eroare = "Te rog confirma reCAPTCHA.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $check = $stmt->get_result();
        if ($check && $check->num_rows > 0) {
            $eroare = "Username exista deja.";
        } else {
            if ($rol == "profesor") {
                if ($profesor_id <= 0) {
                    $eroare = "Completeaza ID-ul profesorului.";
                } else {
                    $res = $conn->query("SELECT id, user_id FROM profesori WHERE id = $profesor_id LIMIT 1");
                    if (!$res || $res->num_rows == 0) {
                        $eroare = "Profesor inexistent.";
                    } else {
                        $row = $res->fetch_assoc();
                        if (!is_null($row["user_id"]) && intval($row["user_id"]) > 0) {
                            $eroare = "Profesorul are deja cont.";
                        }
                    }
                }
            } elseif ($rol == "student") {
                if ($student_id <= 0) {
                    $eroare = "Completeaza ID-ul studentului.";
                } else {
                    $res = $conn->query("SELECT id, user_id FROM studenti WHERE id = $student_id LIMIT 1");
                    if (!$res || $res->num_rows == 0) {
                        $eroare = "Student inexistent.";
                    } else {
                        $row = $res->fetch_assoc();
                        if (!is_null($row["user_id"]) && intval($row["user_id"]) > 0) {
                            $eroare = "Studentul are deja cont.";
                        }
                    }
                }
            }
        }

        if ($eroare == "") {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, rol) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hash, $rol);
            if ($stmt->execute()) {
                $new_id = $conn->insert_id;
                if ($rol == "profesor") {
                    $ok = $conn->query("UPDATE profesori SET user_id = $new_id WHERE id = $profesor_id AND user_id IS NULL");
                } else {
                    $ok = $conn->query("UPDATE studenti SET user_id = $new_id WHERE id = $student_id AND user_id IS NULL");
                }

                if ($ok && $conn->affected_rows > 0) {
                    $mesaj = "Cont creat. Te poti autentifica.";
                } else {
                    $conn->query("DELETE FROM users WHERE id = $new_id");
                    $eroare = "Nu s-a putut lega contul de student/profesor.";
                }
            } else {
                $eroare = "Eroare la inregistrare.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inregistrare</title>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
<h2>Inregistrare</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>
<?php if ($mesaj != "") { ?>
    <p style="color:green;"><?php echo $mesaj; ?></p>
<?php } ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <label>Username:</label><br>
    <input type="text" name="username"><br><br>

    <label>Parola:</label><br>
    <input type="password" name="password"><br><br>

    <label>Confirma parola:</label><br>
    <input type="password" name="confirm"><br><br>

    <label>Rol:</label><br>
    <select name="rol">
        <option value="">-- alege --</option>
        <option value="profesor">Profesor</option>
        <option value="student">Student</option>
    </select><br><br>

    <label>ID Profesor (doar pentru rol Profesor):</label><br>
    <input type="number" name="profesor_id"><br><br>

    <label>ID Student (doar pentru rol Student):</label><br>
    <input type="number" name="student_id"><br><br>

    <div class="g-recaptcha" data-sitekey="<?php echo $recaptcha_site_key; ?>"></div><br>

    <button type="submit">Creaza cont</button>
</form>

<p>Ai deja cont? <a href="login.php">Login</a></p>
</body>
</html>
