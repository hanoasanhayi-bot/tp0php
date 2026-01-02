<?php
session_start();
include "../config/connDB.php";

if (!isset($_SESSION["conn"])) {
    header("location:../auth/login.php");
    exit;
}

if (isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $desc = $_POST['description'];

    if (!empty($nom)) {
        $re = $pdo->prepare(
            "INSERT INTO technologies(nom,description)
             VALUES(?,?)"
        );
        $re->execute([$nom,$desc]);

        header("location:liste_technologies.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Ajouter technologie</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Ajouter technologie</h2>

<form method="post">
    <label>Nom</label>
    <input type="text" name="nom">

    <label>Description</label>
    <textarea name="description"></textarea>

    <br><br>
    <button name="ajouter">Ajouter</button>
    <a class="btn-back" href="liste_technologies.php">Annuler</a>
</form>

</div>
</body>
</html>
