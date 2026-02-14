<?php
session_start();
require "db.php";
require "auth.php";

$rol = isset($_SESSION["rol"]) ? $_SESSION["rol"] : "";
$user_id = intval($_SESSION["user_id"]);

if ($rol != "admin" && $rol != "profesor") {
    echo "Nu ai drepturi sa editezi note.";
    exit;
}

function convertToDbDate($dateStr) {
    $dateStr = trim($dateStr);
    if ($dateStr == "") {
        return "";
    }
    $parts = explode("/", $dateStr);
    if (count($parts) != 3) {
        return "";
    }
    $day = intval($parts[0]);
    $month = intval($parts[1]);
    $year = intval($parts[2]);
    if ($day <= 0 || $month <= 0 || $year <= 0) {
        return "";
    }
    return sprintf("%04d-%02d-%02d", $year, $month, $day);
}

function convertFromDbDate($dateStr) {
    $dateStr = trim($dateStr);
    if ($dateStr == "") {
        return "";
    }
    $parts = explode("-", $dateStr);
    if (count($parts) != 3) {
        return $dateStr;
    }
    return $parts[2] . "/" . $parts[1] . "/" . $parts[0];
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$eroare = "";

if ($rol == "admin") {
    $q = "SELECT n.id, n.valoare, n.data_nota,
                 s.nume AS s_nume, s.prenume AS s_prenume,
                 d.nume AS d_nume
          FROM note n
          JOIN studenti s ON n.student_id = s.id
          JOIN discipline d ON n.disciplina_id = d.id
          WHERE n.id = $id
          LIMIT 1";
} else {
    $q = "SELECT n.id, n.valoare, n.data_nota,
                 s.nume AS s_nume, s.prenume AS s_prenume,
                 d.nume AS d_nume
          FROM note n
          JOIN studenti s ON n.student_id = s.id
          JOIN discipline d ON n.disciplina_id = d.id
          JOIN profesori p ON d.profesor_id = p.id
          WHERE n.id = $id AND p.user_id = $user_id
          LIMIT 1";
}
$res = $conn->query($q);
$nota = null;
if ($res && $res->num_rows == 1) {
    $nota = $res->fetch_assoc();
}

if (!$nota) {
    echo "Nota inexistenta sau nu ai drepturi.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrf = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";
    $valoare = intval($_POST["valoare"]);
    $data_nota = trim($_POST["data_nota"]);

    if (!csrf_check($csrf)) {
        $eroare = "Cerere invalida (CSRF).";
    } elseif ($valoare <= 0) {
        $eroare = "Completeaza toate campurile corect.";
    } else {
        if ($data_nota == "") {
            $data_nota = date("Y-m-d");
        } else {
            $conv = convertToDbDate($data_nota);
            if ($conv == "") {
                $eroare = "Data trebuie in format dd/mm/yyyy.";
            } else {
                $data_nota = $conv;
            }
        }
        if ($eroare == "") {
            $sql = "UPDATE note SET valoare = $valoare, data_nota = '$data_nota' WHERE id = $id";
            if ($conn->query($sql)) {
                header("Location: note.php");
                exit;
            } else {
                $eroare = "Eroare la actualizare.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Editeaza nota</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Editeaza nota</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>

<p><strong>Student:</strong> <?php echo htmlspecialchars($nota["s_nume"] . " " . $nota["s_prenume"]); ?></p>
<p><strong>Disciplina:</strong> <?php echo htmlspecialchars($nota["d_nume"]); ?></p>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <label>Nota:</label><br>
    <input type="number" name="valoare" value="<?php echo $nota["valoare"]; ?>"><br><br>

    <label>Data (dd/mm/yyyy):</label><br>
    <input type="text" name="data_nota" value="<?php echo convertFromDbDate($nota["data_nota"]); ?>" placeholder="dd/mm/yyyy"><br><br>

    <button type="submit">Salveaza</button>
</form>

</body>
</html>
