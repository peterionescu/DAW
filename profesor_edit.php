<?php
session_start();
require "db.php";
require "auth.php";

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$eroare = "";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa editezi profesori.";
    exit;
}

$profesor = null;
if ($id > 0) {
    $res = $conn->query("SELECT * FROM profesori WHERE id = $id");
    if ($res && $res->num_rows == 1) {
        $profesor = $res->fetch_assoc();
    }
}

if (!$profesor) {
    echo "Profesor inexistent.";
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

        $sql = "UPDATE profesori
                SET nume = '$nume', prenume = '$prenume', departament = '$departament'
                WHERE id = $id";
        if ($conn->query($sql)) {
            header("Location: profesori.php");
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
    <title>Editeaza profesor</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Editeaza profesor</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <label>Nume:</label><br>
    <input type="text" name="nume" value="<?php echo htmlspecialchars($profesor["nume"]); ?>"><br><br>

    <label>Prenume:</label><br>
    <input type="text" name="prenume" value="<?php echo htmlspecialchars($profesor["prenume"]); ?>"><br><br>

    <label>Departament:</label><br>
    <input type="text" name="departament" value="<?php echo htmlspecialchars($profesor["departament"]); ?>"><br><br>

    <button type="submit">Salveaza</button>
</form>

</body>
</html>
