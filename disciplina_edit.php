<?php
session_start();
require "db.php";
require "auth.php";

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$eroare = "";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa editezi discipline.";
    exit;
}

$disciplina = null;
if ($id > 0) {
    $res = $conn->query("SELECT * FROM discipline WHERE id = $id");
    if ($res && $res->num_rows == 1) {
        $disciplina = $res->fetch_assoc();
    }
}

if (!$disciplina) {
    echo "Disciplina inexistenta.";
    exit;
}

$profesori = $conn->query("SELECT id, nume, prenume FROM profesori ORDER BY nume");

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
        $sql = "UPDATE discipline
                SET nume = '$nume', semestru = $semestru, credite = $credite, an = $an, profesor_id = $profesor_id
                WHERE id = $id";
        if ($conn->query($sql)) {
            header("Location: discipline.php");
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
    <title>Editeaza disciplina</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Editeaza disciplina</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <label>Nume:</label><br>
    <input type="text" name="nume" value="<?php echo htmlspecialchars($disciplina["nume"]); ?>"><br><br>

    <label>Semestru:</label><br>
    <input type="number" name="semestru" value="<?php echo $disciplina["semestru"]; ?>"><br><br>

    <label>Credite:</label><br>
    <input type="number" name="credite" value="<?php echo $disciplina["credite"]; ?>"><br><br>

    <label>An:</label><br>
    <input type="number" name="an" value="<?php echo $disciplina["an"]; ?>"><br><br>

    <label>Profesor:</label><br>
    <select name="profesor_id">
        <option value="">-- alege --</option>
        <?php if ($profesori && $profesori->num_rows > 0) { ?>
            <?php while ($p = $profesori->fetch_assoc()) { ?>
                <option value="<?php echo $p["id"]; ?>" <?php if ($p["id"] == $disciplina["profesor_id"]) echo "selected"; ?>>
                    <?php echo htmlspecialchars($p["nume"] . " " . $p["prenume"]); ?>
                </option>
            <?php } ?>
        <?php } ?>
    </select><br><br>

    <button type="submit">Salveaza</button>
</form>

</body>
</html>
