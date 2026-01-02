<?php
session_start();
include "../config/connDB.php";

if (!isset($_SESSION["conn"])) {
    header("location:../auth/login.php");
    exit;
}

$id = $_GET['id'];

$re = $pdo->prepare("SELECT * FROM developpeurs WHERE id=?");
$re->execute([$id]);
$dev = $re->fetch(PDO::FETCH_OBJ);

if (isset($_POST['modifier'])) {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $specialite = $_POST['specialite'];

    if (!empty($_FILES['image']['name'])) {
        unlink("../uploads/developpeurs/".$dev->image);
        $img = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/developpeurs/".$img);
    } else {
        $img = $dev->image;
    }

    $re = $pdo->prepare(
        "UPDATE developpeurs 
         SET nom=?, email=?, specialite=?, image=?
         WHERE id=?"
    );
    $re->execute([$nom,$email,$specialite,$img,$id]);

    header("location:details_developpeur.php?id=".$id);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Modifier développeur</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Modifier développeur</h2>

<form method="post" enctype="multipart/form-data">

    <label>Nom</label>
    <input type="text" name="nom" value="<?= $dev->nom ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?= $dev->email ?>">

    <label>Spécialité</label>
    <input type="text" name="specialite" value="<?= $dev->specialite ?>">

    <label>Photo actuelle</label><br>
    <img src="../uploads/developpeurs/<?= $dev->image ?>" width="120"><br><br>

    <label>Nouvelle photo</label>
    <input type="file" name="image">

    <br><br>
    <button type="submit" name="modifier">Modifier</button>
    <a class="btn-back" href="details_developpeur.php?id=<?= $id ?>">Annuler</a>

</form>
</div>

</body>
</html>
