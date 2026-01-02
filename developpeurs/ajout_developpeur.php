<?php
session_start();
include "../connDB.php";
if (!isset($_SESSION["conn"])) {
    header("location:../auth/login.php");
    exit;
}
$re = $pdo->prepare("SELECT * FROM projets WHERE statut='en cours'");
$re->execute();
$projets = $re->fetchAll(PDO::FETCH_OBJ);
if (isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $specialite = $_POST['specialite'];
    $projet = $_POST['projet'];
    $role = $_POST['role'];

    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if (!empty($nom) && !empty($email) && !empty($pass)) {

        move_uploaded_file($tmp, "../uploads/developpeurs/".$img);

        $re = $pdo->prepare(
            "INSERT INTO developpeurs(nom,email,mot_de_passe,specialite,image)
             VALUES(?,?,?,?,?)"
        );
        $re->execute([$nom,$email,$pass,$specialite,$img]);

        $id_dev = $pdo->lastInsertId();

        if (!empty($projet)) {
            $re = $pdo->prepare(
                "INSERT INTO affections(developpeur_id,projet_id,role,date_affectation)
                 VALUES(?,?,?,NOW())"
            );
            $re->execute([$id_dev,$projet,$role]);
        }

        header("location:liste_developpeurs.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Ajouter développeur</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Ajouter développeur</h2>

<form method="post" enctype="multipart/form-data">

    <label>Nom</label>
    <input type="text" name="nom">

    <label>Email</label>
    <input type="email" name="email">

    <label>Mot de passe</label>
    <input type="password" name="pass">

    <label>Spécialité</label>
    <input type="text" name="specialite">

    <label>Photo</label>
    <input type="file" name="image">

    <label>Projet (optionnel)</label>
    <select name="projet">
        <option value="">-- Aucun --</option>
        <?php foreach($projets as $p): ?>
            <option value="<?= $p->id ?>"><?= $p->titre ?></option>
        <?php endforeach ?>
    </select>

    <label>Rôle</label>
    <input type="text" name="role">

    <br><br>
    <button type="submit" name="ajouter">Ajouter</button>
    <a class="btn-back" href="liste_developpeurs.php">Annuler</a>

</form>
</div>

</body>
</html>
