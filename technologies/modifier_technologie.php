<?php
session_start();
include "../config/connDB.php";

if (!isset($_SESSION["conn"])) {
    header("location:../auth/login.php");
    exit;
}

$id = $_GET['id'];

$re = $pdo->prepare("SELECT * FROM technologies WHERE id=?");
$re->execute([$id]);
$t = $re->fetch(PDO::FETCH_OBJ);

if (isset($_POST['modifier'])) {
    $nom = $_POST['nom'];
    $desc = $_POST['description'];

    $re = $pdo->prepare(
        "UPDATE technologies SET nom=?, description=? WHERE id=?"
    );
    $re->execute([$nom,$desc,$id]);

    header("location:details_technologie.php?id=".$id);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Modifier technologie</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Modifier technologie</h2>

<form method="post">
    <label>Nom</label>
    <input type="text" name="nom" value="<?= $t->nom ?>">

    <label>Description</label>
    <textarea name="description"><?= $t->description ?></textarea>

    <br><br>
    <button name="modifier">Modifier</button>
    <a class="btn-back" href="details_technologie.php?id=<?= $id ?>">Annuler</a>
</form>

</div>
</body>
</html>
