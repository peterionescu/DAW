<?php
session_start();
require "db.php";
require "auth.php";

$rol = isset($_SESSION["rol"]) ? $_SESSION["rol"] : "";
$user_id = intval($_SESSION["user_id"]);

if ($rol != "admin" && $rol != "profesor") {
    echo "Nu ai drepturi sa adaugi note.";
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

$eroare = "";
$inscrieri = null;

if ($rol == "admin") {
    $sql = "SELECT i.id, s.nume AS s_nume, s.prenume AS s_prenume,
                   d.nume AS d_nume, d.semestru, d.an
            FROM inscrieri i
            JOIN studenti s ON i.student_id = s.id
            JOIN discipline d ON i.disciplina_id = d.id
            ORDER BY s.nume";
    $inscrieri = $conn->query($sql);
} else {
    $res = $conn->query("SELECT id FROM profesori WHERE user_id = $user_id LIMIT 1");
    if ($res && $res->num_rows == 1) {
        $prof = $res->fetch_assoc();
        $prof_id = intval($prof["id"]);
        $sql = "SELECT i.id, s.nume AS s_nume, s.prenume AS s_prenume,
                       d.nume AS d_nume, d.semestru, d.an
                FROM inscrieri i
                JOIN studenti s ON i.student_id = s.id
                JOIN discipline d ON i.disciplina_id = d.id
                WHERE d.profesor_id = $prof_id
                ORDER BY s.nume";
        $inscrieri = $conn->query($sql);
    } else {
        $eroare = "Nu esti asociat unui profesor in baza de date.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrf = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";
    $inscriere_id = intval($_POST["inscriere_id"]);
    $valoare = intval($_POST["valoare"]);
    $data_nota = trim($_POST["data_nota"]);

    if (!csrf_check($csrf)) {
        $eroare = "Cerere invalida (CSRF).";
    } elseif ($inscriere_id <= 0 || $valoare <= 0) {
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
            if ($rol == "admin") {
                $q = "SELECT i.student_id, i.disciplina_id
                      FROM inscrieri i
                      WHERE i.id = $inscriere_id
                      LIMIT 1";
            } else {
                $q = "SELECT i.student_id, i.disciplina_id
                      FROM inscrieri i
                      JOIN discipline d ON i.disciplina_id = d.id
                      JOIN profesori p ON d.profesor_id = p.id
                      WHERE i.id = $inscriere_id AND p.user_id = $user_id
                      LIMIT 1";
            }

            $res = $conn->query($q);
            if ($res && $res->num_rows == 1) {
                $row = $res->fetch_assoc();
                $student_id = intval($row["student_id"]);
                $disciplina_id = intval($row["disciplina_id"]);

                $check = $conn->query("SELECT id FROM note WHERE student_id = $student_id AND disciplina_id = $disciplina_id LIMIT 1");
                if ($check && $check->num_rows > 0) {
                    $eroare = "Nota exista deja pentru acest student si disciplina.";
                } else {
                    $sql = "INSERT INTO note (student_id, disciplina_id, valoare, data_nota)
                            VALUES ($student_id, $disciplina_id, $valoare, '$data_nota')";
                    if ($conn->query($sql)) {
                        header("Location: note.php");
                        exit;
                    } else {
                        $eroare = "Eroare la salvare.";
                    }
                }
            } else {
                $eroare = "Inscriere invalida.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Adauga nota</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Adauga nota</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>

<?php if ($inscrieri && $inscrieri->num_rows > 0) { ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

        <label>Student + disciplina:</label><br>
        <select name="inscriere_id">
            <option value="">-- alege --</option>
            <?php while ($i = $inscrieri->fetch_assoc()) { ?>
                <option value="<?php echo $i["id"]; ?>">
                    <?php
                        echo htmlspecialchars($i["s_nume"] . " " . $i["s_prenume"] . " - " . $i["d_nume"] . " (an " . $i["an"] . ", sem " . $i["semestru"] . ")");
                    ?>
                </option>
            <?php } ?>
        </select><br><br>

        <label>Nota:</label><br>
        <input type="number" name="valoare"><br><br>

        <label>Data (dd/mm/yyyy):</label><br>
        <input type="text" name="data_nota" placeholder="dd/mm/yyyy"><br><br>

        <button type="submit">Salveaza</button>
    </form>
<?php } else { ?>
    <p>Nu exista inscrieri disponibile.</p>
<?php } ?>

</body>
</html>
