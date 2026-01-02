<?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=gestion_projets;charset=utf8mb4",
        "root",
        "Hanae123."
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base : " . $e->getMessage());
}
?>
