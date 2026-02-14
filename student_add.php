<?php
session_start();
require "db.php";
require "auth.php";

$eroare = "";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa adaugi studenti.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrf = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";
    $nume = trim($_POST["nume"]);
    $prenume = trim($_POST["prenume"]);
    $grupa = trim($_POST["grupa"]);
    $an_studiu = intval($_POST["an_studiu"]);

    if (!csrf_check($csrf)) {
        $eroare = "Cerere invalida (CSRF).";
    } elseif ($nume == "" || $prenume == "" || $grupa == "" || $an_studiu <= 0) {
        $eroare = "Completeaza toate campurile corect.";
    } else {
        $nume = $conn->real_escape_string($nume);
        $prenume = $conn->real_escape_string($prenume);
        $grupa = $conn->real_escape_string($grupa);

        $sql = "INSERT INTO studenti (nume, prenume, grupa, an_studiu)
                VALUES ('$nume', '$prenume', '$grupa', $an_studiu)";
        if ($conn->query($sql)) {
            header("Location: studenti.php");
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
    <title>Adauga student</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Adauga student</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <label>Nume:</label><br>
    <input type="text" name="nume"><br><br>

    <label>Prenume:</label><br>
    <input type="text" name="prenume"><br><br>

    <label>Grupa:</label><br>
    <input type="text" name="grupa"><br><br>

    <label>An studiu:</label><br>
    <input type="number" name="an_studiu"><br><br>

    <button type="submit">Salveaza</button>
</form>

</body>
</html>
