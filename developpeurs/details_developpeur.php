<?php
session_start();
include "../connDB.php";

if (!isset($_SESSION["conn"])) {
    header("location:../auth/login.php");
    exit;
}

$id = $_GET['id'];

$re = $pdo->prepare("SELECT * FROM developpeurs WHERE id=?");
$re->execute([$id]);
$d = $re->fetch(PDO::FETCH_OBJ);

$re = $pdo->prepare(
"SELECT P.titre, A.role, A.date_affectation
 FROM affections A
 JOIN projets P ON P.id=A.projet_id
 WHERE A.developpeur_id=?");
$re->execute([$id]);
$projets = $re->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Détails</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2><?= $d->nom ?></h2>
<img src="../uploads/developpeurs/<?= $d->image ?>" width="150">

<p><b>Email :</b> <?= $d->email ?></p>
<p><b>Spécialité :</b> <?= $d->specialite ?></p>

<h3>Projets</h3>
<table>
<tr><th>Titre</th><th>Rôle</th><th>Date</th></tr>
<?php foreach($projets as $p): ?>
<tr>
<td><?= $p->titre ?></td>
<td><?= $p->role ?></td>
<td><?= $p->date_affectation ?></td>
</tr>
<?php endforeach ?>
</table>

<br>
<a class="btn-back" href="liste_developpeurs.php">Retour</a>
<a class="btn-edit" href="modifier_developpeur.php?id=<?= $id ?>">Modifier</a>
<a class="btn-del" href="supprimer_developpeur.php?id=<?= $id ?>"
onclick="return confirm('Confirmer ?')">Supprimer</a>
</div>

</body>
</html>
