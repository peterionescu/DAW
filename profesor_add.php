<?php
session_start();
require "db.php";
require "auth.php";

$eroare = "";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa adaugi profesori.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrf = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";
    $nume = trim($_POST["nume"]);
    $prenume = trim($_POST["prenume"]);
    $departament = trim($_POST["departament"]);

    if (!csrf_check($csrf)) {
        $eroare = "Cerere invalida (CSRF).";
    } elseif ($nume == "" || $prenume == "" || $departament == "") {
        $eroare = "Completeaza toate campurile corect.";
    } else {
        $nume = $conn->real_escape_string($nume);
        $prenume = $conn->real_escape_string($prenume);
        $departament = $conn->real_escape_string($departament);

        $sql = "INSERT INTO profesori (nume, prenume, departament)
                VALUES ('$nume', '$prenume', '$departament')";
        if ($conn->query($sql)) {
            header("Location: profesori.php");
            exit;
        } else {
            $eroare = "Eroare la salvare.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Adauga profesor</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Adauga profesor</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <label>Nume:</label><br>
    <input type="text" name="nume"><br><br>

    <label>Prenume:</label><br>
    <input type="text" name="prenume"><br><br>

    <label>Departament:</label><br>
    <input type="text" name="departament"><br><br>

    <button type="submit">Salveaza</button>
</form>

</body>
</html>
