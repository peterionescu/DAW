<?php
session_start();
require "db.php";
require "auth.php";

if (!isset($_SESSION["rol"]) || ($_SESSION["rol"] != "admin" && $_SESSION["rol"] != "profesor")) {
    echo "Nu ai drepturi sa vezi studentii.";
    exit;
}

$result = $conn->query("SELECT * FROM studenti ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Studenti</title>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Studenti</h2>
<?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin") { ?>
    <p><a href="student_add.php">Adauga student</a></p>
    <p>
        <a href="studenti_import.php">Import Excel</a> |
        <a href="studenti_export_xls.php">Export Excel</a>
    </p>
<?php } ?>

<?php if ($result && $result->num_rows > 0) { ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nume</th>
            <th>Prenume</th>
            <th>Grupa</th>
            <th>An studiu</th>
            <th>Actiuni</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["nume"]); ?></td>
                <td><?php echo htmlspecialchars($row["prenume"]); ?></td>
                <td><?php echo htmlspecialchars($row["grupa"]); ?></td>
                <td><?php echo $row["an_studiu"]; ?></td>
                <td>
                    <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin") { ?>
                        <a href="student_edit.php?id=<?php echo $row["id"]; ?>">Edit</a> |
                        <form method="post" action="student_delete.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <button type="submit" onclick="return confirm('Stergi studentul?');">Delete</button>
                        </form>
                    <?php } else { ?>
                        -
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php } else { ?>
    <p>Nu exista studenti.</p>
<?php } ?>

</body>
</html>
