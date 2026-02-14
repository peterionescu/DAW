<?php
session_start();
require "db.php";
require "auth.php";

$eroare = "";
$profesori = $conn->query("SELECT id, nume, prenume FROM profesori ORDER BY nume");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa adaugi discipline.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrf = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";
    $nume = trim($_POST["nume"]);
    $semestru = intval($_POST["semestru"]);
    $credite = intval($_POST["credite"]);
    $an = intval($_POST["an"]);
    $profesor_id = intval($_POST["profesor_id"]);

    if (!csrf_check($csrf)) {
        $eroare = "Cerere invalida (CSRF).";
    } elseif ($nume == "" || $semestru <= 0 || $credite <= 0 || $an <= 0 || $profesor_id <= 0) {
        $eroare = "Completeaza toate campurile corect.";
    } else {
        $nume = $conn->real_escape_string($nume);
        $sql = "INSERT INTO discipline (nume, semestru, credite, an, profesor_id)
                VALUES ('$nume', $semestru, $credite, $an, $profesor_id)";
        if ($conn->query($sql)) {
            header("Location: discipline.php");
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
    <title>Adauga disciplina</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Adauga disciplina</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <label>Nume:</label><br>
    <input type="text" name="nume"><br><br>

    <label>Semestru:</label><br>
    <input type="number" name="semestru"><br><br>

    <label>Credite:</label><br>
    <input type="number" name="credite"><br><br>

    <label>An:</label><br>
    <input type="number" name="an"><br><br>

    <label>Profesor:</label><br>
    <select name="profesor_id">
        <option value="">-- alege --</option>
        <?php if ($profesori && $profesori->num_rows > 0) { ?>
            <?php while ($p = $profesori->fetch_assoc()) { ?>
                <option value="<?php echo $p["id"]; ?>">
                    <?php echo htmlspecialchars($p["nume"] . " " . $p["prenume"]); ?>
                </option>
            <?php } ?>
        <?php } ?>
    </select><br><br>

    <button type="submit">Salveaza</button>
</form>

</body>
</html>
