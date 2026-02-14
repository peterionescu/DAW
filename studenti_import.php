<?php
session_start();
require "db.php";
require "auth.php";
require "xlsx_reader.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa importi studenti.";
    exit;
}

$eroare = "";
$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrf = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";
    if (!csrf_check($csrf)) {
        $eroare = "Cerere invalida (CSRF).";
    } elseif (!isset($_FILES["fisier"]) || $_FILES["fisier"]["error"] != 0) {
        $eroare = "Eroare la upload.";
    } else {
        $rows = read_xlsx($_FILES["fisier"]["tmp_name"]);
        if ($rows === false) {
            $eroare = "Fisier Excel invalid.";
        } else {
            $stmt = $conn->prepare("INSERT INTO studenti (nume, prenume, grupa, an_studiu) VALUES (?, ?, ?, ?)");
            $count = 0;
            $skipped = 0;

            foreach ($rows as $idx => $row) {
                $nume = isset($row[0]) ? trim($row[0]) : "";
                $prenume = isset($row[1]) ? trim($row[1]) : "";
                $grupa = isset($row[2]) ? trim($row[2]) : "";
                $an_studiu = isset($row[3]) ? intval($row[3]) : 0;

                if ($idx == 0 && strtolower($nume) == "nume") {
                    continue;
                }

                if ($nume == "" && $prenume == "" && $grupa == "" && $an_studiu == 0) {
                    $skipped++;
                    continue;
                }

                if ($nume == "" || $prenume == "" || $grupa == "" || $an_studiu <= 0) {
                    $skipped++;
                    continue;
                }

                $stmt->bind_param("sssi", $nume, $prenume, $grupa, $an_studiu);
                if ($stmt->execute()) {
                    $count++;
                } else {
                    $skipped++;
                }
            }

            $mesaj = "Import finalizat. Adaugati: $count, sariti: $skipped.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Import studenti (Excel)</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Import studenti (Excel)</h2>

<?php if ($eroare != "") { ?>
    <p style="color:red;"><?php echo $eroare; ?></p>
<?php } ?>
<?php if ($mesaj != "") { ?>
    <p style="color:green;"><?php echo $mesaj; ?></p>
<?php } ?>

<p>Fisierul trebuie sa aiba coloanele: nume, prenume, grupa, an_studiu.</p>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
    <input type="file" name="fisier" accept=".xlsx">
    <button type="submit">Importa</button>
</form>

</body>
</html>
