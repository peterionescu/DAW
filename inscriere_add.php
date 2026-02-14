<?php
session_start();
require "db.php";
require "auth.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa adaugi inscrieri.";
    exit;
}

$eroare = "";
$studenti = $conn->query("SELECT id, nume, prenume FROM studenti ORDER BY nume");
$discipline = $conn->query("SELECT id, nume, semestru, an FROM discipline ORDER BY nume");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrf = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";
    $student_id = intval($_POST["student_id"]);
    $disciplina_id = intval($_POST["disciplina_id"]);

    if (!csrf_check($csrf)) {
        $eroare = "Cerere invalida (CSRF).";
    } elseif ($student_id <= 0 || $disciplina_id <= 0) {
        $eroare = "Completeaza toate campurile corect.";
    } else {
        $check = $conn->query("SELECT id FROM inscrieri WHERE student_id = $student_id AND disciplina_id = $disciplina_id LIMIT 1");
        if ($check && $check->num_rows > 0) {
            $eroare = "Inscrierea exista deja.";
        } else {
            $sql = "INSERT INTO inscrieri (student_id, disciplina_id) VALUES ($student_id, $disciplina_id)";
            if ($conn->query($sql)) {
                header("Location: inscrieri.php");
                exit;
            } else {
                $eroare = "Eroare la salvare.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Adauga inscriere</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Adauga inscriere</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <label>Student:</label><br>
    <select name="student_id">
        <option value="">-- alege --</option>
        <?php if ($studenti && $studenti->num_rows > 0) { ?>
            <?php while ($s = $studenti->fetch_assoc()) { ?>
                <option value="<?php echo $s["id"]; ?>">
                    <?php echo htmlspecialchars($s["nume"] . " " . $s["prenume"]); ?>
                </option>
            <?php } ?>
        <?php } ?>
    </select><br><br>

    <label>Disciplina:</label><br>
    <select name="disciplina_id">
        <option value="">-- alege --</option>
        <?php if ($discipline && $discipline->num_rows > 0) { ?>
            <?php while ($d = $discipline->fetch_assoc()) { ?>
                <option value="<?php echo $d["id"]; ?>">
                    <?php echo htmlspecialchars($d["nume"] . " (sem " . $d["semestru"] . ", an " . $d["an"] . ")"); ?>
                </option>
            <?php } ?>
        <?php } ?>
    </select><br><br>

    <button type="submit">Salveaza</button>
</form>

</body>
</html>
