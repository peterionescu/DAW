<?php
session_start();
require "db.php";
require "auth.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    echo "Nu ai drepturi sa vezi inscrieri.";
    exit;
}

$sql = "SELECT i.id, s.nume AS s_nume, s.prenume AS s_prenume,
               d.nume AS d_nume, d.semestru, d.an
        FROM inscrieri i
        JOIN studenti s ON i.student_id = s.id
        JOIN discipline d ON i.disciplina_id = d.id
        ORDER BY i.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inscrieri</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Inscrieri (studenti la discipline)</h2>
<?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin") { ?>
    <p><a href="inscriere_add.php">Adauga inscriere</a></p>
<?php } ?>

<?php if ($result && $result->num_rows > 0) { ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Disciplina</th>
            <th>Semestru</th>
            <th>An</th>
            <th>Actiuni</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["s_nume"] . " " . $row["s_prenume"]); ?></td>
                <td><?php echo htmlspecialchars($row["d_nume"]); ?></td>
                <td><?php echo $row["semestru"]; ?></td>
                <td><?php echo $row["an"]; ?></td>
                <td>
                    <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin") { ?>
                        <form method="post" action="inscriere_delete.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <button type="submit" onclick="return confirm('Stergi inscrierea?');">Delete</button>
                        </form>
                    <?php } else { ?>
                        -
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php } else { ?>
    <p>Nu exista inscrieri.</p>
<?php } ?>

</body>
</html>
