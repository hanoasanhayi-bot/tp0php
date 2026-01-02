<?php
session_start();
include "../config/connDB.php";

if (!isset($_SESSION["conn"])) {
    header("location:../auth/login.php");
    exit;
}

$id = $_GET['id'];

$re = $pdo->prepare("SELECT image FROM developpeurs WHERE id=?");
$re->execute([$id]);
$dev = $re->fetch(PDO::FETCH_OBJ);

if ($dev) {
    unlink("../uploads/developpeurs/".$dev->image);
}

$re = $pdo->prepare("DELETE FROM affections WHERE developpeur_id=?");
$re->execute([$id]);

$re = $pdo->prepare("DELETE FROM developpeurs WHERE id=?");
$re->execute([$id]);

header("location:liste_developpeurs.php");
exit;
