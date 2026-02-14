<?php
if (isset($_SESSION["username"])) {
    $user = htmlspecialchars($_SESSION["username"]);
} else {
    $user = "";
}
?>
<div style="padding:10px; background:#f2f2f2; margin-bottom:15px;">
    <a href="index.php">Acasa</a> |
    <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin") { ?>
        <a href="studenti.php">Studenti</a> |
        <a href="profesori.php">Profesori</a> |
        <a href="discipline.php">Discipline</a> |
        <a href="inscrieri.php">Inscrieri</a> |
        <a href="note.php">Note</a> |
        <a href="statistici_note.php">Statistici note</a> |
    <?php } elseif (isset($_SESSION["rol"]) && $_SESSION["rol"] == "profesor") { ?>
        <a href="studenti.php">Studenti</a> |
        <a href="profesori.php">Profesori</a> |
        <a href="discipline.php">Discipline</a> |
        <a href="note.php">Note</a> |
        <a href="statistici_note.php">Statistici note</a> |
    <?php } elseif (isset($_SESSION["rol"]) && $_SESSION["rol"] == "student") { ?>
        <a href="discipline.php">Discipline</a> |
        <a href="note.php">Note</a> |
        <a href="statistici_note.php">Statistici note</a> |
    <?php } ?>
    <a href="logout.php">Logout</a>
    <?php if ($user != "") { ?>
        <span style="float:right;">Utilizator: <?php echo $user; ?></span>
    <?php } ?>
</div>
