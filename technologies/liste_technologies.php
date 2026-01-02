<?php
session_start();
include "../config/connDB.php";

if (!isset($_SESSION["conn"])) {
    header("location:../auth/login.php");
    exit;
}

$re = $pdo->prepare(
    "SELECT T.*, COUNT(PT.projet_id) nb_projets
     FROM technologies T
     LEFT JOIN projet_technologie PT ON T.id = PT.technologie_id
     GROUP BY T.id"
);
$re->execute();
$techs = $re->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Technologies</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Liste des technologies</h2>

<a class="btn-add" href="ajout_technologie.php">+ Ajouter technologie</a>

<table>
<tr>
    <th>Nom</th>
    <th>Description</th>
    <th>Nb projets</th>
    <th>Actions</th>
</tr>

<?php foreach($techs as $t): ?>
<tr>
    <td><?= $t->nom ?></td>
    <td><?= $t->description ?></td>
    <td><?= $t->nb_projets ?></td>
    <td>
        <a class="btn-info" href="details_technologie.php?id=<?= $t->id ?>">Détails</a>
        <a class="btn-edit" href="modifier_technologie.php?id=<?= $t->id ?>">Modifier</a>
        <a class="btn-del" href="supprimer_technologie.php?id=<?= $t->id ?>"
           onclick="return confirm('Supprimer ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach ?>
</table>
</div>

</body>
</html>
