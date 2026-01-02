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

$re = $pdo->prepare(
    "SELECT P.titre, P.type_projet
     FROM projet_technologie PT
     JOIN projets P ON P.id = PT.projet_id
     WHERE PT.technologie_id=?"
);
$re->execute([$id]);
$projets = $re->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Détails technologie</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2><?= $t->nom ?></h2>
<p><?= $t->description ?></p>

<h3>Projets utilisant cette technologie</h3>

<table>
<tr>
    <th>Titre</th>
    <th>Type</th>
</tr>
<?php foreach($projets as $p): ?>
<tr>
    <td><?= $p->titre ?></td>
    <td><?= $p->type_projet ?></td>
</tr>
<?php endforeach ?>
</table>

<br>
<a class="btn-back" href="liste_technologies.php">Retour</a>
<a class="btn-edit" href="modifier_technologie.php?id=<?= $id ?>">Modifier</a>
<a class="btn-del" href="supprimer_technologie.php?id=<?= $id ?>"
onclick="return confirm('Supprimer ?')">Supprimer</a>

</div>
</body>
</html>
