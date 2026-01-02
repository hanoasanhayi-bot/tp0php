<?php 
session_start();
if (!isset($_SESSION['conn'])) {
    header("Location: auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Projets</title>
</head>
<body>
    <h1>Gestion des Projets</h1>
    <ul>
        <li>
            <strong>Développeurs</strong>
            <ul>
                <li><a href="developpeurs/liste_developpeurs.php">Liste des développeurs</a></li>
                <li><a href="developpeurs/ajout_developpeur.php">➕ Ajouter un développeur</a></li>
            </ul>
        </li>

        <li>
            <strong>Projets</strong>
            <ul>
                <li><a href="projets/liste_projets.php">Liste des projets</a></li>
                <li><a href="projets/ajouter_projet.php">➕ Ajouter un projet</a></li>
            </ul>
        </li>

        <li>
            <strong>Technologies</strong>
            <ul>
                <li><a href="technologies/liste_technologie.php">Liste des technologies</a></li>
                <li><a href="technologies/ajout_technologie.php">➕ Ajouter une technologie</a></li>
            </ul>
        </li>

        <li>
            <strong>Affectations</strong>
            <ul>
                <li><a href="affectations/liste_affectations.php">Liste des affectations</a></li>
                <li><a href="affectations/ajout_affectation.php">➕ Nouvelle affectation</a></li>
            </ul>
        </li>
    </ul>

    <p><a href="auth/logout.php">Déconnexion</a></p>

    <footer>
        <p>© 2025 – Application de gestion des projets | Développée en PHP & MySQL</p>
    </footer>
</body>
</html>
