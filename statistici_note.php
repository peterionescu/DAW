<?php
session_start();
require "db.php";
require "auth.php";

$rol = isset($_SESSION["rol"]) ? $_SESSION["rol"] : "";
$user_id = intval($_SESSION["user_id"]);
$stat_msg = "";
$cond = "";

if ($rol == "admin") {
    $cond = "";
} elseif ($rol == "profesor") {
    $res = $conn->query("SELECT id FROM profesori WHERE user_id = $user_id LIMIT 1");
    if ($res && $res->num_rows == 1) {
        $prof = $res->fetch_assoc();
        $prof_id = intval($prof["id"]);
        $cond = "WHERE d.profesor_id = $prof_id";
    } else {
        $stat_msg = "Nu esti asociat unui profesor in baza de date.";
        $cond = "WHERE 1=0";
    }
} elseif ($rol == "student") {
    $res = $conn->query("SELECT id FROM studenti WHERE user_id = $user_id LIMIT 1");
    if ($res && $res->num_rows == 1) {
        $stud = $res->fetch_assoc();
        $stud_id = intval($stud["id"]);
        $cond = "WHERE n.student_id = $stud_id";
    } else {
        $stat_msg = "Nu esti asociat unui student in baza de date.";
        $cond = "WHERE 1=0";
    }
} else {
    $stat_msg = "Rol necunoscut.";
    $cond = "WHERE 1=0";
}

$stats = ["picat" => 0, "medie" => 0, "mare" => 0];
$sql = "SELECT
            SUM(CASE WHEN n.valoare BETWEEN 1 AND 4 THEN 1 ELSE 0 END) AS picat,
            SUM(CASE WHEN n.valoare BETWEEN 5 AND 7 THEN 1 ELSE 0 END) AS medie,
            SUM(CASE WHEN n.valoare BETWEEN 8 AND 10 THEN 1 ELSE 0 END) AS mare
        FROM note n
        JOIN discipline d ON n.disciplina_id = d.id
        $cond";
$res = $conn->query($sql);
if ($res && $res->num_rows == 1) {
    $row = $res->fetch_assoc();
    $stats["picat"] = intval($row["picat"]);
    $stats["medie"] = intval($row["medie"]);
    $stats["mare"] = intval($row["mare"]);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Statistici note</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include "menu.php"; ?>

<h2>Statistici note (pe intervale)</h2>
<?php if ($stat_msg != "") { ?>
    <p style="color:#cc6600;"><?php echo $stat_msg; ?></p>
<?php } ?>

<canvas id="noteChart" width="400" height="200"></canvas>
<script>
    const ctx = document.getElementById("noteChart").getContext("2d");
    new Chart(ctx, {
        type: "bar",
        data: {
            labels: ["1-4 Picat", "5-7 Medie", "8-10 Mare"],
            datasets: [{
                label: "Numar note",
                data: [<?php echo $stats["picat"]; ?>, <?php echo $stats["medie"]; ?>, <?php echo $stats["mare"]; ?>],
                backgroundColor: ["#e74c3c", "#f1c40f", "#2ecc71"]
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    precision: 0
                }
            }
        }
    });
</script>

</body>
</html>
