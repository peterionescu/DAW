<?php
session_start();
require "db.php";
require "auth.php";

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$eroare = "";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa editezi studenti.";
    exit;
}

$student = null;
if ($id > 0) {
    $res = $conn->query("SELECT * FROM studenti WHERE id = $id");
    if ($res && $res->num_rows == 1) {
        $student = $res->fetch_assoc();
    }
}

if (!$student) {
    echo "Student inexistent.";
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

        $sql = "UPDATE studenti
                SET nume = '$nume', prenume = '$prenume', grupa = '$grupa', an_studiu = $an_studiu
                WHERE id = $id";
        if ($conn->query($sql)) {
            header("Location: studenti.php");
            exit;
        } else {
            $eroare = "Eroare la actualizare.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Editeaza student</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Editeaza student</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <label>Nume:</label><br>
    <input type="text" name="nume" value="<?php echo htmlspecialchars($student["nume"]); ?>"><br><br>

    <label>Prenume:</label><br>
    <input type="text" name="prenume" value="<?php echo htmlspecialchars($student["prenume"]); ?>"><br><br>

    <label>Grupa:</label><br>
    <input type="text" name="grupa" value="<?php echo htmlspecialchars($student["grupa"]); ?>"><br><br>

    <label>An studiu:</label><br>
    <input type="number" name="an_studiu" value="<?php echo $student["an_studiu"]; ?>"><br><br>

    <button type="submit">Salveaza</button>
</form>

</body>
</html>
