<?php
session_start();
require "db.php";
require "auth.php";

$rol = isset($_SESSION["rol"]) ? $_SESSION["rol"] : "";
$user_id = intval($_SESSION["user_id"]);

function formatDate($dateStr) {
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

$cond = "";
$mesaj = "";

if ($rol == "admin") {
    $cond = "";
} elseif ($rol == "profesor") {
    $res = $conn->query("SELECT id FROM profesori WHERE user_id = $user_id LIMIT 1");
    if ($res && $res->num_rows == 1) {
        $prof = $res->fetch_assoc();
        $prof_id = intval($prof["id"]);
        $cond = "WHERE d.profesor_id = $prof_id";
    } else {
        $mesaj = "Nu esti asociat unui profesor in baza de date.";
        $cond = "WHERE 1=0";
    }
} elseif ($rol == "student") {
    $res = $conn->query("SELECT id FROM studenti WHERE user_id = $user_id LIMIT 1");
    if ($res && $res->num_rows == 1) {
        $stud = $res->fetch_assoc();
        $stud_id = intval($stud["id"]);
        $cond = "WHERE n.student_id = $stud_id";
    } else {
        $mesaj = "Nu esti asociat unui student in baza de date.";
        $cond = "WHERE 1=0";
    }
} else {
    $mesaj = "Rol necunoscut.";
    $cond = "WHERE 1=0";
}

$sql = "SELECT n.id, n.valoare, n.data_nota,
               s.nume AS s_nume, s.prenume AS s_prenume,
               d.nume AS d_nume, d.semestru, d.an, d.credite
        FROM note n
        JOIN studenti s ON n.student_id = s.id
        JOIN discipline d ON n.disciplina_id = d.id
        $cond
        ORDER BY n.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Note</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Note</h2>

<?php if ($rol == "admin" || $rol == "profesor") { ?>
    <p><a href="nota_add.php">Adauga nota</a></p>
<?php } ?>

<?php if ($mesaj != "") { ?>
    <p style="color:#cc6600;"><?php echo $mesaj; ?></p>
<?php } ?>

<?php if ($result && $result->num_rows > 0) { ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Disciplina</th>
            <th>Semestru</th>
            <th>An</th>
            <th>Credite</th>
            <th>Nota</th>
            <th>Data</th>
            <th>Actiuni</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["s_nume"] . " " . $row["s_prenume"]); ?></td>
                <td><?php echo htmlspecialchars($row["d_nume"]); ?></td>
                <td><?php echo $row["semestru"]; ?></td>
                <td><?php echo $row["an"]; ?></td>
                <td><?php echo $row["credite"]; ?></td>
                <td><?php echo $row["valoare"]; ?></td>
                <td><?php echo formatDate($row["data_nota"]); ?></td>
                <td>
                    <?php if ($rol == "admin" || $rol == "profesor") { ?>
                        <a href="nota_edit.php?id=<?php echo $row["id"]; ?>">Edit</a> |
                        <form method="post" action="nota_delete.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <button type="submit" onclick="return confirm('Stergi nota?');">Delete</button>
                        </form>
                    <?php } else { ?>
                        -
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php } else { ?>
    <p>Nu exista note.</p>
<?php } ?>

</body>
</html>
