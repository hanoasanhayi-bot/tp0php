<?php
session_start();
include "../connDB.php";
if (!isset($_SESSION["conn"])) {
    header("location:../auth/login.php");
    exit;
}
$re = $pdo->prepare("SELECT * FROM projets");
$re->execute();
$projets = $re->fetchAll(PDO::FETCH_OBJ);
$nom = $_GET['nom'] ?? "";
$projet = $_GET['projet'] ?? "";
$sql = "SELECT D.*, COUNT(A.id) nb_projets
        FROM developpeurs D
        LEFT JOIN affections A ON D.id = A.developpeur_id
        LEFT JOIN projets P ON P.id = A.projet_id
        WHERE D.nom LIKE ?";
$params = ["%$nom%"];
if ($projet != "") {
    $sql .= " AND P.id=?";
    $params[] = $projet;
}
$sql .= " GROUP BY D.id";
$re = $pdo->prepare($sql);
$re->execute($params);
$devs = $re->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Développeurs</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h2>Liste des développeurs</h2>

<form>
<div>
    <input type="text" name="nom" placeholder="Nom développeur" value="<?= $nom ?>">
    <select name="projet">
        <option value="">-- Projet --</option>
        <?php foreach($projets as $p): ?>
            <option value="<?= $p->id ?>" <?= ($projet==$p->id)?"selected":"" ?>>
                <?= $p->titre ?>
            </option>
        <?php endforeach ?>
    </select>
    <button>Filtrer</button>
</div>
</form>

<a href="ajout_developpeur.php">+ Ajouter</a>

<table>
<tr>
    <th>Nom</th>
    <th>Spécialité</th>
    <th>Nb projets</th>
    <th>Actions</th>
</tr>
<?php foreach($devs as $d): ?>
<tr>
    <td><?= $d->nom ?></td>
    <td><?= $d->specialite ?></td>
    <td><?= $d->nb_projets ?></td>
    <td>
        <a class="btn-info" href="details_developpeur.php?id=<?= $d->id ?>">Détails</a>
        <a class="btn-edit" href="modifier_developpeur.php?id=<?= $d->id ?>">Modifier</a>
        <a class="btn-del" href="supprimer_developpeur.php?id=<?= $d->id ?>"
           onclick="return confirm('Supprimer ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach ?>
</table>
</div>

</body>
</html>
