<?php
session_start();
include "../config/connDB.php";

if (!isset($_SESSION["conn"])) {
    header("location:../auth/login.php");
    exit;
}

$id = $_GET['id'];

$re = $pdo->prepare("DELETE FROM projet_technologie WHERE technologie_id=?");
$re->execute([$id]);

$re = $pdo->prepare("DELETE FROM technologies WHERE id=?");
$re->execute([$id]);

header("location:liste_technologies.php");
exit;
