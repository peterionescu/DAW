<?php
session_start();
require "db.php";
require "auth.php";

$mesaj = "";
$rol = isset($_SESSION["rol"]) ? $_SESSION["rol"] : "";
$user_id = intval($_SESSION["user_id"]);

if ($rol == "student") {
    $res = $conn->query("SELECT id FROM studenti WHERE user_id = $user_id LIMIT 1");
    if ($res && $res->num_rows == 1) {
        $stud = $res->fetch_assoc();
        $stud_id = intval($stud["id"]);
        $sql = "SELECT d.id, d.nume, d.semestru, d.credite, d.an, d.profesor_id, p.nume AS p_nume, p.prenume AS p_prenume
                FROM discipline d
                JOIN inscrieri i ON i.disciplina_id = d.id
                LEFT JOIN profesori p ON d.profesor_id = p.id
                WHERE i.student_id = $stud_id
                ORDER BY d.id DESC";
    } else {
        $mesaj = "Nu esti asociat unui student in baza de date.";
        $sql = "SELECT d.id, d.nume, d.semestru, d.credite, d.an, d.profesor_id, p.nume AS p_nume, p.prenume AS p_prenume
                FROM discipline d
                LEFT JOIN profesori p ON d.profesor_id = p.id
                WHERE 1=0";
    }
} else {
    $sql = "SELECT d.id, d.nume, d.semestru, d.credite, d.an, d.profesor_id, p.nume AS p_nume, p.prenume AS p_prenume
            FROM discipline d
            LEFT JOIN profesori p ON d.profesor_id = p.id
            ORDER BY d.id DESC";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Discipline</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Discipline</h2>
<?php if ($mesaj != "") { ?>
    <p style="color:#cc6600;"><?php echo $mesaj; ?></p>
<?php } ?>

<?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin") { ?>
    <p><a href="disciplina_add.php">Adauga disciplina</a></p>
<?php } ?>

<?php if ($result && $result->num_rows > 0) { ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nume</th>
            <th>Semestru</th>
            <th>Credite</th>
            <th>An</th>
            <th>Profesor</th>
            <th>Actiuni</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["nume"]); ?></td>
                <td><?php echo $row["semestru"]; ?></td>
                <td><?php echo $row["credite"]; ?></td>
                <td><?php echo $row["an"]; ?></td>
                <td>
                    <?php
                    if ($row["p_nume"]) {
                        echo htmlspecialchars($row["p_nume"] . " " . $row["p_prenume"]);
                    } else {
                        echo "N/A";
                    }
                    ?>
                </td>
                <td>
                    <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin") { ?>
                        <a href="disciplina_edit.php?id=<?php echo $row["id"]; ?>">Edit</a> |
                        <form method="post" action="disciplina_delete.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <button type="submit" onclick="return confirm('Stergi disciplina?');">Delete</button>
                        </form>
                    <?php } else { ?>
                        -
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php } else { ?>
    <p>Nu exista discipline.</p>
<?php } ?>

</body>
</html>
